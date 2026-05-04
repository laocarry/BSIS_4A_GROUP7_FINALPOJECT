<?php
include 'db.php';
include 'session_timeout.php';

require __DIR__ . '/vendor/autoload.php';  

use PhpOffice\PhpSpreadsheet\IOFactory;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ================= ACTIVITY LOG FUNCTION ================= */
function logActivity($conn, $action) {
    $email = $_SESSION['email'] ?? 'system';
    $stmt = $conn->prepare(
        "INSERT INTO activity_logs (user_email, action) VALUES (?, ?)"
    );
    $stmt->bind_param("ss", $email, $action);
    $stmt->execute();
    $stmt->close();
}

// ==================== GET SCHOOL YEAR ====================
$schoolYearID = $_GET['schoolyear'] ?? null;

// ==================== ADD COURSE ====================
if (isset($_POST['addCourse'])) {

    // Check duplicate
    $check = $conn->prepare("SELECT CourseID FROM courses WHERE CourseCode=? AND SchoolYearID=?");
    $check->bind_param("si", $_POST['CourseCode'], $schoolYearID);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        echo "<script>alert('Program code already exists for this school year.'); window.location='course.php';</script>";
        exit;
    }

    // Insert if no duplicate
    $sql = "INSERT INTO courses (CourseCode, CourseName, NoOfYears, NoOfSemesters, SchoolYearID)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
    "ssiii",
    $_POST['CourseCode'],
    $_POST['CourseName'],
    $_POST['NoOfYears'],
    $_POST['NoOfSemesters'],
    $schoolYearID
);
    $stmt->execute();
    $stmt->close();

    logActivity(
        $conn,
        "Added course: {$_POST['CourseCode']} - {$_POST['CourseName']} (SY ID: $schoolYearID)"
    );

    header("Location: course.php");
    exit;
}

// ==================== UPDATE COURSE ====================
if (isset($_POST['updateCourse'])) {

    // Get old data
    $get = $conn->prepare("SELECT CourseCode, CourseName FROM courses WHERE CourseID=?");
    $get->bind_param("i", $_POST['CourseID']);
    $get->execute();
    $old = $get->get_result()->fetch_assoc();
    $get->close();

    $sql = "UPDATE courses 
            SET CourseCode=?, CourseName=?, NoOfYears=?, NoOfSemesters=? 
            WHERE CourseID=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssiii",
        $_POST['CourseCode'],
        $_POST['CourseName'],
        $_POST['NoOfYears'],
        $_POST['NoOfSemesters'],
        $_POST['CourseID']
    );
    $stmt->execute();
    $stmt->close();

   logActivity(
    $conn,
    "Updated course: {$old['CourseName']} → {$_POST['CourseName']}"
);


    header("Location: course.php?schoolyear=".$schoolYearID);
    exit;
}

// ==================== DELETE COURSE ====================
if (isset($_GET['delete'])) {
    $courseID = $_GET['delete'];

    // Get course name for logs
    $get = $conn->prepare("SELECT CourseCode, CourseName FROM courses WHERE CourseID=?");
    $get->bind_param("i", $courseID);
    $get->execute();
    $course = $get->get_result()->fetch_assoc();
    $get->close();

    try {
        // Deleting the course
        $stmt = $conn->prepare("DELETE FROM courses WHERE CourseID=?");
        $stmt->bind_param("i", $courseID);
        $stmt->execute();
        $stmt->close();

        logActivity(
            $conn,
            "Deleted course: {$course['CourseCode']} - {$course['CourseName']}"
        );

        // Redirecting to the course page after deletion
        echo "<script>alert('Course deleted successfully.'); window.location.href='course.php';</script>";
        exit;
    } catch (mysqli_sql_exception $e) {
        // ❗ DELETE RESTRICTION KEPT
        logActivity(
            $conn,
            "Failed to delete course (linked): {$course['CourseCode']} - {$course['CourseName']}"
        );

        // Show an alert message if the deletion failed
        echo "<script>alert('Cannot delete this program because it is linked to other data.'); window.location.href='course.php?schoolyear=".$schoolYearID."';</script>";
        exit;
    }
}

