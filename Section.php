<?php
session_start();
include 'db.php';
include 'session_timeout.php';

// ============================
// ACTIVITY LOG FUNCTION
// ============================
function logActivity($conn, $action) {
    $userEmail = $_SESSION['email'] ?? 'system'; // replace with session email
    $stmt = $conn->prepare("INSERT INTO activity_logs (user_email, action) VALUES (?, ?)");
    $stmt->bind_param("ss", $userEmail, $action);
    $stmt->execute();
    $stmt->close();
}

// ============================
// GET SELECTED COURSE
// ============================
if (isset($_GET['courseID'])) {
    $_SESSION['courseID'] = (int)$_GET['courseID'];
}
$courseID = $_SESSION['courseID'] ?? null;

if (!$courseID || !is_numeric($courseID)) {
    die("<div class='alert alert-warning text-center mt-4'>No course selected.</div>");
}

// ============================
// GET SELECTED SCHOOL YEAR
// ============================
$schoolYearID = $_GET['schoolyear'] ?? $_SESSION['schoolyear'] ?? null;

if (isset($_GET['schoolyear'])) {
    $_SESSION['schoolyear'] = (int)$_GET['schoolyear'];
}

if (!$schoolYearID) {
    die("<div class='alert alert-warning text-center mt-4'>No School Year selected.</div>");
}

// ============================
// FETCH COURSE
// ============================
$courseQuery = $conn->query("SELECT * FROM courses WHERE CourseID = $courseID");
if (!$courseQuery || $courseQuery->num_rows === 0) {
    die("<div class='alert alert-danger text-center mt-4'>Invalid course selected.</div>");
}
$course = $courseQuery->fetch_assoc();

// ============================
// FETCH YEARS + SEMESTERS
// ============================
$duration = !empty($course['NoOfYears']) ? (int)$course['NoOfYears'] : 4;
$semCount = !empty($course['NoOfSemesters']) ? (int)$course['NoOfSemesters'] : 2;

$years = $conn->query("SELECT * FROM yearlevels WHERE YearLevelID <= $duration ORDER BY YearLevelID ASC");
$semesters = $conn->query("SELECT * FROM semesters WHERE SemesterID <= $semCount ORDER BY SemesterID ASC");

