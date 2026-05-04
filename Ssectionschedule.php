<?php
include 'db.php';

// =============== FETCH COURSES ===============
$courses = $conn->query("SELECT * FROM Courses ORDER BY CourseID");

// =============== DROPDOWN SOURCES ===============
$yearOptions = [];
$result = $conn->query("SELECT YearLevelID, YearName FROM YearLevels ORDER BY YearLevelID");
while ($row = $result->fetch_assoc()) {
    $yearOptions[$row['YearLevelID']] = $row['YearName'];
}
$result->free();

$semOptions = [];
$result = $conn->query("SELECT SemesterID, SemesterName FROM Semesters ORDER BY SemesterID");
while ($row = $result->fetch_assoc()) {
    $semOptions[$row['SemesterID']] = $row['SemesterName'];
}
$result->free();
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
        .content {
            margin: 0 60px;
            padding: 20px 0;
            box-sizing: border-box;
        }
        .table-controls {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 15px;
        }
        .table-controls .form-control {
            max-width: 300px;
        }
    </style>
</head>
<body class="bg-light">

<?php include 'STopbar.php'; ?>
<div class="main-content">
    
    


    <div class="content">

        <!-- Search Bar -->
        <div class="table-controls">
            <input type="text" id="searchInput" class="form-control" placeholder="Search course...">
        </div>

        <!-- COURSE TABLE -->
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-3">Course List</h5>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center" id="courseTable">
                        <thead class="table-dark">
                            <tr>
                                
                                <th>Code</th>
                                <th>Name</th>
                                <th>No. of Years</th>
                                <th>No. of Semesters</th>
                                <th width="150">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $courses->fetch_assoc()): ?>
                            <tr>
                                
                                <td><?= htmlspecialchars($row['CourseCode']) ?></td>
                                <td><?= htmlspecialchars($row['CourseName']) ?></td>
                                <td><?= $yearOptions[$row['NoOfYears']] ?? $row['NoOfYears'] ?></td>
                                <td><?= $semOptions[$row['NoOfSemesters']] ?? $row['NoOfSemesters'] ?></td>
                                <td>
                                    <!-- Only Manage Button -->
                                    
                                    <a href="Ssectionview.php?courseID=<?= $row['CourseID'] ?>" class="btn btn-sm btn-primary">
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

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- SEARCH FUNCTION -->
<script>
document.getElementById("searchInput").addEventListener("keyup", function() {
    var filter = this.value.toLowerCase();
    var rows = document.querySelectorAll("#courseTable tbody tr");
    rows.forEach(function(row) {
        var text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});
</script>

</body>
</html>
