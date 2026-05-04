<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include 'db.php';
include 'session_timeout.php';
require __DIR__ . '/vendor/autoload.php'; // For PhpSpreadsheet

// ========================= VALIDATE COURSE =========================
if (isset($_GET['courseID'])) $_SESSION['courseID'] = (int) $_GET['courseID'];
$courseID = $_SESSION['courseID'] ?? ($_GET['course_id'] ?? null);
if (!$courseID || !is_numeric($courseID)) die("<div class='alert alert-warning'>No course selected.</div>");

$courseQuery = $conn->query("SELECT * FROM courses WHERE CourseID = $courseID");
if (!$courseQuery || $courseQuery->num_rows === 0) die("<div class='alert alert-danger'>Invalid course selected.</div>");
$course = $courseQuery->fetch_assoc();

$duration = !empty($course['NoOfYears']) ? (int)$course['NoOfYears'] : 4;
$semCount = !empty($course['NoOfSemesters']) ? (int)$course['NoOfSemesters'] : 2;

$years = $conn->query("SELECT * FROM yearlevels WHERE YearLevelID <= $duration ORDER BY YearLevelID ASC");
$semesters = $conn->query("SELECT * FROM semesters WHERE SemesterID <= $semCount ORDER BY SemesterID ASC");

// ========================= FETCH ROOM TYPES =========================
$roomTypes = $conn->query("SELECT * FROM roomtypes ORDER BY RoomTypeName");

// ========================= ADD SUBJECT + ASSIGN TO CURRICULUM =========================
if (isset($_POST['addSubjectModal'])) {
    $subCode = $_POST['SubjectCode'];
    $subName = $_POST['SubjectName'];
    $units   = $_POST['Units'];
    $roomID  = $_POST['RoomTypeID'];
    $color   = $_POST['ColorCode'];
    $yearID  = $_POST['YearLevelID'];
    $semID   = $_POST['SemesterID'];

    $stmt = $conn->prepare("INSERT INTO subjects (SubjectCode, SubjectName, Units, RoomTypeID, ColorCode, CourseID) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssissi", $subCode, $subName, $units, $roomID, $color, $courseID);
    $stmt->execute();
    $subjectID = $stmt->insert_id;
    $stmt->close();

    $stmt2 = $conn->prepare("INSERT INTO curriculum (CourseID, YearLevelID, SemesterID, SubjectID) VALUES (?, ?, ?, ?)");
    $stmt2->bind_param("iiii", $courseID, $yearID, $semID, $subjectID);
    $stmt2->execute();
    $stmt2->close();

    header("Location: Curriculum.php?courseID=$courseID");
    exit;
}

// ========================= IMPORT CURRICULUM PER SEMESTER =========================
if (isset($_POST['importCurriculum'])) {
    $yearID = $_POST['YearLevelID'];
    $semID  = $_POST['SemesterID'];

    if (isset($_FILES['excelFile']) && $_FILES['excelFile']['tmp_name']) {
        $fileTmp = $_FILES['excelFile']['tmp_name'];
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($fileTmp);
        $sheet = $spreadsheet->getActiveSheet()->toArray();

        // Default RoomTypeID (change to an existing RoomTypeID in your table)
        $defaultRoomID = 1; // For example, 1 = Lecture

        foreach ($sheet as $index => $row) {
    if ($index === 0) continue;  // Skip header row
            $subCode = trim($row[0] ?? '');
            $subName = trim($row[1] ?? '');
            $units = (int)($row[2] ?? 0);
            $units = max(1, min($units, 3)); // ensure units are between 1 and 3
            $color   = $row[3] ?? '#f8faf9';
            $roomName = trim($row[4] ?? '');

            // Lookup RoomTypeID from name
            $roomID = null;
            if ($roomName) {
                $stmtRoom = $conn->prepare("SELECT RoomTypeID FROM roomtypes WHERE RoomTypeName=? LIMIT 1");
                $stmtRoom->bind_param("s", $roomName);
                $stmtRoom->execute();
                $resultRoom = $stmtRoom->get_result();
                if ($rowRoom = $resultRoom->fetch_assoc()) {
                    $roomID = $rowRoom['RoomTypeID'];
                }
                $stmtRoom->close();
            }

            // Assign default if lookup fails
            if (!$roomID) $roomID = $defaultRoomID;

            if ($subCode && $subName) {
                // Insert into subjects
                $stmt = $conn->prepare("INSERT INTO subjects (SubjectCode, SubjectName, Units, CourseID, ColorCode, RoomTypeID) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssissi", $subCode, $subName, $units, $courseID, $color, $roomID);
                $stmt->execute();
                $subjectID = $stmt->insert_id;
                $stmt->close();

                // Insert into curriculum
                $stmt2 = $conn->prepare("INSERT INTO curriculum (CourseID, YearLevelID, SemesterID, SubjectID) VALUES (?, ?, ?, ?)");
                $stmt2->bind_param("iiii", $courseID, $yearID, $semID, $subjectID);
                $stmt2->execute();
                $stmt2->close();
            }
        }

        header("Location: ".$_SERVER['PHP_SELF']."?courseID=$courseID");
        exit;
    }
}



