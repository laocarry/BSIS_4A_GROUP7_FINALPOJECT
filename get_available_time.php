<?php
include 'db.php';

$day = $_GET['day'] ?? "";
$room = $_GET['room'] ?? "";
$teacher = $_GET['teacher'] ?? "";
$section = $_GET['section'] ?? "";
$mode = $_GET['mode'] ?? "";
$startSel = $_GET['start'] ?? "";

if ($day == "" || $mode == "") {
    // day & mode are the only required to start
    echo "";
    exit;
}

$startHour = 7;
$endHour = 21;
$interval = 30; // minutes

$times = [];
for ($h = $startHour; $h < $endHour; $h++) {
    for ($m = 0; $m < 60; $m += $interval) {
        $times[] = sprintf('%02d:%02d:00', $h, $m);
    }
}

// Build dynamic WHERE conditions
$conds = ["DayOfWeek = ?"];
$params = [$day];
$types = "s";

if ($teacher != "") {
    $conds[] = "InstructorID = ?";
    $params[] = $teacher;
    $types .= "i";
}

if ($room != "") {
    $conds[] = "RoomID = ?";
    $params[] = $room;
    $types .= "i";
}

if ($section != "") {
    $conds[] = "SectionID = ?";
    $params[] = $section;
    $types .= "i";
}

$where = implode(" OR ", $conds);

$sql = $conn->prepare("SELECT StartTime, EndTime FROM classschedules WHERE $where");
$sql->bind_param($types, ...$params);
$sql->execute();
$res = $sql->get_result();

$blocked = [];

while ($row = $res->fetch_assoc()) {
    $start = strtotime($row['StartTime']);
    $end = strtotime($row['EndTime']);
    for ($t = $start; $t < $end; $t += ($interval * 60)) {
        $blocked[] = date("H:i:00", $t);
    }
}

$blocked = array_unique($blocked);

// -------- START AVAILABLE TIMES --------
if ($mode === "start") {
    foreach ($times as $t) {
        if (!in_array($t, $blocked)) {
            echo "<option value='".substr($t,0,5)."'>".date("h:i A", strtotime($t))."</option>";
        }
    }
    exit;
}

// -------- END AVAILABLE TIMES --------
if ($mode === "end" && $startSel != "") {
    $startIndex = array_search($startSel.":00", $times);

    if ($startIndex !== false) {
        for ($i = $startIndex + 1; $i < count($times); $i++) {
            $t = $times[$i];
            if (in_array($t, $blocked)) break;
            echo "<option value='".substr($t,0,5)."'>".date("h:i A", strtotime($t))."</option>";
        }
    }
    exit;
}

echo ""; // fallback
