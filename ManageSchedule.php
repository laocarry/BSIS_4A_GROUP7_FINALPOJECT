<?php
session_start();
include 'db.php';
include 'session_timeout.php';

// ============================
// GET SELECTED SCHOOL YEAR
// ============================
$schoolYearID = $_GET['schoolyear'] ?? null;

// ============================
// FETCH SCHOOL YEARS
// ============================
$schoolYears = $conn->query("
    SELECT SchoolYearID, SchoolYearName, IsActive
    FROM schoolyears
    ORDER BY SchoolYearName DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Schedule</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link rel="shortcut icon" href="images/bpclogo.png" type="image/x-icon">

<style>
.table thead th {
    background-color: #04310a;
    color: #fff;
}
.btn-success {
    background-color: #04310a;
    border-color: #04310a;
}
.btn-success:hover {
    background-color: #0e501c;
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

.course-title {
    font-weight: 600;
    font-size: 1rem;
}

.course-meta {
    font-size: 0.9rem;
    color: #666;
}

.sy-card {
    text-decoration: none;
}

.sy-card:hover {
    box-shadow: 0 8px 22px rgba(0,0,0,0.08);
    transform: translateY(-3px);
}
</style>
</head>

<body class="bg-light">

<?php include 'sidebar.php'; ?>
<div class="main-content">
<?php include 'topbar.php'; ?>

<div class="container-fluid mt-4">

    <!-- PAGE TITLE -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">
            <i class="bi bi-calendar3"></i> Manage Schedule
        </h4>
    </div>

    <!-- SCHOOL YEAR SELECT -->
    <form method="GET" class="mb-4 d-flex align-items-center gap-3">
        <label class="fw-bold">School Year:</label>

        <select name="schoolyear"
                class="form-select w-auto"
                onchange="this.form.submit()">
            <option value="">-- Select School Year --</option>

            <?php while ($sy = $schoolYears->fetch_assoc()): ?>
                <option value="<?= $sy['SchoolYearID']; ?>"
                    <?= ($schoolYearID == $sy['SchoolYearID']) ? 'selected' : ''; ?>
                    <?= ($sy['IsActive'] == 0) ? 'disabled' : ''; ?>>
                    <?= htmlspecialchars($sy['SchoolYearName']); ?>
                    <?= ($sy['IsActive'] == 0) ? ' (Inactive)' : ''; ?>
                </option>
            <?php endwhile; ?>
        </select>
    </form>

    <!-- COURSE LIST -->
<!-- COURSE LIST -->
<?php if ($schoolYearID): ?>

    <?php
    $stmt = $conn->prepare("
        SELECT 
            c.CourseID,
            c.CourseCode,
            c.CourseName,
            yl.YearName,
            s.SemesterName
        FROM courses c
        LEFT JOIN yearlevels yl ON c.NoOfYears = yl.YearLevelID
        LEFT JOIN semesters s ON c.NoOfSemesters = s.SemesterID
        ORDER BY c.CourseName
    ");
    $stmt->execute();
    $courses = $stmt->get_result();
    ?>

    <?php if ($courses->num_rows > 0): ?>

    <div class="row g-3">

<?php while ($row = $courses->fetch_assoc()): ?>

<div class="col-md-4 col-sm-6">

    <a href="Section.php?courseID=<?= $row['CourseID']; ?>&schoolyear=<?= $schoolYearID; ?>"
       class="text-decoration-none text-dark">

        <div class="sy-card h-100">

            <div>
                <div class="course-title">
                    <?= htmlspecialchars($row['CourseCode']); ?> - 
                    <?= htmlspecialchars($row['CourseName']); ?>
                </div>

                <div class="course-meta mt-2">
                    <div><strong>Years:</strong> <?= htmlspecialchars($row['YearName']); ?></div>
                    <div><strong>Semesters:</strong> <?= htmlspecialchars($row['SemesterName']); ?></div>
                </div>
            </div>

        </div>

    </a>

</div>

<?php endwhile; ?>

</div>

    </div>

    <?php else: ?>
        <div class="alert alert-warning text-center">
            No courses found for this School Year.
        </div>
    <?php endif; ?>

<?php else: ?>
    <div class="alert alert-info text-center">
        Please select a School Year to view courses.
    </div>
<?php endif; ?>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>