<?php
include 'db.php';
include 'session_timeout.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ========= ACTIVITY LOG FUNCTION ========= */
function logActivity($conn, $action) {
    $email = $_SESSION['email'] ?? 'system';
    $stmt = $conn->prepare(
        "INSERT INTO activity_logs (user_email, action) VALUES (?, ?)"
    );
    $stmt->bind_param("ss", $email, $action);
    $stmt->execute();
    $stmt->close();
}

/* ========= ACTIVATE SCHOOL YEAR ========= */
if (isset($_GET['activate'])) {
    $id = $_GET['activate'];

    // set all to inactive first
    $conn->query("UPDATE schoolyears SET IsActive = 0");

    // activate selected
    $stmt = $conn->prepare("UPDATE schoolyears SET IsActive = 1 WHERE SchoolYearID=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    logActivity($conn, "Activated school year ID: $id");

    header("Location: schoolyear.php");
    exit;
}

/* ========= DEACTIVATE SCHOOL YEAR ========= */
if (isset($_GET['deactivate'])) {
    $id = $_GET['deactivate'];

    $stmt = $conn->prepare("UPDATE schoolyears SET IsActive = 0 WHERE SchoolYearID=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    logActivity($conn, "Deactivated school year ID: $id");

    header("Location: schoolyear.php");
    exit;
}

// =============== ADD SCHOOL YEAR ===============
if (isset($_POST['addSchoolYear'])) {

    $newSY = $_POST['SchoolYearName'];

    // get latest school year
    $latest = $conn->query("SELECT SchoolYearName FROM schoolyears ORDER BY SchoolYearName DESC LIMIT 1");
    $latestRow = $latest->fetch_assoc();
    $latestSY = $latestRow['SchoolYearName'] ?? null;

    // compare
    if ($latestSY && $newSY <= $latestSY) {
        echo "<script>alert('Cannot add past or existing school year!'); window.location='schoolyear.php';</script>";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO schoolyears (SchoolYearName) VALUES (?)");
    $stmt->bind_param("s", $newSY);
    $stmt->execute();
    $stmt->close();

    logActivity($conn, "Added school year: " . $newSY);

    header("Location: schoolyear.php");
    exit;
}

// =============== UPDATE SCHOOL YEAR ===============
if (isset($_POST['updateSchoolYear'])) {

    $get = $conn->prepare("SELECT SchoolYearName FROM schoolyears WHERE SchoolYearID=?");
    $get->bind_param("i", $_POST['SchoolYearID']);
    $get->execute();
    $old = $get->get_result()->fetch_assoc();
    $get->close();

    $stmt = $conn->prepare("UPDATE schoolyears SET SchoolYearName=? WHERE SchoolYearID=?");
    $stmt->bind_param("si", $_POST['SchoolYearName'], $_POST['SchoolYearID']);
    $stmt->execute();
    $stmt->close();

    logActivity(
        $conn,
        "Updated school year: {$old['SchoolYearName']} → {$_POST['SchoolYearName']}"
    );

    header("Location: schoolyear.php");
    exit;
}

// =============== DELETE SCHOOL YEAR ===============
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $get = $conn->prepare("SELECT SchoolYearName FROM schoolyears WHERE SchoolYearID=?");
    $get->bind_param("i", $id);
    $get->execute();
    $sy = $get->get_result()->fetch_assoc();
    $get->close();

    try {
        $stmt = $conn->prepare("DELETE FROM schoolyears WHERE SchoolYearID=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        logActivity($conn, "Deleted school year: {$sy['SchoolYearName']}");

        echo "<script>alert('School Year deleted successfully.'); window.location='schoolyear.php';</script>";
        exit;
    } catch (mysqli_sql_exception $e) {

        logActivity(
            $conn,
            "Failed to delete school year (in use): {$sy['SchoolYearName']}"
        );

        echo "<script>alert('Cannot delete this School Year because it is used in Curriculum.'); window.location='schoolyear.php';</script>";
        exit;
    }
}

// =============== FETCH SCHOOL YEARS ===============
$schoolyears = $conn->query("SELECT * FROM schoolyears ORDER BY SchoolYearName DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage School Year</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link rel="shortcut icon" href="images/bpclogo.png" type="image/x-icon">

<style>
.content { margin: 0 60px; padding: 20px 0; }

.sy-card {
    border-radius: 12px;
    padding: 16px;
    background: #fff;
    border: 1px solid #eee;
    transition: all 0.2s ease;
    cursor: pointer;
    height: 100%;
}
.sy-card:hover {
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    transform: translateY(-2px);
}
.sy-badge {
    background: #e9f2ff;
    color: #0d6efd;
    font-size: 12px;
    padding: 4px 10px;
    border-radius: 20px;
}
.sy-actions i {
    font-size: 16px;
    cursor: pointer;
}
.sy-actions i:hover { opacity: .7; }
.sy-card.inactive {
    cursor: default;
}
</style>
</head>

<body class="bg-light">

<?php include 'sidebar.php'; ?>
<div class="main-content">
<?php include 'topbar.php'; ?>
<?php include 'Cpanel.php'; ?>

<div class="content">

<div class="d-flex justify-content-between mb-3">
    <input type="text" id="searchInput" class="form-control w-25" placeholder="Search school year...">
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bi bi-plus-circle"></i> Add
    </button>
</div>

<h5 class="mb-3">School Year List</h5>

<div class="row" id="syCards">

<?php while ($row = $schoolyears->fetch_assoc()): ?>
<div class="col-md-4 mb-3 sy-item">
    <div class="sy-card <?= !$row['IsActive'] ? 'inactive' : '' ?>"
     <?php if ($row['IsActive']): ?>
    onclick="window.location='course.php?schoolyear=<?= $row['SchoolYearID'] ?>'"
<?php else: ?>
    onclick=""
style="cursor: default;"
<?php endif; ?>>

        <div class="d-flex justify-content-between align-items-start">
            <span class="sy-badge">SY</span>

           <div class="dropdown sy-actions" onclick="event.stopPropagation();">
    <i class="bi bi-three-dots-vertical" data-bs-toggle="dropdown" style="cursor:pointer;"></i>

    <ul class="dropdown-menu dropdown-menu-end">
        
        <!-- ACTIVATE / DEACTIVATE -->
        <?php if (!$row['IsActive']): ?>
        <li>
            <a class="dropdown-item text-success"
               href="?activate=<?= $row['SchoolYearID'] ?>">
               Activate
            </a>
        </li>
        <?php else: ?>
        <li>
            <a class="dropdown-item text-warning"
               href="?deactivate=<?= $row['SchoolYearID'] ?>">
               Deactivate
            </a>
        </li>
        <?php endif; ?>

        <!-- EDIT -->
        <li>
            <a class="dropdown-item text-primary"
               data-bs-toggle="modal"
               data-bs-target="#edit<?= $row['SchoolYearID'] ?>">
               Edit
            </a>
        </li>

        <!-- DELETE -->
        <li>
            <a class="dropdown-item text-danger"
               onclick="if(confirm('Delete this school year?'))
               location.href='?delete=<?= $row['SchoolYearID'] ?>';">
               Delete
            </a>
        </li>

        <li><hr class="dropdown-divider"></li>

        <!-- COPY -->
        <li>
            <a class="dropdown-item text-info"
               data-bs-toggle="modal"
               data-bs-target="#copyModal<?= $row['SchoolYearID'] ?>">
               📋 Copy to another SY
            </a>
        </li>

    </ul>
</div>
        </div>

        <h5 class="mt-3 mb-1"> 
    <?= htmlspecialchars($row['SchoolYearName']) ?>

    <?php if ($row['IsActive']): ?>
        <span class="badge bg-success ms-2">Active</span>
    <?php else: ?>
        <span class="badge bg-secondary ms-2">Inactive</span>
    <?php endif; ?>
</h5>

        <p class="text-muted mb-0">Click to manage courses</p>
    </div>
</div>

<div class="modal fade" id="copyModal<?= $row['SchoolYearID'] ?>">
<div class="modal-dialog">
<div class="modal-content">

<form method="POST" action="copy_schoolyear.php">
    <input type="hidden" name="fromSY" value="<?= $row['SchoolYearID'] ?>">

<div class="modal-header bg-info text-white">
    <h5>Copy School Year</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

    <input type="hidden" name="fromSY" value="<?= $row['SchoolYearID'] ?>">

    <label class="form-label">Select Target School Year</label>
    <select name="toSY" class="form-select" required>
        <option value="">Select</option>

        <?php
        $syList = $conn->query("SELECT * FROM schoolyears WHERE SchoolYearID != {$row['SchoolYearID']}");
        while($sy = $syList->fetch_assoc()):
        ?>
        <option value="<?= $sy['SchoolYearID'] ?>">
            <?= htmlspecialchars($sy['SchoolYearName']) ?>
        </option>
        <?php endwhile; ?>

    </select>

</div>

<div class="modal-footer">
    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
    <button class="btn btn-info">Copy</button>
</div>

</form>

</div>
</div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="edit<?= $row['SchoolYearID'] ?>">
<div class="modal-dialog">
<div class="modal-content">
<form method="POST">
<div class="modal-header bg-primary text-white">
    <h5>Edit School Year</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
    <input type="hidden" name="SchoolYearID" value="<?= $row['SchoolYearID'] ?>">
    <label class="form-label">School Year</label>
    <input type="text" name="SchoolYearName" class="form-control"
           value="<?= htmlspecialchars($row['SchoolYearName']) ?>" required>
</div>
<div class="modal-footer">
    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
    <button class="btn btn-primary" name="updateSchoolYear">Save</button>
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
<div class="modal fade" id="addModal">
<div class="modal-dialog">
<div class="modal-content">
<form method="POST">
<div class="modal-header bg-success text-white">
    <h5>Add School Year</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
    <label class="form-label">School Year</label>
    <input type="text" name="SchoolYearName" class="form-control" placeholder="2024-2025" required>
</div>
<div class="modal-footer">
    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
    <button class="btn btn-success" name="addSchoolYear">Add</button>
</div>
</form>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.getElementById('searchInput').addEventListener('keyup', function () {
    let filter = this.value.toLowerCase();
    document.querySelectorAll('.sy-item').forEach(card => {
        card.style.display = card.textContent.toLowerCase().includes(filter) ? '' : 'none';
    });
});
</script>

</body>
</html>