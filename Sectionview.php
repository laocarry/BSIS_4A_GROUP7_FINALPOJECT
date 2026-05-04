<?php
session_start();
include 'db.php';

// ======================== CHECK LOGIN ==========================
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'instructor') {
    header("Location: login.php");
    exit();
}

/* ============================
   GET SELECTED COURSE
============================ */
if (isset($_GET['courseID'])) {
    $_SESSION['courseID'] = (int)$_GET['courseID'];
}
$courseID = $_SESSION['courseID'] ?? null;

if (!$courseID || !is_numeric($courseID)) {
    die("<div class='alert alert-warning text-center mt-4'>No course selected.</div>");
}

/* ============================
   GET SELECTED SCHOOL YEAR
============================ */
$schoolYearID = $_GET['schoolyear'] ?? $_SESSION['schoolyear'] ?? null;

if (isset($_GET['schoolyear'])) {
    $_SESSION['schoolyear'] = (int)$_GET['schoolyear'];
}

if (!$schoolYearID) {
    die("<div class='alert alert-warning text-center mt-4'>No School Year selected.</div>");
}

/* ============================
   FETCH COURSE
============================ */
$courseQuery = $conn->query("SELECT * FROM courses WHERE CourseID = $courseID");
if (!$courseQuery || $courseQuery->num_rows === 0) {
    die("<div class='alert alert-danger text-center mt-4'>Invalid course selected.</div>");
}
$course = $courseQuery->fetch_assoc();

/* ============================
   FETCH YEARS + SEMESTERS
============================ */
$duration = !empty($course['NoOfYears']) ? (int)$course['NoOfYears'] : 4;
$semCount = !empty($course['NoOfSemesters']) ? (int)$course['NoOfSemesters'] : 2;

$years = $conn->query("
    SELECT * FROM yearlevels 
    WHERE YearLevelID <= $duration 
    ORDER BY YearLevelID ASC
");

$semesters = $conn->query("
    SELECT * FROM semesters 
    WHERE SemesterID <= $semCount 
    ORDER BY SemesterID ASC
");

/* ============================
   ADD SECTION (ADMIN ONLY)
============================ */
if (isset($_POST['addSection'])) {

    $yearID = (int)$_POST['YearLevelID'];
    $semID  = (int)$_POST['SemesterID'];
    $courseCode = $course['CourseCode'];

    $yearRow = $conn->query("
        SELECT YearName FROM yearlevels WHERE YearLevelID=$yearID
    ")->fetch_assoc();

    preg_match('/\d+/', $yearRow['YearName'], $m);
    $yearNumber = $m[0] ?? 1;

    $countRow = $conn->query("
        SELECT COUNT(*) total FROM sections
        WHERE CourseID=$courseID
        AND YearLevelID=$yearID
        AND SemesterID=$semID
        AND SchoolYearID=$schoolYearID
    ")->fetch_assoc();

    $sectionLetter = chr(65 + (int)$countRow['total']);
    $sectionName = "$courseCode $yearNumber-$sectionLetter";

    $conn->query("
        INSERT INTO sections
        (SectionName, CourseID, YearLevelID, SemesterID, SchoolYearID)
        VALUES (
            '{$conn->real_escape_string($sectionName)}',
            $courseID, $yearID, $semID, $schoolYearID
        )
    ");

    header("Location: Section.php?courseID=$courseID&schoolyear=$schoolYearID");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Make-up Requests - <?= htmlspecialchars($course['CourseName']); ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
.content { margin: 0 60px; padding: 20px 0; }
.add-btn { background-color: #04310a; color: white; }
.add-btn:hover { background-color: #4f8f5f; }
</style>
</head>

<body class="bg-white">
<?php include 'Tsidebar.php'; ?>

<div class="main-content">
<?php include 'topbar.php'; ?>

<div class="content mt-3">

<div class="mb-3">
    <a href="sectionschedule.php?schoolyear=<?= $schoolYearID ?>" 
      class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
    <h3 class="text-success mb-0">
        <?= htmlspecialchars($course['CourseName']); ?> – Make-up Class Requests
    </h3>
</div>

<!-- YEAR TABS -->
<ul class="nav nav-tabs">
<?php $first = true; $years->data_seek(0); while ($year = $years->fetch_assoc()): ?>
    <li class="nav-item">
        <button class="nav-link <?= $first ? 'active' : '' ?>"
                data-bs-toggle="tab"
                data-bs-target="#year<?= $year['YearLevelID'] ?>">
            <?= htmlspecialchars($year['YearName']); ?>
        </button>
    </li>
<?php $first = false; endwhile; ?>
</ul>

<div class="tab-content mt-3">

<?php $first = true; $years->data_seek(0); while ($year = $years->fetch_assoc()): ?>
<div class="tab-pane fade <?= $first ? 'show active' : '' ?>"
     id="year<?= $year['YearLevelID'] ?>">

<div class="row">

<?php $semesters->data_seek(0); while ($sem = $semesters->fetch_assoc()): ?>
<div class="col-md-6">
<div class="border rounded p-3 mb-3">

<h5 class="text-center text-secondary">
    <?= htmlspecialchars($sem['SemesterName']); ?>
</h5>

<?php
$sections = $conn->query("
    SELECT * FROM sections
    WHERE CourseID=$courseID
    AND YearLevelID={$year['YearLevelID']}
    AND SemesterID={$sem['SemesterID']}
    AND SchoolYearID=$schoolYearID
    ORDER BY SectionName
");
?>

<?php if ($sections->num_rows > 0): ?>
<?php while ($row = $sections->fetch_assoc()): ?>
<div class="d-flex justify-content-between align-items-center border rounded p-2 mb-2">
    <span class="fw-semibold"><?= htmlspecialchars($row['SectionName']); ?></span>

    <div class="btn-group">
     
        

        <a href="notify_makeup.php?sectionID=<?= $row['SectionID']; ?>&courseID=<?= $courseID ?>&schoolyear=<?= $schoolYearID ?>"
           class="btn btn-outline-success btn-sm">
            <i class="bi bi-bell"></i> Notify Students
        </a>
    </div>
</div>  

<?php endwhile; ?>
<?php else: ?>
<p class="text-muted text-center">No sections yet.</p>
<?php endif; ?>

<!-- ADD SECTION -->


</div>
</div>
<?php endwhile; ?>

</div>
</div>
<?php $first = false; endwhile; ?>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
