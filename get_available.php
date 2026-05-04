<?php
include 'db.php';

header('Content-Type: application/json');

$sectionID   = $_GET['sectionID'] ?? null;
$day         = $_GET['day'] ?? null;
$start       = $_GET['start'] ?? null;
$end         = $_GET['end'] ?? null;
$curriculumID = $_GET['curriculumID'] ?? null;

if(!$sectionID || !$day || !$start || !$end || !$curriculumID){
    echo json_encode(['status'=>'error','message'=>'Missing data']);
    exit;
}

/* ================= GET SEMESTER & SCHOOLYEAR FROM SECTION ================= */
$secQ = mysqli_query($conn, "
    SELECT SemesterID, SchoolYearID
    FROM sections 
    WHERE SectionID = $sectionID
");
$secData = mysqli_fetch_assoc($secQ);

$semID = $secData['SemesterID'] ?? 0;
$schoolYearID = $secData['SchoolYearID'] ?? 0;

/* ================= GET SUBJECT ================= */
$subQ = mysqli_query($conn, "
    SELECT SubjectID 
    FROM curriculum 
    WHERE CurriculumID = $curriculumID
");
$subjectID = mysqli_fetch_assoc($subQ)['SubjectID'] ?? 0;

/* ================= GET ROOM TYPE ================= */
$roomTypeQ = mysqli_query($conn, "
    SELECT RoomTypeID 
    FROM subjects 
    WHERE SubjectID = $subjectID
");
$roomTypeID = mysqli_fetch_assoc($roomTypeQ)['RoomTypeID'] ?? 0;


/* ================= AVAILABLE TEACHERS (FILTER BY SEMESTER & SCHOOLYEAR) ================= */
$teacherSql = "
    SELECT DISTINCT i.instructorID, 
           CONCAT(i.Lastname, ', ', i.Firstname) AS FullName
    FROM instructor i
    JOIN teachersubjects ts ON ts.instructorID = i.instructorID
    WHERE ts.SubjectID = $subjectID
    AND NOT EXISTS (
        SELECT 1 
        FROM classschedules cs
        JOIN sections s ON cs.SectionID = s.SectionID
        WHERE cs.DayOfWeek = '$day'
        AND s.SemesterID = $semID
        AND s.SchoolYearID = $schoolYearID
        AND cs.InstructorID = i.instructorID
        AND (cs.StartTime < '$end' AND cs.EndTime > '$start')
    )
    ORDER BY i.Lastname
";

$teacherRes = mysqli_query($conn, $teacherSql);
$teachers = [];
while($row = mysqli_fetch_assoc($teacherRes)){
    $teachers[] = $row;
}


/* ================= AVAILABLE ROOMS (FILTER BY SEMESTER & SCHOOLYEAR) ================= */
$roomSql = "
    SELECT r.RoomID, r.RoomName
    FROM rooms r
    WHERE r.RoomTypeID = $roomTypeID
    AND NOT EXISTS (
        SELECT 1 
        FROM classschedules cs
        JOIN sections s ON cs.SectionID = s.SectionID
        WHERE cs.DayOfWeek = '$day'
        AND s.SemesterID = $semID
        AND s.SchoolYearID = $schoolYearID
        AND cs.RoomID = r.RoomID
        AND (cs.StartTime < '$end' AND cs.EndTime > '$start')
    )
    ORDER BY r.RoomName
";

$roomRes = mysqli_query($conn, $roomSql);
$rooms = [];
while($row = mysqli_fetch_assoc($roomRes)){
    $rooms[] = $row;
}

/* ================= RETURN JSON ================= */
echo json_encode([
    'status' => 'success',
    'teachers' => $teachers,
    'rooms' => $rooms
]);
?>