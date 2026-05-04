<?php
session_start();
include 'db.php';
include 'session_timeout.php';

if (empty($_SESSION['user']) || $_SESSION['role'] !== 'instructor') {
    header("Location: login.php");
    exit();
}

$instructorID = $_SESSION['user'];

/* ================= HANDLE REQUEST SUBMISSION ================= */
if($_SERVER['REQUEST_METHOD']=="POST" && isset($_POST['request_makeup'])){

    $sectionID     = $_POST['sectionID'];
    $curriculumID  = $_POST['curriculumID'];
    $classType     = $_POST['classType'];
    $roomID        = ($_POST['roomID'] !== "") ? $_POST['roomID'] : NULL;
    $makeupDate    = $_POST['makeupDate'];
    $startTime     = $_POST['startTime'];
    $endTime       = $_POST['endTime'];
    $dayOfWeek     = $_POST['dayOfWeek'];
    $isOnline      = $_POST['isOnline'];

    /* ==== INSERT INTO makeup_requests ==== */
    $insert = $conn->prepare("
        INSERT INTO makeup_requests
        (SectionID, CurriculumID, ClassType, IsOnline, InstructorID, RoomID,
         DayOfWeek, StartTime, EndTime, MakeupDate,
         Status, RequestedBy, CreatedAt)
        VALUES (?,?,?,?,?,?,?,?,?,?,'Pending',?,NOW())
    ");

    $insert->bind_param(
    "iisiisssssi",
    $sectionID,
    $curriculumID,
    $classType,
    $isOnline,
    $instructorID,
    $roomID,
    $dayOfWeek,
    $startTime,
    $endTime,
    $makeupDate,
    $instructorID
);

    if(!$insert->execute()){
        die("Insert Error: " . $insert->error);
    }

    /* ==== UPDATE student_notifications ==== */
    $update = $conn->prepare("
        UPDATE student_notifications 
        SET IsRequested=1 
        WHERE InstructorID=? 
        AND SectionID=? 
        AND CurriculumID=? 
        AND ClassType=? 
        AND MakeupDate=? 
        AND StartTime=? 
        AND EndTime=?
    ");

    $update->bind_param(
        "iiissss",
        $instructorID,
        $sectionID,
        $curriculumID,
        $classType,
        $makeupDate,
        $startTime,
        $endTime
    );

    if(!$update->execute()){
        die("Update Error: " . $update->error);
    }

    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

/* ================= FETCH DATA ================= */

$stmt = $conn->prepare("
SELECT 
    n.MakeupDate,
    n.DayOfWeek,
    n.StartTime,
    n.EndTime,
    n.ClassType,
    n.SectionID,
    n.CurriculumID,
    n.RoomID,
    n.IsOnline,
    n.IsRequested,

    s.SubjectCode,
    s.SubjectName,

    r.RoomName,

    COUNT(n.StudentID) AS TotalStudents,
    SUM(CASE WHEN n.Response='agree' THEN 1 ELSE 0 END) AS Agreed,
    SUM(CASE WHEN n.Response='disagree' THEN 1 ELSE 0 END) AS Disagreed

FROM student_notifications n

LEFT JOIN curriculum c ON n.CurriculumID=c.CurriculumID
LEFT JOIN subjects s ON c.SubjectID=s.SubjectID
LEFT JOIN rooms r ON n.RoomID=r.RoomID

WHERE n.InstructorID=?

GROUP BY 
    n.MakeupDate,
    n.DayOfWeek,
    n.StartTime,
    n.EndTime,
    n.ClassType,
    n.SectionID,
    n.CurriculumID,
    n.RoomID,
    n.IsOnline,
    n.IsRequested,
    s.SubjectCode,
    s.SubjectName,
    r.RoomName

ORDER BY n.MakeupDate DESC
");

$stmt->bind_param("i", $instructorID);
$stmt->execute();
$results = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Voting Summary</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link rel="shortcut icon" href="images/bpclogo.png" type="image/x-icon">
</head>

<body>
<?php include 'Tsidebar.php'; ?>
<?php include 'STopbar.php'; ?>

<div class="main-content">
<div class="container mt-4">

<h3>Make-up Class Voting Summary</h3>

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>Date</th>
<th>Day</th>
<th>Time</th>
<th>Subject</th>
<th>Room</th>
<th>Class Type</th>
<th>Agreed</th>
<th>Disagreed</th>
<th>Total Students</th>
<th>Majority</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php while($row=$results->fetch_assoc()): ?>

<?php
$agreed=(int)$row['Agreed'];
$disagreed=(int)$row['Disagreed'];

if($agreed>$disagreed){
    $majority="<span class='badge bg-success'>Agreed</span>";
}else if($disagreed>$agreed){
    $majority="<span class='badge bg-danger'>Disagreed</span>";
}else{
    $majority="<span class='badge bg-secondary'>Tie</span>";
}

$subject=$row['SubjectCode']." - ".$row['SubjectName'];

$roomDisplay=$row['IsOnline']
? "Online"
: ($row['RoomName'] ?? "N/A");
?>

<tr>

<td><?= htmlspecialchars($row['MakeupDate']) ?></td>
<td><?= htmlspecialchars($row['DayOfWeek']) ?></td>
<td>
<?= date("g:i A", strtotime($row['StartTime'])) . " - " . date("g:i A", strtotime($row['EndTime'])) ?>
</td>
<td><?= htmlspecialchars($subject) ?></td>
<td><?= htmlspecialchars($roomDisplay) ?></td>
<td><?= htmlspecialchars($row['ClassType']) ?></td>

<td class="text-success text-center fw-bold"><?= $agreed ?></td>
<td class="text-danger text-center fw-bold"><?= $disagreed ?></td>
<td class="text-center fw-bold"><?= $row['TotalStudents'] ?></td>

<td class="text-center"><?= $majority ?></td>

<td>

<?php if($row['IsRequested']==1): ?>

<span class="badge bg-warning text-dark">
Requested
</span>

<?php elseif($agreed >= 5 && $agreed > $disagreed): ?>

<form method="POST" 
onsubmit="return confirm(
'⚠️ MAKE-UP CLASS REQUEST\n\n' +
'Date: <?= $row['MakeupDate'] ?>\n' +
'Time: <?= date("g:i A", strtotime($row['StartTime'])) . " - " . date("g:i A", strtotime($row['EndTime'])) ?>\n' +
'Subject: <?= $subject ?>\n\n' +
'Agreed: <?= $agreed ?> | Disagreed: <?= $disagreed ?>\n\n' +
'This will be submitted for approval.\n\nProceed?'
);">

<input type="hidden" name="request_makeup" value="1">
<input type="hidden" name="sectionID" value="<?= $row['SectionID'] ?>">
<input type="hidden" name="curriculumID" value="<?= $row['CurriculumID'] ?>">
<input type="hidden" name="classType" value="<?= $row['ClassType'] ?>">
<input type="hidden" name="roomID" value="<?= $row['RoomID'] ?>">
<input type="hidden" name="makeupDate" value="<?= $row['MakeupDate'] ?>">
<input type="hidden" name="startTime" value="<?= $row['StartTime'] ?>">
<input type="hidden" name="endTime" value="<?= $row['EndTime'] ?>">
<input type="hidden" name="dayOfWeek" value="<?= $row['DayOfWeek'] ?>">
<input type="hidden" name="isOnline" value="<?= $row['IsOnline'] ?>">

<button type="submit" class="btn btn-primary btn-sm">
Request 
</button>

</form>

<?php else: ?>

<button class="btn btn-secondary btn-sm" disabled>
Disabled
</button>

<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

</tbody>
</table>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>