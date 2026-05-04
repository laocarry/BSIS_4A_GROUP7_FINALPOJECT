<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (empty($_SESSION['user']) || $_SESSION['role'] !== 'instructor') {
    echo json_encode([]);
    exit;
}

// Get instructor ID
$email = $_SESSION['user'];
$stmt = $conn->prepare("SELECT InstructorID FROM instructor WHERE Email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$instructor = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$instructor) {
    echo json_encode([]);
    exit;
}
$instructorID = $instructor['InstructorID'];

$day       = $_GET['day'] ?? '';
$sectionID = intval($_GET['sectionID'] ?? 0);
$action    = $_GET['action'] ?? 'start';
$startSel  = $_GET['start'] ?? '';

if (!$day || !$sectionID) {
    echo json_encode([]);
    exit;
}

// Time slots 07:00 - 21:00 with 30-minute intervals
$times = [];
for ($t = strtotime("07:00"); $t < strtotime("21:00"); $t += 1800) {
    $times[] = date("H:i", $t);
}

// Function to validate time format (HH:mm)
function isValidTime($time) {
    return preg_match('/^(2[0-3]|[01][0-9]):[0-5][0-9]$/', $time);
}

// Fetch busy times from original schedules
$sql = "
    SELECT StartTime, EndTime
    FROM classschedules
    WHERE DayOfWeek = ?
      AND (InstructorID = ? OR SectionID = ?)
      AND ExpireAt IS NULL
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sii", $day, $instructorID, $sectionID);
$stmt->execute();
$res = $stmt->get_result();

$busy = [];
while ($row = $res->fetch_assoc()) {
    $start = date("H:i", strtotime($row['StartTime']));
    $end = date("H:i", strtotime($row['EndTime']));
    if (isValidTime($start) && isValidTime($end)) {
        $busy[] = ['start' => $start, 'end' => $end];
    }
}
$stmt->close();

// Fetch busy times from makeup requests (Pending and Approved only)
$sql = "
    SELECT StartTime, EndTime
    FROM makeup_requests
    WHERE DayOfWeek = ?
      AND (InstructorID = ? OR SectionID = ?)
      AND Status IN ('Pending', 'Approved')
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sii", $day, $instructorID, $sectionID);
$stmt->execute();
$res = $stmt->get_result();

while ($row = $res->fetch_assoc()) {
    $start = date("H:i", strtotime($row['StartTime']));
    $end = date("H:i", strtotime($row['EndTime']));
    if (isValidTime($start) && isValidTime($end)) {
        $busy[] = ['start' => $start, 'end' => $end];
    }
}
$stmt->close();

// Check if a time interval overlaps with any busy interval
function overlaps($start, $end, $busy) {
    $startTs = strtotime($start);
    $endTs   = strtotime($end);
    foreach ($busy as $b) {
        $busyStart = strtotime($b['start']);
        $busyEnd = strtotime($b['end']);
        if ($startTs < $busyEnd && $endTs > $busyStart) {
            return true;
        }
    }
    return false;
}

// Build available time slots depending on action (start or end)
$available = [];

if ($action === 'start') {
    foreach ($times as $i => $start) {
        // Check if there is at least one valid end time that does not overlap
        for ($j = $i + 1; $j < count($times); $j++) {
            if (!overlaps($start, $times[$j], $busy)) {
                $available[] = $start;
                break;
            }
        }
    }
} elseif ($action === 'end' && $startSel) {
    foreach ($times as $end) {
        if ($end <= $startSel) continue;
        if (!overlaps($startSel, $end, $busy)) {
            $available[] = $end;
        }
    }
}

echo json_encode($available);
