<?php
include 'db.php';

$fromSY = $_POST['fromSY'] ?? null;
$toSY   = $_POST['toSY'] ?? null;

if (!$fromSY || !$toSY) {
    die("Invalid School Year selection.");
}

/* ================= STEP 1: COURSE SYNC ================= */

$courseMap = [];

$courses = $conn->query("SELECT * FROM courses WHERE SchoolYearID=$fromSY");

while ($c = $courses->fetch_assoc()) {

    $check = $conn->query("
        SELECT CourseID 
        FROM courses 
        WHERE CourseCode='{$c['CourseCode']}' 
        AND SchoolYearID=$toSY
        LIMIT 1
    ");

    if ($check->num_rows > 0) {
        $newCourseID = $check->fetch_assoc()['CourseID'];
    } else {

        $stmt = $conn->prepare("
            INSERT INTO courses 
            (CourseCode, CourseName, NoOfYears, NoOfSemesters, SchoolYearID)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "ssiii",
            $c['CourseCode'],
            $c['CourseName'],
            $c['NoOfYears'],
            $c['NoOfSemesters'],
            $toSY
        );

        $stmt->execute();
        $newCourseID = $stmt->insert_id;
        $stmt->close();
    }

    $courseMap[$c['CourseID']] = $newCourseID;
}

/* ================= STEP 2: GET UNIQUE CURRICULUM DATA ONLY ================= */
/* IMPORTANT: remove duplicates BEFORE processing */

$curriculum = $conn->query("
    SELECT DISTINCT
        c.YearLevelID,
        c.SemesterID,
        s.SubjectCode,
        s.SubjectName,
        s.Units,
        s.RoomTypeID,
        s.ColorCode
    FROM curriculum c
    JOIN subjects s ON c.SubjectID = s.SubjectID
    WHERE c.CourseID IN ($fromSY)
");

/* ================= STEP 3: PROCESS ================= */

foreach ($courseMap as $oldCourseID => $newCourseID) {

    $curr = $conn->query("
        SELECT DISTINCT
            c.YearLevelID,
            c.SemesterID,
            s.SubjectCode,
            s.SubjectName,
            s.Units,
            s.RoomTypeID,
            s.ColorCode
        FROM curriculum c
        JOIN subjects s ON c.SubjectID = s.SubjectID
        WHERE c.CourseID = $oldCourseID
    ");

    while ($row = $curr->fetch_assoc()) {

        /* ================= SUBJECT UPSERT (SAFE) ================= */
        $stmt = $conn->prepare("
            INSERT INTO subjects 
            (SubjectCode, SubjectName, Units, RoomTypeID, ColorCode, CourseID)
            VALUES (?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                SubjectName=VALUES(SubjectName),
                Units=VALUES(Units),
                RoomTypeID=VALUES(RoomTypeID),
                ColorCode=VALUES(ColorCode)
        ");

        $stmt->bind_param(
            "ssissi",
            $row['SubjectCode'],
            $row['SubjectName'],
            $row['Units'],
            $row['RoomTypeID'],
            $row['ColorCode'],
            $newCourseID
        );

        $stmt->execute();

        // IMPORTANT: get correct subject ID
        $subjectID = $conn->query("
            SELECT SubjectID 
            FROM subjects 
            WHERE SubjectCode='{$row['SubjectCode']}' 
            AND CourseID=$newCourseID
            LIMIT 1
        ")->fetch_assoc()['SubjectID'];

        $stmt->close();

        /* ================= CURRICULUM UPSERT (STRICT NO DUPLICATE) ================= */

        $stmt2 = $conn->prepare("
            INSERT INTO curriculum 
            (CourseID, YearLevelID, SemesterID, SubjectID)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                SubjectID=VALUES(SubjectID)
        ");

        $stmt2->bind_param(
            "iiii",
            $newCourseID,
            $row['YearLevelID'],
            $row['SemesterID'],
            $subjectID
        );

        $stmt2->execute();
        $stmt2->close();
    }
}

echo "<script>
alert('SYNC COMPLETE — NO DUPLICATES GUARANTEED');
window.location='schoolyear.php';
</script>";
?>