<?php
session_start();
include 'db.php';

// Ensure instructor is logged in
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'instructor') {
    header("Location: login.php");
    exit();
}

// Get InstructorID from session
$instructorID = $_SESSION['instructorID'] ?? null;

if (!$instructorID) {
    die("Instructor ID not found in session.");
}

// Optional: Get instructor name for display
$stmt = $conn->prepare("SELECT Firstname, Lastname FROM instructor WHERE InstructorID = ?");
$stmt->bind_param("i", $instructorID);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();

$username = $row ? $row['Firstname'] . ' ' . $row['Lastname'] : 'Instructor';

// Fetch notifications for this instructor
$notifs = $conn->prepare("
    SELECT * 
    FROM notifications
    WHERE InstructorID = ?
    ORDER BY CreatedAt DESC
");
$notifs->bind_param("i", $instructorID);
$notifs->execute();
$result = $notifs->get_result();
$notifs->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Notifications</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'Tsidebar.php'; ?>
<?php include 'Stopbar.php'; ?>

<div class="container mt-4">
    <h4>Notifications for <?= htmlspecialchars($username) ?></h4>

    <?php if ($result->num_rows === 0): ?>
        <div class="alert alert-info">No notifications found.</div>
    <?php else: ?>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Message</th>
                    <th>File</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($n = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($n['Message']) ?></td>
                    <td>
                        <?php if (!empty($n['FilePath'])): ?>
                            <a href="<?= htmlspecialchars($n['FilePath']) ?>" download class="btn btn-sm btn-info">Download</a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td><?= date('M d, Y h:i A', strtotime($n['CreatedAt'])) ?></td>
                    <td><?= $n['IsRead'] ? 'Read' : 'Unread' ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>
