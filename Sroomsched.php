<?php
session_start();
include 'db.php';
if (!$conn) die("Database connection failed: " . mysqli_connect_error());

// ==================== GET ROOM INFO ====================
$roomID = $_GET['roomID'] ?? null;
if (!$roomID) die("<div class='alert alert-warning text-center mt-4'>No room selected.</div>");

$roomQuery = $conn->query("SELECT * FROM rooms WHERE RoomID=$roomID");
if (!$roomQuery || $roomQuery->num_rows === 0) {
    die("<div class='alert alert-danger text-center mt-4'>Invalid room selected.</div>");
}
$room = $roomQuery->fetch_assoc();

// ==================== SEMESTER SELECTION ====================
$selectedSem = $_GET['sem'] ?? null; // current tab via GET
$semesters = $conn->query("SELECT * FROM semesters ORDER BY SemesterID ASC");

// ==================== FETCH SCHEDULE DATA ====================
$days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
$startHour = 7; $endHour = 21; $interval = 30;
$timeSlots = [];
for ($h=$startHour; $h<$endHour; $h++) {
    for ($m=0; $m<60; $m+=$interval) {
        $timeSlots[] = sprintf('%02d:%02d:00', $h, $m);
    }
}

function timeToMinutes($time) { list($h,$m) = explode(':',$time); return $h*60+$m; }

// Fetch all schedules once, grouped by semester
$allSchedules = [];
$sql = "SELECT cs.ScheduleID, cs.DayOfWeek, cs.StartTime, cs.EndTime,
               sub.SubjectName, sub.ColorCode,
               CONCAT(i.Lastname, ', ', i.Firstname) AS InstructorName,
               sec.SectionName,
               c.SemesterID
        FROM classschedules cs
        JOIN curriculum c ON cs.CurriculumID = c.CurriculumID
        JOIN subjects sub ON c.SubjectID = sub.SubjectID
        JOIN instructor i ON cs.InstructorID = i.instructorID
        JOIN sections sec ON cs.SectionID = sec.SectionID
        WHERE cs.RoomID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $roomID);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $semID = $row['SemesterID'];
    $start = date('H:i:s', strtotime($row['StartTime']));
    $end   = date('H:i:s', strtotime($row['EndTime']));
    $day   = $row['DayOfWeek'];
    $allSchedules[$semID][$day][$start] = [
        'id'         => $row['ScheduleID'],
        'subject'    => $row['SubjectName'],
        'color'      => $row['ColorCode'] ?: '#3498db',
        'instructor' => $row['InstructorName'],
        'section'    => $row['SectionName'],
        'end'        => $end
    ];
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Room Schedule - <?= htmlspecialchars($room['RoomName']) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link rel="shortcut icon" href="images/bpclogo.png" type="image/x-icon">
<style>
body { font-family: Arial; margin:20px; background:#f9f9f9;}
.container { background:#fff; padding:25px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1);}
h2 { margin-bottom:15px; }
/* TIMETABLE */
table {
    border-collapse: collapse;
    width: 100%;
    margin-top: 15px;
    font-size: 12px;
    table-layout: fixed;
}
th, td {
    border: 1px solid #ccc;
    padding: 2px 4px;
    text-align: center;
    word-wrap: break-word;
}
th {
    background: #f0f0f0;
    color: #000;
}
td.time-col, th:first-child {
    background: #e9ecef;
    font-weight: bold;
    width: 80px;
}
th:not(:first-child), td:not(.time-col) {
    width: calc((100% - 80px)/6);
}
td.occupied {
    color: #fff;
    font-weight: bold;
    border-radius: 4px;
    position: relative;
    cursor: pointer;
    padding: 4px 2px;
}
td.occupied small {
    display: block;
    font-weight: normal;
    font-size: 11px;
}
.back-btn { background:#0d6efd; color:white; padding:8px 14px; border:none; border-radius:5px; text-decoration:none; }
.back-btn:hover { background:#0b5ed7; color:white; }
</style>
</head>
<body>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Room Schedule - <?= htmlspecialchars($room['RoomName']) ?></h2>
        <a href="Sroomview.php" class="back-btn">← Back</a>
    </div>

    <!-- Semester Tabs -->
    <ul class="nav nav-tabs" id="semesterTabs" role="tablist">
        <?php 
        $first=true; 
        $semesters->data_seek(0);
        while($sem=$semesters->fetch_assoc()): ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $first ? 'active' : '' ?>" 
                        id="sem-<?= $sem['SemesterID'] ?>-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#sem-<?= $sem['SemesterID'] ?>"
                        type="button">
                    <?= htmlspecialchars($sem['SemesterName']) ?>
                </button>
            </li>
        <?php $first=false; endwhile; ?>
    </ul>

    <div class="tab-content mt-3">
        <?php 
        $semesters->data_seek(0);
        $first=true; 
        while($sem=$semesters->fetch_assoc()): 
            $semID = $sem['SemesterID'];
            $schedule = $allSchedules[$semID] ?? [];
        ?>
        <div class="tab-pane fade <?= $first ? 'show active' : '' ?>" id="sem-<?= $semID ?>" role="tabpanel">
            <table>
                <thead>
                    <tr>
                        <th style="width:70px;">Time</th>
                        <?php foreach($days as $day): ?><th><?= $day ?></th><?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                <?php
                $occupied = [];
                foreach ($days as $d) $occupied[$d] = array_fill(0,count($timeSlots),false);

                for ($i=0;$i<count($timeSlots);$i++):
                    $current = $timeSlots[$i]; ?>
                    <tr>
                        <td class="time-col"><?= date("h:i A", strtotime($current)) ?></td>
                        <?php foreach ($days as $day):
                            if($occupied[$day][$i]) continue;
                            if(isset($schedule[$day][$current])):
                                $entry = $schedule[$day][$current];
                                $startM = timeToMinutes($current);
                                $endM = timeToMinutes($entry['end']);
                                $span = ($endM - $startM)/30;
                                for($s=1;$s<$span;$s++) $occupied[$day][$i+$s]=true;
                                $color = htmlspecialchars($entry['color']);
                                echo "<td class='occupied' rowspan='$span' style='background:$color'>
                                        " . htmlspecialchars($entry['subject']) . "
                                        <br><small>" . htmlspecialchars($entry['instructor']) . "</small>
                                        <br><small>Section: " . htmlspecialchars($entry['section']) . "</small>
                                      </td>";
                            else: echo "<td></td>";
                            endif;
                        endforeach; ?>
                    </tr>
                <?php endfor; ?>
                </tbody>
            </table>
        </div>
        <?php $first=false; endwhile; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