// ========================= DELETE SUBJECT FROM CURRICULUM =========================
/* ================= DELETE CURRICULUM (WITH CHECK) ================= */
if (isset($_GET['deleteCurriculum'])) {

    $id = (int) $_GET['deleteCurriculum'];

    /* CHECK IF USED IN CLASS SCHEDULE */
    $checkSchedule = $conn->prepare("SELECT 1 FROM classschedules WHERE CurriculumID=? LIMIT 1");
    $checkSchedule->bind_param("i", $id);
    $checkSchedule->execute();
    $checkSchedule->store_result();

    /* CHECK IF USED IN STUDENT NOTIFICATIONS */
    $checkNotif = $conn->prepare("SELECT 1 FROM student_notifications WHERE CurriculumID=? LIMIT 1");
    $checkNotif->bind_param("i", $id);
    $checkNotif->execute();
    $checkNotif->store_result();

    if ($checkSchedule->num_rows > 0 || $checkNotif->num_rows > 0) {

        echo "<script>
        alert('Cannot delete this subject because it is still used in Schedule or Notifications.');
        window.location.href='Curriculum.php';
        </script>";
        exit;
    }

    /* GET SUBJECT NAME FOR LOG */
    $get = $conn->prepare("
        SELECT s.SubjectName
        FROM curriculum c
        JOIN subjects s ON c.SubjectID=s.SubjectID
        WHERE c.CurriculumID=?
    ");
    $get->bind_param("i", $id);
    $get->execute();
    $subject = $get->get_result()->fetch_assoc();

    /* DELETE CURRICULUM */
   /* GET SUBJECT ID FIRST */
$getSub = $conn->prepare("SELECT SubjectID FROM curriculum WHERE CurriculumID=?");
$getSub->bind_param("i", $id);
$getSub->execute();
$resSub = $getSub->get_result()->fetch_assoc();
$subjectID = $resSub['SubjectID'];
$getSub->close();

/* DELETE FROM CURRICULUM */
$stmt = $conn->prepare("DELETE FROM curriculum WHERE CurriculumID=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

/* DELETE SUBJECT FROM SUBJECTS TABLE */
$stmt2 = $conn->prepare("DELETE FROM subjects WHERE SubjectID=?");
$stmt2->bind_param("i", $subjectID);
$stmt2->execute();
$stmt2->close();

    if(function_exists('logActivity')){
    logActivity($conn, "Deleted curriculum subject: {$subject['SubjectName']}");
}

    echo "<script>
    alert('Subject removed from curriculum successfully.');
    window.location.href='Curriculum.php';
    </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Curriculum - <?= htmlspecialchars($course['CourseName']) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
.content { margin:0 60px; padding:20px 0; }
.semester-box { background:#fff; border-radius:10px; padding:15px; box-shadow:0 0 5px rgba(0,0,0,0.1); margin-bottom:20px; }
.subject-card { border:1px solid #ddd; border-radius:6px; padding:8px 12px; background:#f8faf9; display:flex; justify-content:space-between; align-items:center; margin-bottom:5px; }
.add-btn { border:1px dashed #0d6efd; background-color:#f0f8ff; color:#0d6efd; width:100%; }
.add-btn:hover { background-color:#0d6efd; color:#fff; }
</style>
</head>
<body class="bg-white">

<?php include 'sidebar.php'; ?>
<div class="main-content">
<?php include 'topbar.php'; ?>
<div class="content">
<?php if (!empty($errorMsg)): ?>
<div class="alert alert-danger"><?= htmlspecialchars($errorMsg) ?></div>
<?php endif; ?>


<div class="mb-3">
    <a href="course.php?schoolyear=1= $_SESSION['SchoolYearID'] ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<h3 class="text-dark mb-4">
    <?= htmlspecialchars($course['CourseName']) ?> Curriculum
</h3>

<!-- YEAR TABS -->
<ul class="nav nav-tabs" id="yearTabs" role="tablist">
<?php $first = true; $years->data_seek(0); while ($year = $years->fetch_assoc()): ?>
<li class="nav-item">
<button class="nav-link <?= $first ? 'active' : '' ?>" data-bs-toggle="tab" data-bs-target="#year-<?= $year['YearLevelID'] ?>"><?= htmlspecialchars($year['YearName']) ?></button>
</li>
<?php $first = false; endwhile; ?>
</ul>

<div class="tab-content mt-3">
<?php $first = true; $years->data_seek(0); while ($year = $years->fetch_assoc()): ?>
<div class="tab-pane fade <?= $first ? 'show active' : '' ?>" id="year-<?= $year['YearLevelID'] ?>">
<div class="row">

<?php $semesters->data_seek(0); while($sem=$semesters->fetch_assoc()): ?>
<div class="col-md-6">
<div class="semester-box">
<h5 class="text-center text-secondary"><?= htmlspecialchars($sem['SemesterName']) ?></h5>

<?php
$curriculumQuery = $conn->query("
SELECT c.CurriculumID, s.SubjectCode, s.SubjectName, s.ColorCode
FROM curriculum c
JOIN subjects s ON c.SubjectID=s.SubjectID
WHERE c.CourseID=$courseID AND c.YearLevelID={$year['YearLevelID']} AND c.SemesterID={$sem['SemesterID']}
ORDER BY s.SubjectCode
");
while($row=$curriculumQuery->fetch_assoc()):
$color = !empty($row['ColorCode']) ? $row['ColorCode'] : '#f8faf9';
?>
<div class="subject-card" style="background-color:<?= htmlspecialchars($color) ?>">
<span><strong><?= $row['SubjectCode'] ?></strong> - <?= $row['SubjectName'] ?></span>
<a href="?courseID=<?= $courseID ?>&deleteCurriculum=<?= $row['CurriculumID'] ?>" 
class="btn btn-sm btn-outline-danger"
onclick="return confirm('Delete this subject?')"><i class="bi bi-trash"></i></a>
</div>
<?php endwhile; ?>

<!-- ADD SUBJECT BUTTON -->
<?php $modalID = "addSubjectModal-$courseID-{$year['YearLevelID']}-{$sem['SemesterID']}"; ?>
<button class="btn add-btn mt-2" data-bs-toggle="modal" data-bs-target="#<?= $modalID ?>">+ Add Subject</button>

<!-- IMPORT BUTTON -->
<?php $importModalID = "importModal-{$year['YearLevelID']}-{$sem['SemesterID']}"; ?>
<button class="btn add-btn mt-2" data-bs-toggle="modal" data-bs-target="#<?= $importModalID ?>">
    <i class="bi bi-upload"></i> Import Subject
</button>


<!-- ADD SUBJECT MODAL -->
<div class="modal fade" id="<?= $modalID ?>" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content">
<form method="POST">
<div class="modal-header bg-success text-white">
<h5 class="modal-title">Add New Subject</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">

<input type="hidden" name="YearLevelID" value="<?= $year['YearLevelID'] ?>">
<input type="hidden" name="SemesterID" value="<?= $sem['SemesterID'] ?>">

<div class="mb-3">
<label class="form-label">Subject Code</label>
<input type="text" name="SubjectCode" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Subject Name</label>
<input type="text" name="SubjectName" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Units</label>
    <input type="number" name="Units" class="form-control" value="1" min="1" max="3"
        onkeydown="return false"  <!-- block typing -->
</div>

<div class="mb-3">
<label class="form-label">Room Type</label>
<select name="RoomTypeID" class="form-select" required>
<option value="">Select</option>
<?php $roomTypes->data_seek(0); while($rt=$roomTypes->fetch_assoc()): ?>
<option value="<?= $rt['RoomTypeID'] ?>"><?= htmlspecialchars($rt['RoomTypeName']) ?></option>
<?php endwhile; ?>
</select>
</div>

<div class="mb-3">
<label class="form-label">Color</label>
<input type="color" name="ColorCode" class="form-control form-control-color" value="#000000">
</div>

</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
<button type="submit" name="addSubjectModal" class="btn btn-success">Add Subject</button>
</div>
</form>
</div>
</div>
</div>

<!-- IMPORT MODAL -->
<div class="modal fade" id="<?= $importModalID ?>" tabindex="-1">
<div class="modal-dialog modal-sm modal-dialog-centered">
<div class="modal-content">

<form method="POST" enctype="multipart/form-data" class="p-3">

<input type="hidden" name="YearLevelID" value="<?= $year['YearLevelID'] ?>">
<input type="hidden" name="SemesterID" value="<?= $sem['SemesterID'] ?>">

<h6 class="text-center mb-3">Import Subjects</h6>

<div class="text-center mb-3">

<a href="download_template.php?type=curriculum" class="btn btn-success btn-sm">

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
type="submit"
name="importCurriculum"
class="btn btn-dark btn-sm">
Import
</button>

</div>

</form>

</div>
</div>
</div>
<!-- END IMPORT MODAL -->

</div>
</div>
<?php endwhile; ?>
</div>
</div>
<?php $first = false; endwhile; ?>
</div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
