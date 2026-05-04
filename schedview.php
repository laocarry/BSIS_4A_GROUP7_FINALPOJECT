<?php
session_start();
include 'db.php';
if (!$conn) die("Database connection failed: " . mysqli_connect_error());

// ==================== GET SECTION INFO ====================
$sectionID = $_GET['sectionID'] ?? null;
if (!$sectionID) {
    die("<div class='alert alert-warning text-center mt-4'>No section selected.</div>");
}

$secQuery = $conn->query("
    SELECT s.*, c.CourseName, c.CourseID, y.YearName, sem.SemesterName
    FROM sections s
    JOIN courses c ON s.CourseID = c.CourseID
    JOIN yearlevels y ON s.YearLevelID = y.YearLevelID
    JOIN semesters sem ON s.SemesterID = sem.SemesterID
    WHERE s.SectionID = $sectionID
");
if (!$secQuery || $secQuery->num_rows === 0) {
    die("<div class='alert alert-danger text-center mt-4'>Invalid section selected.</div>");
}
$section = $secQuery->fetch_assoc();

// ==================== FETCH SCHEDULE DATA ====================
$days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
$startHour = 7;
$endHour   = 21;
$interval  = 30;
$timeSlots = [];
for ($h=$startHour; $h<$endHour; $h++) {
    for ($m=0; $m<60; $m+=$interval) {
        $timeSlots[] = sprintf('%02d:%02d:00', $h, $m);
    }
}

function timeToMinutes($time) {
    list($h, $m) = explode(':', $time);
    return $h * 60 + $m;
}

$schedule = [];
$sql = "SELECT s.ScheduleID, s.DayOfWeek, s.StartTime, s.EndTime,
               sub.SubjectName, sub.ColorCode,
               CONCAT(i.Lastname, ', ', i.Firstname) AS InstructorName,
               r.RoomName
        FROM classschedules s
        JOIN curriculum c ON s.CurriculumID = c.CurriculumID
        JOIN subjects sub ON c.SubjectID = sub.SubjectID
        JOIN instructor i ON s.InstructorID = i.instructorID
        JOIN rooms r ON s.RoomID = r.RoomID
        WHERE s.SectionID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $sectionID);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $start = date('H:i:s', strtotime($row['StartTime']));
    $end   = date('H:i:s', strtotime($row['EndTime']));
    $day   = $row['DayOfWeek'];
    $schedule[$day][$start] = [
        'id'         => $row['ScheduleID'],
        'subject'    => $row['SubjectName'],
        'color'      => $row['ColorCode'] ?: '#3498db',
        'instructor' => $row['InstructorName'],
        'room'       => $row['RoomName'],
        'end'        => $end
    ];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Schedule - <?= htmlspecialchars($section['SectionName']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="images/bpclogo.png" type="image/x-icon">
    
    <style>
body { font-family: Arial; margin:20px; background:#f9f9f9;}
.container { background:#fff; padding:25px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1);}
h2 { margin-bottom:15px; }
/* ✅ TIMETABLE FIX */
    table {
        border-collapse: collapse;
        width: 100%;
        margin-top: 15px;
        font-size: 12px;
        table-layout: fixed; /* ensures all columns have same width */
    }

    th, td {
        border: 1px solid #ccc;
        padding: 1px 4px;
        text-align: center;
        word-wrap: break-word; /* prevents overflow of long text */
    }

    th {
        background: #ffffffff;
        color: #000000ff;
    }

    /* Fixed width for time column */
    td.time-col,
    th:first-child {
        background: #ffffffff;
        font-weight: bold;
        width: 80px; /* fixed width for time */
        color: #000000ff;
    }

    /* Each day column equal width */
    th:not(:first-child),
    td:not(.time-col) {
        width: calc((100% - 80px) / 6); /* 6 days, equal width */
    }

    td.occupied {
        color: #000000ff;
        font-weight: bold;
        border-radius: 1px;
        position: relative;
        cursor: pointer;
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
    


<div class="main-content ">
    <div class="content ">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2>Class Schedule - <?= htmlspecialchars($section['SectionName']) ?></h2>
            <p class="text-muted mb-0">
                <?= htmlspecialchars($section['CourseName']) ?> |
                <?= htmlspecialchars($section['YearName']) ?> |
                <?= htmlspecialchars($section['SemesterName']) ?>
            </p>
        </div>
        <a href="Sectionview.php?courseID=<?= $section['CourseID'] ?>" class="back-btn">
            ← Back
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:70px;">Time</th>
                <?php foreach ($days as $day): ?>
                    <th><?= $day ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
        <?php
        $occupied = [];
        foreach ($days as $d) $occupied[$d] = array_fill(0, count($timeSlots), false);

        for ($i=0; $i<count($timeSlots); $i++):
            $current = $timeSlots[$i]; ?>
            <tr>
                <td class="time-col"><?= date("h:i A", strtotime($current)) ?></td>
                <?php foreach ($days as $day):
                    if ($occupied[$day][$i]) continue;

                    if (isset($schedule[$day][$current])) {
                        $entry = $schedule[$day][$current];
                        $startM = timeToMinutes($current);
                        $endM   = timeToMinutes($entry['end']);
                        $span   = ($endM - $startM) / 30;
                        for ($s=1; $s<$span; $s++) $occupied[$day][$i+$s]=true;
                        $color = htmlspecialchars($entry['color']);
                        echo "<td class='occupied' rowspan='$span' style='background:$color'>
                                " . htmlspecialchars($entry['subject']) . "
                                <br><small>".htmlspecialchars($entry['instructor'])."</small>
                                <br><small>Rm: ".htmlspecialchars($entry['room'])."</small>
                              </td>";
                    } else {
                        echo "<td></td>";
                    }
                endforeach; ?>
            </tr>   
        <?php endfor; ?>
        </tbody>
    </table>
</div>

</body>
</html>
