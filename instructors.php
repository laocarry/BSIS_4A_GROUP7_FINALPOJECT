<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include 'db.php';
include 'session_timeout.php';

date_default_timezone_set('Asia/Manila');

$now = date('Y-m-d H:i:s');
$conn->query("DELETE FROM classschedules WHERE IsMakeup = 1 AND ExpireAt < '$now'");

/* ================= LOGIN CHECK ================= */
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'instructor') {
    header("Location: login.php");
    exit();
}

$userID = $_SESSION['user'];

/* ================= GET INSTRUCTOR INFO ================= */
$stmt = $conn->prepare("SELECT instructorID, Firstname, Lastname, Photo FROM instructor WHERE insID = ?");
$stmt->bind_param("s", $userID);
$stmt->execute();

$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $instructorID = $row['instructorID'];
    $firstName = $row['Firstname'];
    $lastName = $row['Lastname'];
} else {
    die("Instructor not found.");
}

$stmt->close();

/* ================= SCHOOL YEAR ================= */

$schoolyears = $conn->query("
    SELECT SchoolYearID, SchoolYearName 
    FROM schoolyears 
    ORDER BY SchoolYearID DESC
");

$selectedSY = isset($_GET['schoolyear']) ? (int)$_GET['schoolyear'] : null;
$selectedSem = isset($_GET['semester']) ? (int)$_GET['semester'] : null;

/* ================= TIME CONFIG ================= */

$days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];

$startHour = 7;
$endHour = 21;
$interval = 30;

/* Generate timeslots */
$timeSlots = [];

for($h=$startHour;$h<$endHour;$h++){
    for($m=0;$m<60;$m+=$interval){
        $timeSlots[] = sprintf("%02d:%02d:00",$h,$m);
    }
}

/* ================= TIME CONVERTER ================= */

function timeToMinutes($time){
    list($h,$m,$s) = array_map('intval',explode(":",$time));
    return ($h*60)+$m+($s/60);
}

/* ================= FETCH SCHEDULE ================= */

$schedule = [];
$dayHours = array_fill_keys($days,0);
$weekHours = 0;

if($selectedSY){

    $schedQuery = $conn->prepare("
        SELECT cs.DayOfWeek, cs.StartTime, cs.EndTime,
               sub.SubjectName, sub.ColorCode,
               sec.SectionName, r.RoomName
        FROM classschedules cs
        LEFT JOIN curriculum c ON cs.CurriculumID = c.CurriculumID
        LEFT JOIN subjects sub ON c.SubjectID = sub.SubjectID
        JOIN sections sec ON cs.SectionID = sec.SectionID
        LEFT JOIN rooms r ON cs.RoomID = r.RoomID
        WHERE cs.instructorID = ?
        AND sec.SchoolYearID = ?
        AND (? IS NULL OR sec.SemesterID = ?)
        ORDER BY FIELD(cs.DayOfWeek,
            'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'),
            cs.StartTime
    ");

    $schedQuery->bind_param("iiii",
    $instructorID,
    $selectedSY,
    $selectedSem,
    $selectedSem
);
    $schedQuery->execute();

    $schedResult = $schedQuery->get_result();

    while($row = $schedResult->fetch_assoc()){

        $day = $row['DayOfWeek'];

        $startMin = timeToMinutes($row['StartTime']);
        $endMin = timeToMinutes($row['EndTime']);

        $durationHour = ($endMin-$startMin)/60;

        if(isset($dayHours[$day])){
            $dayHours[$day]+=$durationHour;
            $weekHours+=$durationHour;
        }

        $start = date("H:i:s",strtotime($row['StartTime']));
        $end = date("H:i:s",strtotime($row['EndTime']));

        $schedule[$day][$start] = [
            'subject'=>$row['SubjectName'] ?? 'No Subject',
            'section'=>$row['SectionName'],
            'room'=>$row['RoomName'] ?? 'TBA',
            'end'=>$end,
            'color'=>$row['ColorCode'] ?? '#3498db'
        ];
    }

    $schedQuery->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Instructor Schedule - <?= htmlspecialchars("$firstName $lastName") ?></title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link rel="shortcut icon" href="images/bpclogo.png" type="image/x-icon">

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

    table{
        font-size:10px;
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

<?php include 'Tsidebar.php'; ?>
<?php include 'STopbar.php'; ?>

<div class="main-content mt-3">
<div class="content container-box">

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


<option value="1" <?= ($selectedSem==1)?'selected':'' ?>>1st Semester</option>
<option value="2" <?= ($selectedSem==2)?'selected':'' ?>>2nd Semester</option>


</select>
<button onclick="window.print()" class="btn btn-primary mb-3">
<i class="bi bi-printer"></i> Print Schedule
</button>   

</form>

<?php if(!$selectedSY): ?>

<div class="alert alert-info">
Please select a School Year.
</div>

<?php elseif(empty($schedule)): ?>

<div class="alert alert-info">
No schedules found for this school year.
</div>

<?php else: ?>

<table>

<thead>


<!-- ⭐ NEW ROW AT TOP -->
<tr>
<th colspan="<?= count($days)+1 ?>" style="background:#e9ecef;text-align:center">

<text>
<?= htmlspecialchars("$firstName $lastName") ?>
</text>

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

<th>
<?= $d ?>
</th>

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

<?= htmlspecialchars($e['subject']) ?><br>

<small><?= htmlspecialchars($e['section']) ?></small>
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