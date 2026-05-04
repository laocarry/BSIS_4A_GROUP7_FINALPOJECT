<?php
session_start();
include 'db.php';
include 'session_timeout.php';

date_default_timezone_set('Asia/Manila');

$now = date('Y-m-d H:i:s');
$conn->query("DELETE FROM classschedules WHERE IsMakeup = 1 AND ExpireAt < '$now'");

/* ================= LOGIN CHECK ================= */

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}

$userEmail = $_SESSION['user'];

/* ================= GET STUDENT INFO ================= */

$stmt = $conn->prepare("
SELECT studentID, Firstname, Lastname, Course, Section, Year_lvl
FROM student
WHERE maID = ?
");

$stmt->bind_param("s",$userEmail);
$stmt->execute();

$row = $stmt->get_result()->fetch_assoc();

if(!$row){
    die("Student not found.");
}

$studentID = $row['studentID'];
$firstName = $row['Firstname'];
$lastName = $row['Lastname'];

$course = strtolower(trim($row['Course']));
$yearLevel = trim($row['Year_lvl']);
$section = trim($row['Section']);

$fullSection = "$course $yearLevel-$section";

$stmt->close();

/* ================= SCHOOL YEAR ================= */

$schoolyears = $conn->query("
SELECT SchoolYearID, SchoolYearName
FROM schoolyears
ORDER BY SchoolYearID DESC
");

$selectedSY = $_GET['schoolyear'] ?? null;
$selectedSem = $_GET['semester'] ?? null;



/* ================= FIND SECTION ================= */

$sectionID = null;

if($selectedSY && $selectedSem){

$secStmt = $conn->prepare("
SELECT SectionID
FROM sections
WHERE LOWER(SectionName)=?
AND SchoolYearID=?
AND SemesterID=?
");

$secStmt->bind_param("sii",$fullSection,$selectedSY,$selectedSem);
$secStmt->execute();

$res = $secStmt->get_result();

if($r=$res->fetch_assoc()){
$sectionID = $r['SectionID'];
}

$secStmt->close();

}

/* ================= TIME CONFIG ================= */

$days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];

$startHour = 7;
$endHour = 21;
$interval = 30;

$timeSlots = [];

for($h=$startHour;$h<$endHour;$h++){
for($m=0;$m<60;$m+=$interval){
$timeSlots[] = sprintf("%02d:%02d:00",$h,$m);
}
}

/* ================= TIME CONVERTER ================= */

function timeToMinutes($time){
list($h,$m,$s)=array_map('intval',explode(':',$time));
return ($h*60)+$m+($s/60);
}

/* ================= FETCH SCHEDULE ================= */

$schedule=[];
$dayHours=array_fill_keys($days,0);
$weekHours=0;

if($selectedSY && $selectedSem && $sectionID){

$stmt=$conn->prepare("
SELECT cs.DayOfWeek, cs.StartTime, cs.EndTime,
sub.SubjectName, sub.ColorCode,
r.RoomName
FROM classschedules cs
LEFT JOIN curriculum c ON cs.CurriculumID=c.CurriculumID
LEFT JOIN subjects sub ON c.SubjectID=sub.SubjectID
LEFT JOIN rooms r ON cs.RoomID=r.RoomID
JOIN sections sec ON cs.SectionID=sec.SectionID
WHERE cs.SectionID=?
AND sec.SchoolYearID=?
AND (? IS NULL OR sec.SemesterID=?)
ORDER BY FIELD(cs.DayOfWeek,
'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'),
cs.StartTime
");

$stmt->bind_param("iiii",
$sectionID,
$selectedSY,
$selectedSem,
$selectedSem
);

$stmt->execute();

$res=$stmt->get_result();

while($row=$res->fetch_assoc()){

$day=$row['DayOfWeek'];

$startMin=timeToMinutes($row['StartTime']);
$endMin=timeToMinutes($row['EndTime']);

$durationHour=($endMin-$startMin)/60;

if(isset($dayHours[$day])){
$dayHours[$day]+=$durationHour;
$weekHours+=$durationHour;
}

$start=date("H:i:s",strtotime($row['StartTime']));
$end=date("H:i:s",strtotime($row['EndTime']));

$schedule[$day][$start]=[
'subject'=>$row['SubjectName'] ?? 'No Subject',
'room'=>$row['RoomName'] ?? 'TBA',
'end'=>$end,
'color'=>$row['ColorCode'] ?? '#3498db'
];
}

$stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Student Schedule</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link rel="shortcut icon" href="images/bpclogo.png" type="image/x-icon">

<style>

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

form,.topbar{
display:none!important;
}

*{
-webkit-print-color-adjust:exact!important;
print-color-adjust:exact!important;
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

<?php include 'studenttopbar.php'; ?>

<div class="container mt-4">

<div class="container-box">

<form method="GET" class="mb-3 d-flex align-items-center gap-2 no-print">
<label class="fw-bold">School Year:</label>

<select name="schoolyear"
class="form-select w-auto"
onchange="this.form.submit()"
required>

<option value="">-- Select --</option>

<?php while($sy=$schoolyears->fetch_assoc()): ?>

<option value="<?= $sy['SchoolYearID'] ?>"
<?= ($selectedSY==$sy['SchoolYearID'])?'selected':'' ?>>

<?= htmlspecialchars($sy['SchoolYearName']) ?>

</option>

<?php endwhile; ?>

</select>

<label class="fw-bold">Semester:</label>

<select name="semester"
class="form-select w-auto"
onchange="this.form.submit()">

<option value="">Select</option>
<option value="1" <?=($selectedSem==1)?'selected':''?>>1st</option>
<option value="2" <?=($selectedSem==2)?'selected':''?>>2nd</option>

</select>

<button onclick="window.print()" class="btn btn-primary">
Print Schedule
</button>

</form>

<?php if(!$selectedSY): ?>

<div class="alert alert-info">
Please select School Year
</div>

<?php elseif(!$sectionID): ?>

<div class="alert alert-danger">
Section not found
</div>

<?php else: ?>

<table>

<thead>

<tr>
<th colspan="<?=count($days)+1?>" style="background:#e9ecef">

<?= htmlspecialchars("$firstName $lastName") ?>

&nbsp; | &nbsp;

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

<?= htmlspecialchars($e['subject']) ?>

<small>Rm: <?= htmlspecialchars($e['room']) ?></small>

</td>

<?php else: ?>

<td></td>

<?php endif; ?>

<?php endforeach; ?>

</tr>

<?php endfor; ?>

</tbody>

<tfoot>

<tr style="background:#f8f9fa;font-weight:bold">

<td>Total Hours</td>

<?php foreach($days as $day): ?>

<td>

<?= number_format($dayHours[$day] ?? 0,2) ?> hrs

</td>

<?php endforeach; ?>

</tr>

</tfoot>

</table>

<?php endif; ?>

</div>

</div>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</html>