// ==================== IMPORT COURSES ====================
if (isset($_POST['importCourse'])) {
    if ($_FILES['excelFile']['error'] === UPLOAD_ERR_OK) {
        $spreadsheet = IOFactory::load($_FILES['excelFile']['tmp_name']);
        $rows = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

        $header = $rows[1];
        if (
            strtolower(trim($header['A'])) !== 'coursecode' ||
            strtolower(trim($header['B'])) !== 'coursename' ||
            strtolower(trim($header['C'])) !== 'noofyears' ||
            strtolower(trim($header['D'])) !== 'noofsemesters'
        ) {
            echo "<script>alert('Invalid Excel format.'); window.location.href='course.php?schoolyear=".$schoolYearID."';</script>";
            exit;
        }

        foreach ($rows as $i => $row) {
            if ($i == 1) continue;
            if (!$row['A'] || !$row['B']) continue;

            $stmt = $conn->prepare(
                "INSERT INTO courses (CourseCode, CourseName, NoOfYears, NoOfSemesters, SchoolYearID)
                 VALUES (?, ?, ?, ?, ?)"
            );

$noOfYears = (int)$row['C'];
$noOfYears = max(1, min($noOfYears, 4)); // limit 1–4 years

$noOfSemesters = (int)$row['D'];
$noOfSemesters = max(1, min($noOfSemesters, 2)); // limit 1–2 semesters

$stmt->bind_param("ssiii", $row['A'], $row['B'], $noOfYears, $noOfSemesters, $schoolYearID);
$stmt->execute();
$stmt->close();

            logActivity(
                $conn,
                "Imported course: {$row['A']} - {$row['B']} (SY ID: $schoolYearID)"
            );
        }

        echo "<script>alert('Programs imported successfully.'); window.location.href='course.php?schoolyear=".$schoolYearID."';</script>";
        exit;
    }
}

// ==================== FETCH COURSES ====================
$stmt = $conn->prepare("SELECT * FROM courses ORDER BY CourseID");
$stmt->execute();
$courses = $stmt->get_result();

// ==================== DROPDOWNS ====================
$yearOptions = [];
$r = $conn->query("SELECT YearLevelID, YearName FROM yearlevels");
while ($row = $r->fetch_assoc()) {
    $yearOptions[$row['YearLevelID']] = $row['YearName'];
}

