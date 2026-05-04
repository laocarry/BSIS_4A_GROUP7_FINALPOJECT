<?php
include 'db.php';
include 'session_timeout.php';

// ================== Activity Log Function ==================
function logActivity($conn, $action) {
    session_start();
    $userEmail = $_SESSION['email'] ?? 'Unknown';
    $stmt = $conn->prepare("INSERT INTO activity_logs (user_email, action) VALUES (?, ?)");
    $stmt->bind_param("ss", $userEmail, $action);
    $stmt->execute();
    $stmt->close();
}

// Helper function to get ordinal suffix
function getOrdinal($n) {
    $suffix = 'th';
    if (!in_array(($n % 100), [11,12,13])) {
        switch ($n % 10) {
            case 1: $suffix = 'st'; break;
            case 2: $suffix = 'nd'; break;
            case 3: $suffix = 'rd'; break;
        }
    }
    return $suffix;
}

// ========== AUTO ADD YEAR ==========
if (isset($_POST['autoAddYear'])) {
    $lastYear = $conn->query("SELECT YearName FROM yearlevels ORDER BY YearLevelID DESC LIMIT 1")->fetch_assoc();
    $nextNumber = 1;

    if ($lastYear && preg_match('/\d+/', $lastYear['YearName'], $matches)) {
        $nextNumber = (int)$matches[0] + 1;
    }

    $yearName = $nextNumber . getOrdinal($nextNumber) . " Year";
    $stmt = $conn->prepare("INSERT INTO yearlevels (YearName) VALUES (?)");
    $stmt->bind_param("s", $yearName);
    $stmt->execute();
    $stmt->close();

    // Activity log
    logActivity($conn, "Added Year: $yearName");

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ========== AUTO ADD SEMESTER ==========
if (isset($_POST['autoAddSem'])) {
    $lastSem = $conn->query("SELECT SemesterName FROM semesters ORDER BY SemesterID DESC LIMIT 1")->fetch_assoc();
    $nextNumber = 1;

    if ($lastSem && preg_match('/\d+/', $lastSem['SemesterName'], $matches)) {
        $nextNumber = (int)$matches[0] + 1;
    }

    $semName = $nextNumber . getOrdinal($nextNumber) . " Semester";
    $stmt = $conn->prepare("INSERT INTO semesters (SemesterName) VALUES (?)");
    $stmt->bind_param("s", $semName);
    $stmt->execute();
    $stmt->close();

    // Activity log
    logActivity($conn, "Added Semester: $semName");

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ========== DELETE YEAR ==========
if (isset($_GET['deleteYear'])) {
    $yearID = (int)$_GET['deleteYear'];

    // Fetch year name BEFORE deletion
    $yearName = $conn->query("SELECT YearName FROM yearlevels WHERE YearLevelID=$yearID")->fetch_assoc()['YearName'];

    // Check if used by courses
    $stmt = $conn->prepare("SELECT 1 FROM courses WHERE NoOfYears=? LIMIT 1");
    $stmt->bind_param("i", $yearID);
    $stmt->execute();
    $stmt->store_result();
    $isUsed = $stmt->num_rows > 0;
    $stmt->close();

    if ($isUsed) {
        logActivity($conn, "Failed to delete Year: $yearName (still used by courses)");
        echo "<script>
            alert('Cannot delete this Year: it is still used by existing course(s).');
            window.location.href='yearsem.php';
        </script>";
        exit;
    }

    try {
        $stmt = $conn->prepare("DELETE FROM yearlevels WHERE YearLevelID=?");
        $stmt->bind_param("i", $yearID);
        $stmt->execute();
        $stmt->close();

        logActivity($conn, "Deleted Year: $yearName");

        echo "<script>
            alert('Year deleted successfully.');
            window.location.href='yearsem.php';
        </script>";
        exit;
    } catch (mysqli_sql_exception $e) {
        echo "<script>
            alert('Error deleting Year: " . addslashes($e->getMessage()) . "');
            window.location.href='yearsem.php';
        </script>";
        exit;
    }
}

// ========== DELETE SEMESTER ==========
if (isset($_GET['deleteSem'])) {
    $semID = (int)$_GET['deleteSem'];

    // Fetch semester name BEFORE deletion
    $semName = $conn->query("SELECT SemesterName FROM semesters WHERE SemesterID=$semID")->fetch_assoc()['SemesterName'];

    $check = $conn->prepare("SELECT COUNT(*) AS count FROM courses WHERE NoOfSemesters = ?");
    $check->bind_param("i", $semID);
    $check->execute();
    $result = $check->get_result()->fetch_assoc();
    $check->close();

    if ($result['count'] > 0) {
        logActivity($conn, "Failed to delete Semester: $semName (still used by courses)");
        echo "<script>
            alert('Cannot delete: This Semester is still used by existing courses.');
            window.location='" . $_SERVER['PHP_SELF'] . "';
        </script>";
        exit;
    }

    try {
        $stmt = $conn->prepare("DELETE FROM semesters WHERE SemesterID = ?");
        $stmt->bind_param("i", $semID);
        $stmt->execute();
        $stmt->close();

        logActivity($conn, "Deleted Semester: $semName");

        echo "<script>
            alert('Semester deleted successfully.');
            window.location='" . $_SERVER['PHP_SELF'] . "';
        </script>";
        exit;
    } catch (mysqli_sql_exception $e) {
        echo "<script>
            alert('Error deleting Semester: " . addslashes($e->getMessage()) . "');
            window.location='" . $_SERVER['PHP_SELF'] . "';
        </script>";
        exit;
    }
}


// ========== FETCH DATA ==========
$years = $conn->query("SELECT * FROM yearlevels ORDER BY YearLevelID");
$sems = $conn->query("SELECT * FROM semesters ORDER BY SemesterID");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Year & Semester CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="shortcut icon" href="images/bpclogo.png" type="image/x-icon">
</head>
<style>
  body { background-color: #fff6ea; }
  .content { margin: 0 60px; padding: 20px 0; box-sizing: border-box; }
  .table th, .table td { vertical-align: middle; }
</style>
<body>
<?php include 'sidebar.php'; ?>
<div class="main-content">
    <?php include 'topbar.php'; ?>
    <?php include 'Cpanel.php'; ?>

    <div class="content">
        <div class="row">

            <!-- YEAR LEVELS -->
            <div class="col-md-6">
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title">Year Levels</h4>
                        </div>
                        <form method="post" class="d-flex mb-3">
                            <button type="submit" name="autoAddYear" class="btn btn-success btn-sm" style="background-color: #04310a;">
                                <i class="bi bi-plus-circle"></i> Add 
                            </button>
                        </form>
                        <div class="table-responsive">
                            <table class="table align-middle text-center">
                                <thead class="table-white">
                                    <tr>
                                     
                                        <th>Year Name</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($y = $years->fetch_assoc()): ?>
                                    <tr>
                                        
                                        <td><?= htmlspecialchars($y['YearName']) ?></td>
                                        <td>
                                            <a href="?deleteYear=<?= $y['YearLevelID'] ?>" class="btn btn-white btn-sm" onclick="return confirm('Delete this year?')">
                                                <i class="bi bi-trash" style="color:red;" title="Delete"></i>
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

            <!-- SEMESTERS -->
            <div class="col-md-6">
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title">Semesters</h4>
                        </div>
                        <form method="post" class="d-flex mb-3">
                            <button type="submit" name="autoAddSem" class="btn btn-success btn-sm" style="background-color: #04310a;">
                                <i class="bi bi-plus-circle"></i> Add 
                            </button>
                        </form>
                        <div class="table-responsive">
                            <table class="table align-middle text-center">
                                <thead class="table-white">
                                    <tr>
                                       
                                        <th>Semester Name</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($s = $sems->fetch_assoc()): ?>
                                    <tr>
                                        
                                        <td><?= htmlspecialchars($s['SemesterName']) ?></td>
                                        <td>
                                            <a href="?deleteSem=<?= $s['SemesterID'] ?>" class="btn btn-white btn-sm" onclick="return confirm('Delete this semester?')">
                                                <i class="bi bi-trash" style="color:red;" title="Delete"></i>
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
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>