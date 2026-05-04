<?php
session_start();
include 'db.php';

/* ================= LOGIN CHECK ================= */
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

/* ================= SCHOOL YEARS ================= */
$schoolyears = $conn->query("
    SELECT SchoolYearID, SchoolYearName
    FROM schoolyears
    ORDER BY SchoolYearID DESC
");

$selectedSY = isset($_GET['schoolyear']) ? (int)$_GET['schoolyear'] : null;
$selectedSem = isset($_GET['semester']) ? (int)$_GET['semester'] : null;
$selectedRoom = isset($_GET['room']) ? (int)$_GET['room'] : null;

function e($s){
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

/* ================= ROOMS ================= */
$rooms = $conn->query("
    SELECT RoomID, RoomName
    FROM rooms
    ORDER BY RoomName
");

$roomName = '';

if ($selectedRoom) {
    $q = $conn->query("SELECT RoomName FROM rooms WHERE RoomID=$selectedRoom");
    if($r = $q->fetch_assoc()){
        $roomName = $r['RoomName'];
    }
}

/* ================= DAYS ================= */
$days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];

/* ================= TIME SLOTS ================= */
$timeSlots = [];

for ($h = 7; $h < 21; $h++) {
    for ($m = 0; $m < 60; $m += 30) {
        $timeSlots[] = sprintf('%02d:%02d:00', $h, $m);
    }
}

/* ================= TIME CONVERTER ================= */
function timeToMinutes($time){
    list($h,$m,$s) = array_map('intval',explode(":",$time));
    return ($h*60)+$m+($s/60);
}

/* ================= SCHEDULE DATA ================= */
$schedule = [];
$dayHours = array_fill_keys($days,0);
$weekHours = 0;

if ($selectedRoom && $selectedSY) {

$sql = "
SELECT
    cs.DayOfWeek,
    cs.StartTime,
    cs.EndTime,
    sub.SubjectName,
    sub.ColorCode,
    sec.SectionName,
    CONCAT(i.Firstname,' ',i.Lastname) AS InstructorName
FROM classschedules cs
LEFT JOIN curriculum c ON cs.CurriculumID = c.CurriculumID
LEFT JOIN subjects sub ON c.SubjectID = sub.SubjectID
LEFT JOIN sections sec ON cs.SectionID = sec.SectionID
LEFT JOIN instructor i ON cs.InstructorID = i.InstructorID
WHERE cs.RoomID = $selectedRoom
AND sec.SchoolYearID = $selectedSY
";

if (!empty($selectedSem)) {
    $sql .= " AND sec.SemesterID = $selectedSem";
}

    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {

        $day = $row['DayOfWeek'];

        $startMin = timeToMinutes($row['StartTime']);
        $endMin = timeToMinutes($row['EndTime']);

        $duration = ($endMin-$startMin)/60;

        if(isset($dayHours[$day])){
            $dayHours[$day] += $duration;
            $weekHours += $duration;
        }

        $start = date("H:i:s",strtotime($row['StartTime']));
        $end = date("H:i:s",strtotime($row['EndTime']));

        $schedule[$day][$start] = [
            'subject'=>$row['SubjectName'],
            'section'=>$row['SectionName'],
            'teacher'=>$row['InstructorName'],
            'end'=>$end,
            'color'=>$row['ColorCode'] ?? '#3498db'
        ];
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Room Schedule Viewer</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>

.content{margin:0 30px;padding:20px 0}

.container-box{
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,.1);
}

table{
border-collapse:collapse;
width:100%;
font-size:12px;
table-layout:fixed;
margin-top:15px;
}

th,td{
border:1px solid #ccc;
padding:2px;
text-align:center;
}

th{
background:#f1f1f1;
}

td.time-col{
width:80px;
font-weight:bold;
}

td.occupied{
color:white;
font-weight:bold;
}

td.occupied small{
font-size:11px;
display:block;
}

@media print{

body{
    background:white;
}

form,
button,
.sidebar,
.topbar{
    display:none !important;
}

.container-box{
    box-shadow:none;
    padding:0;
    margin:0;
}

table{
    font-size:10px;
    width:100%;
}

*{
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
}
}

@media print{

    /* Force print background colors */
    *{
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    table{
        width:100%;
    }

}
@media print{
    td.occupied{
        -webkit-print-color-adjust: exact;
    }
}
@media print {

    body {
        background: white;
    }

    /* ❌ Hide filters (School Year + Semester + Button) */
    form {
        display: none !important;
    }

    button {
        display: none !important;
    }

    /* Optional: hide sidebar & topbar */
    .sidebar,
    .topbar {
        display: none !important;
    }

    /* ✔ Focus sa table only */
    .container-box {
        box-shadow: none;
        padding: 0;
        margin: 0;
    }

    table {
        font-size: 10px;
        width: 100%;
    }
}
@media print {
    .no-print {
        display: none !important;
    }
}
</style>

</head>

<body>

<?php include 'sidebar.php'; ?>
<div class="main-content">
    

<?php include 'topbar.php'; ?>

<div class="content container-box">

<div class="mb-3 no-print">

    <!-- Back Button on top-left -->
    <a href="Arooms.php" class="btn btn-secondary mb-2">
        <i class="bi bi-arrow-left"></i> Back
    </a>

    <!-- Title below the button -->
    <h4>
        Room Schedule <?= $roomName ? " - ".e($roomName) : "" ?>
    </h4>

</div>

<?php if(!$selectedRoom): ?>

<div class="alert alert-info">
Please select a room to view schedule.
</div>

<?php else: ?>

<form method="GET" class="mb-3 d-flex align-items-center gap-2 no-print">

<input type="hidden" name="room" value="<?= $selectedRoom ?>">

<label class="fw-bold">School Year:</label>

<select name="schoolyear"
class="form-select w-auto"
onchange="this.form.submit()"
required>

<option value="">-- Select --</option>

<?php while($sy=$schoolyears->fetch_assoc()): ?>
<option value="<?= $sy['SchoolYearID'] ?>"
<?= ($selectedSY==$sy['SchoolYearID'])?'selected':'' ?>>
<?= e($sy['SchoolYearName']) ?>
</option>
<?php endwhile; ?>

</select>

<label class="fw-bold">Semester:</label>

<select name="semester"
class="form-select w-auto"
onchange="this.form.submit()">

<option value="1" <?= ($selectedSem==1)?'selected':'' ?>>1st Semester</option>
<option value="2" <?= ($selectedSem==2)?'selected':'' ?>>2nd Semester</option>

</select>

<button onclick="window.print()" class="btn btn-primary">
<i class="bi bi-printer"></i> Print Schedule
</button>

</form>

<table>

<thead>

<tr>
<th colspan="<?= count($days)+1 ?>" style="background:#e9ecef;text-align:center">

<strong>
Room: <?= e($roomName) ?>
</strong>

&nbsp;&nbsp; | &nbsp;&nbsp;

Weekly Total Hours:
<span class="text-primary">
<?= number_format($weekHours,2) ?> hrs
</span>

</th>
</tr>

<tr>
<th>Time</th>
<?php foreach($days as $d): ?>
<th><?= $d ?></th>
<?php endforeach; ?>
</tr>

</thead>

<tbody>

<?php
$occupied=[];
foreach($days as $d){
    $occupied[$d]=array_fill(0,count($timeSlots),false);
}

for($i=0;$i<count($timeSlots);$i++):

$current=$timeSlots[$i];
?>

<tr>

<td class="time-col">
<?= date("h:i A",strtotime($current)) ?>
</td>

<?php foreach($days as $day):

if($occupied[$day][$i]) continue;

if(isset($schedule[$day][$current])):

$e=$schedule[$day][$current];

$span=(timeToMinutes($e['end'])-timeToMinutes($current))/30;

for($x=1;$x<$span;$x++){
$occupied[$day][$i+$x]=true;
}
?>

<td rowspan="<?= $span ?>"
class="occupied"
style="background:<?= htmlspecialchars($e['color']) ?>">

<?= e($e['subject']) ?><br>

<small><?= e($e['section']) ?></small>
<small><?= e($e['teacher']) ?></small>

</td>

<?php else: ?>

<td></td>

<?php endif; endforeach; ?>

</tr>

<?php endfor; ?>

</tbody>

<tfoot>
<tr style="background:#f8f9fa;font-weight:bold">

<td>Total Hours</td>

<?php foreach($days as $d): ?>
<td>
<?= number_format($dayHours[$d] ?? 0,2) ?> hrs
</td>
<?php endforeach; ?>

</tr>
</tfoot>

</table>

<?php endif; ?>

</div>
</div>

</body>
</html>

