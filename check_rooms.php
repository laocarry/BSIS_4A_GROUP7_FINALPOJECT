<?php
// check_rooms.php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (empty($_SESSION['user']) || $_SESSION['role'] !== 'instructor') {
    echo json_encode([]);
    exit;
}

$day     = $_GET['day']     ?? '';
$start   = $_GET['start']   ?? '';
$end     = $_GET['end']     ?? '';
$teacher = $_GET['teacher'] ?? '';
$section = $_GET['section'] ?? '';

if (!$day || !$start || !$end) {
    echo json_encode([]);
    exit;
}

/* ---------- normalize time ---------- */
$start = date("H:i:s", strtotime($start));
$end   = date("H:i:s", strtotime($end));

/* ---------- all rooms ---------- */
$rooms = $conn
    ->query("SELECT RoomID, RoomName FROM rooms ORDER BY RoomName")
    ->fetch_all(MYSQLI_ASSOC);

/* ---------- busy rooms ---------- */
$sql = "
    SELECT DISTINCT RoomID
    FROM classschedules
    WHERE DayOfWeek = ?
      AND RoomID IS NOT NULL
      AND ExpireAt IS NULL
      AND StartTime < ? 
      AND EndTime > ?
";

$params = [$day, $end, $start];
$types = "sss";

// Only filter by teacher or section if provided
if ($teacher && $section) {
    $sql .= " AND (InstructorID = ? OR SectionID = ?)";
    $types .= "ii";
    $params[] = intval($teacher);
    $params[] = intval($section);
} elseif ($teacher) {
    $sql .= " AND InstructorID = ?";
    $types .= "i";
    $params[] = intval($teacher);
} elseif ($section) {
    $sql .= " AND SectionID = ?";
    $types .= "i";
    $params[] = intval($section);
}

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$res = $stmt->get_result();

$busyRoomIDs = [];
while ($r = $res->fetch_assoc()) {
    $busyRoomIDs[] = $r['RoomID'];
}
$stmt->close();

/* ---------- available rooms ---------- */
$availableRooms = array_values(array_filter($rooms, function ($r) use ($busyRoomIDs) {
    return !in_array($r['RoomID'], $busyRoomIDs);
}));

echo json_encode($availableRooms);
