<?php
// =================== CONFIG ===================
date_default_timezone_set('Asia/Manila'); // Manila time
header("Content-Type: application/json");
header("Cache-Control: no-cache, must-revalidate, max-age=0");
header("Expires: 0");

session_start();
include 'db.php';

// =================== AUTH CHECK ===================
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    echo json_encode([]);
    exit();
}

// =================== ENSURE MANILA TIME ===================
$conn->query("SET time_zone = '+08:00'");

// =================== FETCH LATEST ACTIVITY LOGS ===================
$activities = [];

$stmt = $conn->prepare("
    SELECT action, created_at 
    FROM activity_logs 
    ORDER BY created_at DESC 
    LIMIT 8
");

$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $activities[] = [
        'action' => $row['action'],
        'created_at' => $row['created_at'] // already Manila time
    ];
}

$stmt->close();
$conn->close();

// =================== RETURN JSON ===================
echo json_encode($activities);
exit();