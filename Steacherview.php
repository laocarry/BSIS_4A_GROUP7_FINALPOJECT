<?php
if (session_status() === PHP_SESSION_NONE) {
    ob_start();
    session_start();
}

include 'db.php';

// Fetch all teachers
$teachers = $conn->query("SELECT * FROM instructor ORDER BY Lastname, Firstname");

// Fetch semesters (1st and 2nd)
$semesters = $conn->query("SELECT * FROM semesters WHERE SemesterID IN (1,2) ORDER BY SemesterID ASC");

// Get selected teacher (optional if needed)
$teacherMode = false;
$teacher = null;
if (isset($_GET['teacherID']) && is_numeric($_GET['teacherID'])) {
    $teacherID = (int) $_GET['teacherID'];
    $_SESSION['teacherID'] = $teacherID;

    $teacherQuery = $conn->query("SELECT * FROM instructor WHERE instructorID=$teacherID");
    if ($teacherQuery && $teacherQuery->num_rows > 0) {
        $teacherMode = true;
        $teacher = $teacherQuery->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Schedule</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="shortcut icon" href="images/bpclogo.png" type="image/x-icon">
    <style>
        .content { margin: 0 60px; padding: 20px 0; }
        .schedule-card { border: 1px solid #dee2e6; border-radius: 6px; padding: 10px 15px; background: #fdfdfd; margin-bottom: 10px; }
        .schedule-card:hover { background: #f8f9fa; }
    </style>
</head>
<body class="bg-light">



<div class="main-content">
    <div class="content">

<?php if (!$teacherMode): ?>
    <div class="table-controls mb-3">
        <input type="text" id="searchInput" class="form-control" placeholder="Search teacher...">
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-3">Teacher List</h5>
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center" id="teacherTable">
                    <thead class="table-dark">
                        <tr>
                            <th>Teacher Name</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $teachers->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['Lastname'] . ', ' . $row['Firstname']) ?></td>
                            <td>
                                <a href="Steachersched.php?teacherID=<?= $row['instructorID'] ?>" class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?php endif; ?>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById("searchInput")?.addEventListener("keyup", function() {
    var filter = this.value.toLowerCase();
    document.querySelectorAll("#teacherTable tbody tr").forEach(function(row) {
        row.style.display = row.textContent.toLowerCase().includes(filter) ? "" : "none";
    });
});
</script>

</body>
</html>
<?php ob_end_flush(); ?>
