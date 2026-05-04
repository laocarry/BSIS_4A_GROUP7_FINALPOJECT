<?php
session_start();
include 'db.php'; // connect first

// ✅ Store selected CourseID
if (isset($_GET['courseID'])) {
    $_SESSION['courseID'] = (int) $_GET['courseID'];
}
$courseID = $_SESSION['courseID'] ?? ($_GET['course_id'] ?? null);

if (!$courseID || !is_numeric($courseID)) {
    die("<div class='alert alert-warning text-center mt-4'>No course selected.</div>");
}

if (!$conn) {
    die("<div class='alert alert-danger text-center mt-4'>Database connection failed.</div>");
}

// ✅ Fetch course info
$courseQuery = $conn->query("SELECT * FROM courses WHERE CourseID = $courseID");
if (!$courseQuery || $courseQuery->num_rows === 0) {
    die("<div class='alert alert-danger text-center mt-4'>Invalid course selected.</div>");
}
$course = $courseQuery->fetch_assoc();

$duration = !empty($course['NoOfYears']) ? (int) filter_var($course['NoOfYears'], FILTER_SANITIZE_NUMBER_INT) : 4;
$semCount = !empty($course['NoOfSemesters']) ? (int) filter_var($course['NoOfSemesters'], FILTER_SANITIZE_NUMBER_INT) : 2;

// ✅ Fetch year levels
$years = $conn->query("
    SELECT * FROM yearlevels 
    WHERE YearLevelID <= $duration 
    ORDER BY YearLevelID ASC
");

// ✅ Fetch semesters
$semesters = $conn->query("
    SELECT * FROM semesters 
    WHERE SemesterID <= $semCount 
    ORDER BY SemesterID ASC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sections - <?= htmlspecialchars($course['CourseName']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="images/bpclogo.png" type="image/x-icon">
    <style>
        .semester-box { 
            background-color: #fff; 
            border-radius: 10px; 
            padding: 20px; 
            box-shadow: 0 0 6px rgba(0,0,0,0.1); 
            margin-bottom: 20px; 
        }
    </style>
</head>
<body class="bg-light">
    <?php include 'STopbar.php'; ?>


<div class="main-content p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-primary mb-0">
            <i class="bi bi-collection"></i> <?= htmlspecialchars($course['CourseName']); ?> - Sections
        </h3>
        <a href="Ssectionschedule.php" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <!-- Year Tabs -->
    <ul class="nav nav-tabs" id="yearTabs" role="tablist">
        <?php $first = true; foreach ($years as $year): ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link <?= $first ? 'active' : ''; ?>" 
                        id="year-<?= $year['YearLevelID']; ?>-tab" 
                        data-bs-toggle="tab" 
                        data-bs-target="#year-<?= $year['YearLevelID']; ?>" 
                        type="button" role="tab">
                    <?= htmlspecialchars($year['YearName']); ?>
                </button>
            </li>
        <?php $first = false; endforeach; ?>
    </ul>

    <div class="tab-content mt-3">
        <?php $first = true; $years->data_seek(0); foreach ($years as $year): ?>
        <div class="tab-pane fade <?= $first ? 'show active' : ''; ?>" 
             id="year-<?= $year['YearLevelID']; ?>" role="tabpanel">
            <div class="row">
                <?php $semesters->data_seek(0); foreach ($semesters as $sem): ?>
                <div class="col-md-6">
                    <div class="semester-box">
                        <h5 class="text-center text-secondary mb-3">
                            <?= htmlspecialchars($sem['SemesterName']); ?>
                        </h5>

                        <?php
                        $sectionQuery = $conn->query("
                            SELECT * FROM sections
                            WHERE CourseID=$courseID 
                            AND YearLevelID=" . $year['YearLevelID'] . " 
                            AND SemesterID=" . $sem['SemesterID'] . "
                            ORDER BY SectionName
                        ");
                        if ($sectionQuery->num_rows > 0):
                            while ($row = $sectionQuery->fetch_assoc()): ?>
                                <div class="d-flex justify-content-between align-items-center border rounded p-2 mb-2 bg-white">
                                    <span class="fw-semibold"><?= htmlspecialchars($row['SectionName']); ?></span>
                                    <a href="Sschedview.php?sectionID=<?= $row['SectionID']; ?>" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </div>
                            <?php endwhile;
                        else: ?>
                            <p class="text-muted text-center mb-2">No sections yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php $first = false; endforeach; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- ✅ Keep same Year + Semester tab after refresh -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const activeTab = localStorage.getItem("activeTab");
    if (activeTab) {
        const tab = document.querySelector(`button[data-bs-target="${activeTab}"]`);
        if (tab) new bootstrap.Tab(tab).show();
    }

    const tabButtons = document.querySelectorAll('button[data-bs-toggle="tab"]');
    tabButtons.forEach(btn => {
        btn.addEventListener('shown.bs.tab', e => {
            localStorage.setItem("activeTab", e.target.getAttribute("data-bs-target"));
        });
    });
});
</script>

</body>
</html>