// ============================
// ADD SECTION
// ============================
if (isset($_POST['addSection'])) {
    $yearID = (int)$_POST['YearLevelID'];
    $semID = (int)$_POST['SemesterID'];
    $courseCode = $course['CourseCode'];

    // Get YearName to extract numeric
    $yearRow = $conn->query("SELECT YearName FROM yearlevels WHERE YearLevelID=$yearID")->fetch_assoc();
    $yearNumber = 0;
    if (preg_match('/\d+/', $yearRow['YearName'], $matches)) {
        $yearNumber = (int)$matches[0];
    }

    // Count existing sections in this course+year+sem+schoolyear
    $countQuery = $conn->query("
        SELECT COUNT(*) AS total 
        FROM sections 
        WHERE CourseID=$courseID 
        AND YearLevelID=$yearID 
        AND SemesterID=$semID
        AND SchoolYearID=$schoolYearID
    ");
    $countRow = $countQuery->fetch_assoc();
    $nextIndex = (int)$countRow['total'] + 1;

    $sectionLetter = chr(64 + $nextIndex);
    $sectionName = "$courseCode $yearNumber-$sectionLetter";

    // Prevent duplicates
    $check = $conn->query("
        SELECT * FROM sections 
        WHERE CourseID=$courseID 
        AND YearLevelID=$yearID 
        AND SemesterID=$semID 
        AND SchoolYearID=$schoolYearID
        AND SectionName='" . $conn->real_escape_string($sectionName) . "'
    ");

    if ($check && $check->num_rows == 0) {
        $conn->query("
            INSERT INTO sections (SectionName, CourseID, YearLevelID, SemesterID, SchoolYearID)
            VALUES ('" . $conn->real_escape_string($sectionName) . "', $courseID, $yearID, $semID, $schoolYearID)
        ");

        // ===== LOG ADD SECTION =====
        logActivity($conn, "Added Section: $sectionName - Course: " . $course['CourseName']);
    }

    header("Location: Section.php?courseID=$courseID&schoolyear=$schoolYearID");
    exit;
}

// ============================
// DELETE SECTION
// ============================
if (isset($_GET['delete_id'])) {
    $deleteID = (int)$_GET['delete_id'];

    // Get section name before deletion for logging
    $sectionNameRow = $conn->query("SELECT SectionName FROM sections WHERE SectionID=$deleteID")->fetch_assoc();
    $sectionName = $sectionNameRow['SectionName'] ?? '';

    try {
        $stmt = $conn->prepare("DELETE FROM sections WHERE SectionID = ?");
        $stmt->bind_param("i", $deleteID);
        $stmt->execute();
        $stmt->close();

        // ===== LOG DELETE SECTION =====
        if ($sectionName) {
            logActivity($conn, "Deleted Section: $sectionName - Course: " . $course['CourseName']);
        }

        echo "<script>
            alert('Section deleted successfully.');
            window.location='Section.php?courseID=$courseID&schoolyear=$schoolYearID';
        </script>";
        exit;
    } catch (mysqli_sql_exception $e) {
        echo "<script>
            alert('Cannot delete: This section is still used in Class Schedules.');
            window.location='Section.php?courseID=$courseID&schoolyear=$schoolYearID';
        </script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sections - <?= htmlspecialchars($course['CourseName']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .content { margin: 0 60px; padding: 20px 0; }
        .add-btn { background-color: #04310a; color: white; }
        .add-btn:hover { background-color: #4f8f5f; }
    </style>
</head>
<body class="bg-white">
<?php include 'sidebar.php'; ?>
<div class="main-content">
    <?php include 'topbar.php'; ?>
    <div class="content mt-3">
       <div class="mb-3">
    <a href="ManageSchedule.php?schoolyear=<?= $schoolYearID ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>

    <h3 class="text-dark mb-0"><?= htmlspecialchars($course['CourseName']); ?> - Sections</h3>
</div>

        <!-- Year Tabs -->
        <ul class="nav nav-tabs" id="yearTabs">
            <?php $first = true; $years->data_seek(0); while ($year = $years->fetch_assoc()): ?>
                <li class="nav-item">
                    <button class="nav-link <?= $first ? 'active' : '' ?>" data-bs-toggle="tab"
                            data-bs-target="#year-<?= $year['YearLevelID'] ?>">
                        <?= htmlspecialchars($year['YearName']); ?>
                    </button>
                </li>
            <?php $first = false; endwhile; ?>
        </ul>

        <div class="tab-content mt-3">
            <?php $first = true; $years->data_seek(0); while ($year = $years->fetch_assoc()): ?>
            <div class="tab-pane fade <?= $first ? 'show active' : '' ?>" id="year-<?= $year['YearLevelID'] ?>">
                <div class="row">
                    <?php $semesters->data_seek(0); while ($sem = $semesters->fetch_assoc()): ?>
                    <div class="col-md-6">
                        <div class="semester-box p-3">
                            <h5 class="text-center text-secondary mb-3"><?= htmlspecialchars($sem['SemesterName']); ?></h5>

                            <?php
                            $sectionQuery = $conn->query("
                                SELECT * FROM sections
                                WHERE CourseID=$courseID 
                                AND YearLevelID=" . $year['YearLevelID'] . " 
                                AND SemesterID=" . $sem['SemesterID'] . "
                                AND SchoolYearID=$schoolYearID
                                ORDER BY SectionName
                            ");
                            ?>

                            <?php if ($sectionQuery->num_rows > 0): ?>
                                <?php while ($row = $sectionQuery->fetch_assoc()): ?>
                                    <div class="d-flex justify-content-between align-items-center border rounded p-2 mb-2">
                                        <span class="fw-semibold"><?= htmlspecialchars($row['SectionName']); ?></span>
                                        <div>
                                            <a href="Schedule.php?sectionID=<?= $row['SectionID']; ?>"
                                               class="btn btn-success btn-sm me-1">
                                                <i class="bi bi-gear"></i> Manage
                                            </a>
                                            <a href="?courseID=<?= $courseID; ?>&schoolyear=<?= $schoolYearID; ?>&delete_id=<?= $row['SectionID']; ?>"
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Delete this section?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <p class="text-muted text-center mb-2">No sections yet.</p>
                            <?php endif; ?>

                            <!-- Add Section -->
                            <form method="post">
                                <input type="hidden" name="YearLevelID" value="<?= $year['YearLevelID']; ?>">
                                <input type="hidden" name="SemesterID" value="<?= $sem['SemesterID']; ?>">
                                <button type="submit" name="addSection" class="btn w-100 add-btn">
                                    <i class="bi bi-plus-circle"></i> Add Section
                                </button>
                            </form>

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