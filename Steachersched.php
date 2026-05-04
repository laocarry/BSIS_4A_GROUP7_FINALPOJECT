<?php
if (session_status() === PHP_SESSION_NONE) {
    ob_start();
    session_start();
}

include 'db.php';

// Check teacherID
$teacherID = $_GET['teacherID'] ?? null;
if (!$teacherID || !is_numeric($teacherID)) {
    die("<div class='alert alert-warning text-center mt-4'>No teacher selected.</div>");
}

// Get teacher info
$teacherQuery = $conn->query("SELECT * FROM instructor WHERE instructorID=$teacherID");
if (!$teacherQuery || $teacherQuery->num_rows === 0) {
    die("<div class='alert alert-danger text-center mt-4'>Invalid teacher selected.</div>");
}
$teacher = $teacherQuery->fetch_assoc();

// Fetch semesters
$semesters = $conn->query("SELECT * FROM semesters WHERE SemesterID IN (1,2) ORDER BY SemesterID ASC");

// Days and time slots
$days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
$startHour = 7;
$endHour = 21;
$interval = 30;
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
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Schedule - <?= htmlspecialchars($teacher['Lastname'] . ', ' . $teacher['Firstname']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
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
.semester-btn { margin-right:10px; }
.back-btn { background:#0d6efd; color:white; padding:8px 14px; border:none; border-radius:5px; text-decoration:none; }
.back-btn:hover { background:#0b5ed7; color:white; }
</style>
</head>
<body>
<div class="main-content">
<div class="content container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2>Teacher Schedule - <?= htmlspecialchars($teacher['Lastname'] . ', ' . $teacher['Firstname']) ?></h2>
        </div>
        <a href="Steacherview.php" class="back-btn">← Back</a>
    </div>

    <!-- Semester Tabs -->
    <ul class="nav nav-tabs" id="semesterTabs" role="tablist">
        <?php $first=true; $semesters->data_seek(0); while($sem=$semesters->fetch_assoc()): ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $first?'active':'' ?>"
                        id="sem-<?= $sem['SemesterID'] ?>-tab"
                        data-bs-toggle="tab"
                        data-bs-target="#sem-<?= $sem['SemesterID'] ?>"
                        type="button"><?= htmlspecialchars($sem['SemesterName']) ?></button>
            </li>
        <?php $first=false; endwhile; ?>
    </ul>

    <div class="tab-content mt-3">
        <?php
        $semesters->data_seek(0); 
        $first=true;
        while($sem=$semesters->fetch_assoc()):
            $semID = $sem['SemesterID'];

            // Fetch schedules for this teacher & semester
            $schedQuery = $conn->query("
                SELECT cs.*, sub.SubjectName, sec.SectionName, r.RoomName
                FROM classschedules cs
                JOIN curriculum c ON cs.CurriculumID=c.CurriculumID
                JOIN subjects sub ON c.SubjectID=sub.SubjectID
                JOIN sections sec ON cs.SectionID=sec.SectionID
                JOIN rooms r ON cs.RoomID=r.RoomID
                WHERE cs.InstructorID=$teacherID
                AND c.SemesterID=$semID
                ORDER BY cs.DayOfWeek, cs.StartTime
            ");

            $schedule = [];
            if ($schedQuery) {
                while ($row=$schedQuery->fetch_assoc()) {
                    $start = date('H:i:s', strtotime($row['StartTime']));
                    $end   = date('H:i:s', strtotime($row['EndTime']));
                    $day   = $row['DayOfWeek'];
                    $schedule[$day][$start] = [
                        'subject'=>$row['SubjectName'],
                        'section'=>$row['SectionName'],
                        'room'=>$row['RoomName'],
                        'end'=>$end
                    ];
                }
            }
        ?>
        <div class="tab-pane fade <?= $first?'show active':'' ?>" id="sem-<?= $semID ?>" role="tabpanel">
            <table>
                <thead>
                    <tr>
                        <th style="width:70px;">Time</th>
                        <?php foreach($days as $d): ?>
                            <th><?= $d ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $occupied = [];
                    foreach($days as $d) $occupied[$d] = array_fill(0,count($timeSlots),false);

                    for($i=0;$i<count($timeSlots);$i++):
                        $current = $timeSlots[$i]; ?>
                        <tr>
                            <td class="time-col"><?= date("h:i A", strtotime($current)) ?></td>
                            <?php foreach($days as $day):
                                if($occupied[$day][$i]) continue;
                                if(isset($schedule[$day][$current])):
                                    $entry = $schedule[$day][$current];
                                    $startM = timeToMinutes($current);
                                    $endM = timeToMinutes($entry['end']);
                                    $span = ($endM - $startM)/30;
                                    for($s=1;$s<$span;$s++) $occupied[$day][$i+$s]=true;
                                    echo "<td class='occupied' rowspan='$span' style='background:#3498db'>
                                            {$entry['subject']}<br>
                                            <small>{$entry['section']}</small><br>
                                            <small>Rm: {$entry['room']}</small>
                                          </td>";
                                else:
                                    echo "<td></td>";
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
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php ob_end_flush(); ?>
