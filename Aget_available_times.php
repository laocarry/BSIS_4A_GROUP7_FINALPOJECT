<?php
// Aget_available_times.php
include 'db.php';

if (!isset($_GET['InstructorID'], $_GET['SectionID'], $_GET['Day'], $_GET['action'])) {
    echo json_encode([]);
    exit;
}

$instructorID = intval($_GET['InstructorID']);
$sectionID    = intval($_GET['SectionID']);
$day          = $_GET['Day'];
$action       = $_GET['action']; // "start" or "end"
$startTime    = $_GET['start'] ?? null;

// Define possible time slots (adjust as needed)
$allTimes = [
    '07:00', '08:00', '09:00', '10:00', '11:00', '12:00',
    '13:00', '14:00', '15:00', '16:00', '17:00', '18:00'
];

// Fetch occupied times for the instructor, section, and room
$sql = "SELECT StartTime, EndTime FROM classschedules
        WHERE DayOfWeek = ?
        AND (InstructorID = ? OR SectionID = ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sii", $day, $instructorID, $sectionID);
$stmt->execute();
$result = $stmt->get_result();

$occupied = [];
while ($row = $result->fetch_assoc()) {
    $occupied[] = ['start' => $row['StartTime'], 'end' => $row['EndTime']];
}

// Function to check if a slot is free
function isFree($slotStart, $slotEnd, $occupied) {
    foreach ($occupied as $o) {
        if (!($slotEnd <= $o['start'] || $slotStart >= $o['end'])) {
            return false;
        }
    }
    return true;
}

$available = [];

if ($action === 'start') {
    foreach ($allTimes as $t) {
        // Assume 1-hour minimum class duration
        $slotEnd = date('H:i', strtotime($t . ' +1 hour'));
        if (isFree($t, $slotEnd, $occupied)) {
            $available[] = $t;
        }
    }
} elseif ($action === 'end' && $startTime) {
    $startTimeTs = strtotime($startTime);
    foreach ($allTimes as $t) {
        $tTs = strtotime($t);
        if ($tTs > $startTimeTs && isFree($startTime, $t, $occupied)) {
            $available[] = $t;
        }
    }
}

echo json_encode($available);
