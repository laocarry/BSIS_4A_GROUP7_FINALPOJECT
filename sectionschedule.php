<?php
session_start();
include 'db.php';
include 'session_timeout.php';

// ======================== CHECK LOGIN ==========================
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'instructor') {
    header("Location: login.php");
    exit();
}

// ============================
// GET SELECTED SCHOOL YEAR
// ============================
$schoolYearID = $_GET['schoolyear'] ?? null;

// ============================
// FETCH SCHOOL YEARS
// ============================
$schoolYears = $conn->query("
    SELECT SchoolYearID, SchoolYearName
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
</style>
</head>

<body class="bg-light">

<?php include 'Tsidebar.php'; ?>
<div class="main-content">
<?php include 'STopbar.php'; ?>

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
                    <?= ($schoolYearID == $sy['SchoolYearID']) ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($sy['SchoolYearName']); ?>
                </option>
            <?php endwhile; ?>
        </select>
    </form>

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
            WHERE c.SchoolYearID = ?
            ORDER BY c.CourseName
        ");
        $stmt->bind_param("i", $schoolYearID);
        $stmt->execute();
        $courses = $stmt->get_result();
        ?>

        <?php if ($courses->num_rows > 0): ?>
        <div class="card shadow-sm">
            <div class="card-body p-0">

                <table class="table table-bordered table-hover align-middle mb-0 text-center">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th>No. of Years</th>
                            <th>No. of Semesters</th>
                            <th width="140">Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                    <?php while ($row = $courses->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['CourseCode']); ?></td>
                            <td><?= htmlspecialchars($row['CourseName']); ?></td>
                            <td><?= htmlspecialchars($row['YearName']); ?></td>
                            <td><?= htmlspecialchars($row['SemesterName']); ?></td>
                            <td>
                                <!-- ✅ FIX IS HERE -->
                                <a href="Sectionview.php?courseID=<?= $row['CourseID']; ?>&schoolyear=<?= $schoolYearID; ?>"

                                   class="btn btn-success btn-sm">
                                   <i class="bi bi-gear"></i> Manage
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                    </tbody>
                </table>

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
