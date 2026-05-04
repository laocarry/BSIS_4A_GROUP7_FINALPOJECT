<?php
include 'db.php';

$day       = $_GET['day'] ?? '';
$sectionID = intval($_GET['sectionID'] ?? 0);
$action    = $_GET['action'] ?? '';
$start     = $_GET['start'] ?? null;

if (!$day || !$sectionID) {
    echo json_encode([]);
    exit;
}

/* GET INSTRUCTOR HANDLING THIS SECTION */
$stmt = $conn->prepare("
    SELECT InstructorID 
    FROM section_instructors 
    WHERE SectionID = ?
    LIMIT 1
");
$stmt->bind_param("i", $sectionID);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$instructorID = $res['InstructorID'] ?? 0;

if (!$instructorID) {
    echo json_encode([]);
    exit;
}

/* TIME RANGE 7AM - 9PM */
$times = [];
for ($t = strtotime("07:00"); $t < strtotime("21:00"); $t += 1800) {
    $times[] = date("H:i", $t);
}

/* CHECK CONFLICT */
function hasConflict($conn, $day, $start, $end, $sectionID, $instructorID) {

    $sql = "
        SELECT 1 FROM schedules
        WHERE DayOfWeek = ?
        AND (SectionID = ? OR InstructorID = ?)
        AND NOT (EndTime <= ? OR StartTime >= ?)

        UNION

        SELECT 1 FROM makeup_requests
        WHERE DayOfWeek = ?
        AND Status IN ('Pending','Approved')
        AND (SectionID = ? OR InstructorID = ?)
        AND NOT (EndTime <= ? OR StartTime >= ?)
        LIMIT 1
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "siisssiiss",
        $day, $sectionID, $instructorID, $start, $end,
        $day, $sectionID, $instructorID, $start, $end
    );
    $stmt->execute();
    return $stmt->get_result()->num_rows > 0;
}

$available = [];

/* START TIME */
if ($action === 'start') {
    foreach ($times as $t) {
        $end = date("H:i", strtotime($t) + 1800);
        if (!hasConflict($conn, $day, $t, $end, $sectionID, $instructorID)) {
            $available[] = $t;
        }
    }
}

/* END TIME */
if ($action === 'end' && $start) {
    foreach ($times as $t) {
        if ($t > $start) {
            if (!hasConflict($conn, $day, $start, $t, $sectionID, $instructorID)) {
                $available[] = $t;
            }
        }
    }
}

echo json_encode($available);
