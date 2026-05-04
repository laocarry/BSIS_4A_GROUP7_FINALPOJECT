<?php
session_start();
include 'db.php';

if (empty($_SESSION['user'])) {
    die("Unauthorized");
}

$requestID = $_GET['id'] ?? null;
if (!$requestID) die("Invalid request");

$stmt = $conn->prepare("
    SELECT ApprovalFile
    FROM makeup_requests
    WHERE RequestID = ?
      AND Status = 'Approved'
");
$stmt->bind_param("i", $requestID);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data || empty($data['ApprovalFile'])) {
    die("No approval file");
}

$filePath = $data['ApprovalFile'];

if (!file_exists($filePath)) {
    die("File not found");
}

$filename = basename($filePath);

header("Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Content-Length: " . filesize($filePath));
readfile($filePath);
exit;
