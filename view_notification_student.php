<?php
session_start();
include 'db.php';

if (empty($_SESSION['user']) || $_SESSION['role'] !== 'student') {
    exit("<span class='text-danger'>Student login required.</span>");
}

$studentID = $_SESSION['studentID'] ?? 0;
$notifID   = (int)($_GET['id'] ?? 0);

// ===== FETCH NOTIFICATION =====
$stmt = $conn->prepare("SELECT Message, IsRead, Response FROM student_notifications WHERE NotificationID = ? AND StudentID = ?");
$stmt->bind_param("ii", $notifID, $studentID);
$stmt->execute();
$result = $stmt->get_result();
$notif = $result->fetch_assoc();
$stmt->close();

if (!$notif) {
    exit("<span class='text-danger'>Notification not found.</span>");
}

$response = $notif['Response'];

// ===== MARK AS READ =====
if (!$notif['IsRead']) {
    $stmt3 = $conn->prepare("UPDATE student_notifications SET IsRead = 1 WHERE NotificationID = ? AND StudentID = ?");
    $stmt3->bind_param("ii", $notifID, $studentID);
    $stmt3->execute();
    $stmt3->close();
}

// ===== FETCH POLL RESULTS FOR THIS EVENT =====
$pollCounts = ['agree' => 0, 'disagree' => 0];

$stmt4 = $conn->prepare("
    SELECT
        SUM(CASE WHEN n.Response = 'agree' THEN 1 ELSE 0 END) AS agree_count,
        SUM(CASE WHEN n.Response = 'disagree' THEN 1 ELSE 0 END) AS disagree_count
    FROM student_notifications n
    INNER JOIN student s ON n.StudentID = s.StudentID
    INNER JOIN student me ON me.StudentID = ?
    WHERE n.Message = ?
      AND s.Course = me.Course
      AND s.Year_Lvl = me.Year_Lvl
      AND s.Section = me.Section
");
$stmt4->bind_param("is", $studentID, $notif['Message']);
$stmt4->execute();
$res4 = $stmt4->get_result();
if ($row = $res4->fetch_assoc()) {
    $pollCounts['agree']    = $row['agree_count'] ?? 0;
    $pollCounts['disagree'] = $row['disagree_count'] ?? 0;
}
$stmt4->close();

// ===== FETCH CLASS SIZE =====
$classSize = 0;
$stmtSize = $conn->prepare("
    SELECT COUNT(*) AS class_size
    FROM student s
    INNER JOIN student me 
        ON me.Course = s.Course
       AND me.Year_Lvl = s.Year_Lvl
       AND me.Section = s.Section
    WHERE me.StudentID = ?
");
$stmtSize->bind_param("i", $studentID);
$stmtSize->execute();
$resSize = $stmtSize->get_result();
if ($rowSize = $resSize->fetch_assoc()) {
    $classSize = $rowSize['class_size'];
}
$stmtSize->close();
?>

<div>
    <p><?= nl2br(htmlspecialchars($notif['Message'])) ?></p>

    <?php if (is_null($response)): ?>
        <div class="d-flex justify-content-end gap-2 mt-3">
            <button class="btn btn-success btn-sm vote-btn" data-id="<?= $notifID ?>" data-action="agree">✅ Agree</button>
            <button class="btn btn-danger btn-sm vote-btn" data-id="<?= $notifID ?>" data-action="disagree">❌ Disagree</button>
        </div>
    <?php else: ?>
        <div class="alert alert-info mt-3 mb-0">
            You already responded: <b><?= strtoupper(htmlspecialchars($response)) ?></b>
        </div>
    <?php endif; ?>

    <hr>
    <h6>Current Responses:</h6>
    <ul>
        <li>✅ Agree: <?= $pollCounts['agree'] ?></li>
        <li>❌ Disagree: <?= $pollCounts['disagree'] ?></li>
        <li>👥 Class Size: <?= $classSize ?> student<?= $classSize != 1 ? 's' : '' ?></li>
    </ul>
</div>

<script>
document.querySelectorAll('.vote-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        btn.disabled = true;
        btn.textContent = 'Processing...';

        const notifID = btn.dataset.id;
        const action  = btn.dataset.action;

        fetch('respond_notification.php', {
            method: 'POST',
            headers: {'Content-Type':'application/x-www-form-urlencoded'},
            body: `id=${notifID}&action=${action}`
        })
        .then(res => res.text())
        .then(() => {
            fetch(`view_notification_student.php?id=${notifID}`)
                .then(r => r.text())
                .then(html => {
                    document.querySelector('.modal-body').innerHTML = html;
                });
        })
        .catch(console.error);
    });
});
</script>
