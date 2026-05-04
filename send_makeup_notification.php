<?php
session_start();
include 'db.php';

if (!isset($_POST['requestID'])) {
    header("Location: teacher_view_request.php");
    exit();
}

$requestID = intval($_POST['requestID']);

/* ================= CHECK IF ALREADY SENT ================= */

$check = $conn->prepare("
SELECT NotificationSent
FROM makeup_requests
WHERE RequestID = ?
");

$check->bind_param("i", $requestID);
$check->execute();
$checkResult = $check->get_result()->fetch_assoc();

if ($checkResult && $checkResult['NotificationSent'] == 1) {
    header("Location: teacher_view_request.php");
    exit();
}

/* ================= GET REQUEST DETAILS ================= */

$stmt = $conn->prepare("
SELECT 
    mr.SectionID,
    mr.CurriculumID,
    mr.RoomID,
    mr.ClassType,
    mr.IsOnline,
    mr.StartTime,
    mr.EndTime,
    mr.DayOfWeek,
    mr.MakeupDate,
    mr.Status,
    mr.RequestedBy,
    s.SectionName
FROM makeup_requests mr
JOIN sections s ON mr.SectionID = s.SectionID
WHERE mr.RequestID = ?
");

$stmt->bind_param("i", $requestID);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

$sectionID = $data['SectionID'];
$sectionName = $data['SectionName'];
$curriculumID = $data['CurriculumID'];
$roomID = $data['RoomID'];
$classType = $data['ClassType'];
$isOnline = $data['IsOnline'];
$start = $data['StartTime'];
$end = $data['EndTime'];
$day = $data['DayOfWeek'];
$date = $data['MakeupDate'];
$status = $data['Status'];
$instructorID = $data['RequestedBy'];

/* ================= MESSAGE ================= */

if ($status === "Approved") {
    $notifMessage = "✅ Your make-up class on $date ($day) from $start to $end has been APPROVED.";
} else {
    $notifMessage = "❌ Your make-up class on $date ($day) from $start to $end was REJECTED.";
}

/* ================= GET STUDENTS ================= */

$secLower = strtolower(trim($sectionName));

$stmtStudents = $conn->prepare("
SELECT StudentID
FROM student
WHERE LOWER(CONCAT(Course,' ',Year_lvl,'-',Section)) = ?
");

$stmtStudents->bind_param("s", $secLower);
$stmtStudents->execute();
$resStudents = $stmtStudents->get_result();

/* ================= INSERT NOTIFICATIONS ================= */

while ($student = $resStudents->fetch_assoc()) {

    $stmtInsert = $conn->prepare("
        INSERT INTO student_notifications
        (StudentID, InstructorID, SectionID, CurriculumID,
         RoomID, ClassType, IsOnline, Message,
         StartTime, EndTime, DayOfWeek, MakeupDate,
         IsRead, CreatedAt)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, NOW())
    ");

    $roomBind = $roomID ?? 0;

    $stmtInsert->bind_param(
        "iiiississsss",
        $student['StudentID'],
        $instructorID,
        $sectionID,
        $curriculumID,
        $roomBind,
        $classType,
        $isOnline,
        $notifMessage,
        $start,
        $end,
        $day,
        $date
    );

    $stmtInsert->execute();
    $stmtInsert->close();
}

$stmtStudents->close();

/* ================= MARK AS SENT ================= */

$update = $conn->prepare("
UPDATE makeup_requests
SET NotificationSent = 1
WHERE RequestID = ?
");

$update->bind_param("i", $requestID);
$update->execute();
$update->close();

/* ================= REDIRECT ================= */

header("Location: teacher_view_request.php");
exit();
?>