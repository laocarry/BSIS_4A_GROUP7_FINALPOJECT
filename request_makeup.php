<?php
session_start();
include 'db.php';

if(empty($_SESSION['user']) || $_SESSION['role']!=='instructor'){
    header("Location: login.php");
    exit();
}

$email=$_SESSION['user'];

$stmt=$conn->prepare("
SELECT InstructorID FROM instructor WHERE Email=?
");

$stmt->bind_param("s",$email);
$stmt->execute();
$instructor=$stmt->get_result()->fetch_assoc();
$stmt->close();

$requestedBy=$instructor['InstructorID'] ?? 0;

/* ================= RECEIVE POST ================= */

$sectionID=$_POST['sectionID'] ?? null;
$curriculumID=$_POST['curriculumID'] ?? null;
$classType=$_POST['classType'] ?? null;
$roomID=$_POST['roomID'] ?? null;
$makeupDate=$_POST['makeupDate'] ?? null;
$startTime=$_POST['startTime'] ?? null;
$endTime=$_POST['endTime'] ?? null;

if(!$sectionID || !$curriculumID || !$classType || !$makeupDate || !$startTime || !$endTime){
    die("Invalid make-up request data.");
}

/* ================= INSERT REQUEST ================= */

$isOnline = empty($roomID) ? 1 : 0;
$dayOfWeek = date('l', strtotime($makeupDate));

$stmt=$conn->prepare("
INSERT INTO makeup_requests
(SectionID,CurriculumID,ClassType,IsOnline,
InstructorID,RoomID,DayOfWeek,
StartTime,EndTime,MakeupDate,RequestedBy)
VALUES (?,?,?,?,?,?,?,?,?,?,?)
");

$stmt->bind_param(
"iisiiissssi",
$sectionID,
$curriculumID,
$classType,
$isOnline,
$requestedBy,
$roomID,
$dayOfWeek,
$startTime,
$endTime,
$makeupDate,
$requestedBy
);

if($stmt->execute()){
    echo "<script>
    alert('Request submitted successfully');
    window.location='makeup_summary.php';
    </script>";
}else{
    echo $stmt->error;
}
?>