$semOptions = [];
$r = $conn->query("SELECT SemesterID, SemesterName FROM semesters");
while ($row = $r->fetch_assoc()) {
    $semOptions[$row['SemesterID']] = $row['SemesterName'];
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Courses</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link rel="shortcut icon" href="images/bpclogo.png" type="image/x-icon">

<style>
/* ====== Layout ====== */
.content {
    margin: 0 60px;
    padding: 20px 0;
    box-sizing: border-box;
}

@media (max-width: 992px) {
    .content {
        margin: 0 25px;
    }
}

@media (max-width: 576px) {
    .content {
        margin: 0 12px;
    }
}

/* ====== Controls (Search / Buttons) ====== */
.table-controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.table-controls input {
    flex: 1;
    min-width: 220px;
}

/* ====== Cards ====== */
.sy-card {
    border-radius: 14px;
    padding: 16px 18px;
    background: #fff;
    border: 1px solid #eee;
    transition: all 0.2s ease-in-out;
    cursor: pointer;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.sy-card:hover {
    box-shadow: 0 8px 22px rgba(0,0,0,0.08);
    transform: translateY(-3px);
}

/* Badge (Course Code / Program Code) */
.sy-badge {
    background: #e9f2ff;
    color: #0d6efd;
    font-size: 12px;
    padding: 4px 10px;
    border-radius: 20px;
    font-weight: 500;
}

/* Card Actions */
.sy-actions i {
    font-size: 16px;
    cursor: pointer;
}

.sy-actions i:hover {
    opacity: .75;
}

/* ====== Text ====== */
.sy-card h5 {
    font-size: 16px;
    margin-top: 10px;
    margin-bottom: 6px;
}

.sy-card p {
    font-size: 14px;
    margin-bottom: 4px;
}

/* ====== Responsive Grid ====== */
@media (max-width: 768px) {
    .sy-card h5 {
        font-size: 15px;
    }
    .sy-card p {
        font-size: 13px;
    }
}
</style>

</head>

<body class="bg-light">
<?php include 'sidebar.php'; ?>
<div class="main-content">
<?php include 'topbar.php'; ?>
<?php include 'Cpanel.php'; ?>

<div class="content">

<div class="mb-3">
    <a href="schoolyear.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="d-flex justify-content-between mb-3">
<input type="text" id="searchInput" class="form-control w-25" placeholder="Search program...">

<div>
<button
class="btn btn-dark me-2"
data-bs-toggle="modal"
data-bs-target="#importCourseModal">

<i class="bi bi-upload"></i> Import

</button>

<button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addCourseModal">
<i class="bi bi-plus-circle"></i> Add
</button>
</div>
</div>

<div class="modal fade" id="importCourseModal">

<div class="modal-dialog modal-sm modal-dialog-centered">
<div class="modal-content">

<form method="POST" enctype="multipart/form-data" class="p-3">

<input type="hidden" name="importCourse" value="1">

<h6 class="text-center mb-3">Import Programs</h6>

<div class="text-center mb-3">

<a href="download_template.php?type=course" class="btn btn-success btn-sm">

<i class="bi bi-download"></i> Download Format

</a>

</div>

<input
type="file"
name="excelFile"
class="form-control mb-3"
accept=".xlsx,.xls"
required>

<div class="text-end">

<button
type="button"
class="btn btn-secondary btn-sm"
data-bs-dismiss="modal">
Cancel
</button>

<button
class="btn btn-dark btn-sm">
Import
</button>

</div>

</form>

</div>
</div>
</div>



<h5 class="mb-3">Program List</h5>

<div class="row" id="courseCards">
<?php while ($row = $courses->fetch_assoc()): ?>
<div class="col-md-4 mb-3 course-item">
<div class="sy-card" onclick="window.location='Curriculum.php?courseID=<?= $row['CourseID'] ?>'">
<div class="d-flex justify-content-between align-items-start">
<span class="sy-badge"><?= htmlspecialchars($row['CourseCode']) ?></span>
<div class="sy-actions">
<i class="bi bi-pencil text-primary" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['CourseID'] ?>" onclick="event.stopPropagation();"></i>
<i class="bi bi-trash text-danger ms-2"
   onclick="deleteCourse(event, <?= $row['CourseID'] ?>, <?= $schoolYearID ?>)">
</i>
</div>
</div>
<h5 class="mt-3 mb-1"><?= htmlspecialchars($row['CourseName']) ?></h5>
<?php 
    // Extract only digits from the label (e.g. "4th year" => "4")
    $yearsLabel = $yearOptions[$row['NoOfYears']] ?? $row['NoOfYears'];
    $yearsNumber = preg_replace('/\D/', '', $yearsLabel); 
?>
<p class="text-muted mb-1">Years: <?= htmlspecialchars($yearsNumber) ?></p>
<p class="text-muted mb-0">Semesters: <?= htmlspecialchars($semOptions[$row['NoOfSemesters']] ?? $row['NoOfSemesters']) ?></p>
</div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal<?= $row['CourseID'] ?>" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content">
<form method="POST">
<div class="modal-header bg-primary text-white">
<h5 class="modal-title">Edit Course</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<input type="hidden" name="CourseID" value="<?= $row['CourseID'] ?>">
<div class="mb-3">
<label class="form-label">Course Code</label>
<input type="text" name="CourseCode" class="form-control" value="<?= htmlspecialchars($row['CourseCode']) ?>" required>
</div>
<div class="mb-3">
<label class="form-label">Course Name</label>
<input type="text" name="CourseName" class="form-control" value="<?= htmlspecialchars($row['CourseName']) ?>" required>
</div>
<div class="mb-3">
<label class="form-label">No. of Years</label>
<select name="NoOfYears" class="form-select">
<?php foreach ($yearOptions as $id => $name): ?>
<option value="<?= $id ?>" <?= ($row['NoOfYears'] == $id) ? 'selected' : '' ?>><?= htmlspecialchars($name) ?></option>
<?php endforeach; ?>
</select>
</div>
<div class="mb-3">
<label class="form-label">No. of Semesters</label>
<select name="NoOfSemesters" class="form-select">
<?php foreach ($semOptions as $id => $name): ?>
<option value="<?= $id ?>" <?= ($row['NoOfSemesters'] == $id) ? 'selected' : '' ?>><?= htmlspecialchars($name) ?></option>
<?php endforeach; ?>
</select>
</div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
<button type="submit" name="updateCourse" class="btn btn-primary">Save Changes</button>
</div>
</form>
</div>
</div>
</div>
<?php endwhile; ?>
</div>
</div>
</div>

<!-- ADD MODAL -->
<div class="modal fade" id="addCourseModal" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content">
<form method="POST">
<div class="modal-header bg-success text-white">
<h5 class="modal-title">Add New Course</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<div class="mb-3">
<label class="form-label">Course Code</label>
<input type="text" name="CourseCode" class="form-control" required>
</div>
<div class="mb-3">
<label class="form-label">Course Name</label>
<input type="text" name="CourseName" class="form-control" required>
</div>
<div class="mb-3">
<label class="form-label">No. of Years</label>
<select name="NoOfYears" class="form-select" required>
<option value="">Select</option>
<?php foreach ($yearOptions as $id => $name): ?>
<option value="<?= $id ?>"><?= htmlspecialchars($name) ?></option>
<?php endforeach; ?>
</select>
</div>
<div class="mb-3">
<label class="form-label">No. of Semesters</label>
<select name="NoOfSemesters" class="form-select" required>
<option value="">Select</option>
<?php foreach ($semOptions as $id => $name): ?>
<option value="<?= $id ?>"><?= htmlspecialchars($name) ?></option>
<?php endforeach; ?>
</select>
</div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
<button type="submit" name="addCourse" class="btn btn-success">Add Course</button>
</div>
</form>
</div>
</div>
</div>

<script>
function deleteCourse(e, courseID, schoolYearID) {
    e.stopPropagation(); // STOP card click

    if (confirm('Delete this course?')) {
        window.location = '?delete=' + courseID + '&schoolyear=' + schoolYearID;
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.getElementById("searchInput").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    document.querySelectorAll(".course-item").forEach(card => {
        card.style.display = card.textContent.toLowerCase().includes(filter) ? "" : "none";
    });
});
</script>

</body>
</html>