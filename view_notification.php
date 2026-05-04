<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db.php';

// Get notification ID safely
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Check if instructor is logged in
if (empty($_SESSION['user']) || $_SESSION['role'] !== 'instructor') {
    echo "<p class='text-danger'>You must be logged in as an instructor.</p>";
    exit;
}

$instructorID = $_SESSION['instructorID'] ?? 0;

if ($id <= 0) {
    echo "<p class='text-danger'>Invalid notification ID.</p>";
    exit;
}

// --- MARK AS READ ---
$updateStmt = $conn->prepare("UPDATE notifications SET IsRead = 1 WHERE NotificationID = ? AND InstructorID = ?");
if ($updateStmt) {
    $updateStmt->bind_param("ii", $id, $instructorID);
    $updateStmt->execute();
    $updateStmt->close();
}

// --- FETCH THE NOTIFICATION ---
$stmt = $conn->prepare("SELECT * FROM notifications WHERE NotificationID = ? AND InstructorID = ?");
if (!$stmt) {
    echo "<p class='text-danger'>Database error: " . htmlspecialchars($conn->error) . "</p>";
    exit;
}

$stmt->bind_param("ii", $id, $instructorID);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    ?>
    <div class="notification-modal-content p-3">
        <!-- Message -->
        <p><strong>Message:</strong> <?= htmlspecialchars($row['Message']) ?></p>

        <!-- Details if any -->
        <?php if (!empty($row['Details'])): ?>
            <p><strong>Details:</strong> <?= nl2br(htmlspecialchars($row['Details'])) ?></p>
        <?php endif; ?>

        <!-- File download -->
        <?php 
        if (!empty($row['FilePath'])): 
            // Make sure the path is correct relative to project root
            $filePath = $row['FilePath']; // e.g., uploads/approvals/MAKE-UP-CLASS-FORM.docx
            if (file_exists($filePath)):
                $fileName = basename($filePath);
        ?>
            <p>
                <a href="<?= htmlspecialchars($filePath) ?>" download="<?= htmlspecialchars($fileName) ?>" class="btn btn-sm btn-primary">
                    Download Approval File
                </a>
            </p>
        <?php 
            endif; 
        endif; 
        ?>

        <!-- Created At -->
        <p class="text-muted" style="font-size: 0.85rem;">
            Created at: <?= date('M d, Y h:i A', strtotime($row['CreatedAt'])) ?>
        </p>
    </div>
    <?php
} else {
    echo "<p class='text-warning'>Notification not found.</p>";
}

$stmt->close();
$conn->close();
?>
