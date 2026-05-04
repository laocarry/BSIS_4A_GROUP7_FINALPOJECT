<?php
session_start();
include 'db.php';

if (empty($_SESSION['user']) || $_SESSION['role'] !== 'student') {
    exit("Student login required.");
}

$studentID = $_SESSION['studentID'] ?? 0;
$notifID   = (int)($_POST['id'] ?? 0);
$action    = $_POST['action'] ?? '';

if (!in_array($action, ['agree','disagree'])) exit("Invalid action.");

// ===== UPDATE STUDENT NOTIFICATION RESPONSE =====
$stmt = $conn->prepare("
    UPDATE student_notifications
    SET Response = ?
    WHERE NotificationID = ?
      AND StudentID = ?
      AND (Response IS NULL OR Response = '')
");
$stmt->bind_param("sii", $action, $notifID, $studentID);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "Response recorded successfully.";
} else {
    echo "You already responded or invalid notification.";
}

$stmt->close();
?>
