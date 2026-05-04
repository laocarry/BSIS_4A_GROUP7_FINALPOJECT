<?php
if (session_status() === PHP_SESSION_NONE) {
    ob_start();
    session_start();
}

include 'db.php';

// Fetch all rooms
$rooms = $conn->query("SELECT * FROM rooms ORDER BY RoomName");

// Fetch semesters (1st and 2nd)
$semesters = $conn->query("SELECT * FROM semesters WHERE SemesterID IN (1,2) ORDER BY SemesterID ASC");

// Get selected room
$roomMode = false;
$room = null;
if (isset($_GET['roomID']) && is_numeric($_GET['roomID'])) {
    $roomID = (int) $_GET['roomID'];
    $_SESSION['roomID'] = $roomID;

    $roomQuery = $conn->query("SELECT * FROM rooms WHERE RoomID=$roomID");
    if ($roomQuery && $roomQuery->num_rows > 0) {
        $roomMode = true;
        $room = $roomQuery->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Room Schedule</title>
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
    <?php include 'Tsidebar.php'; ?>



<div class="main-content">
    <?php include 'topbar.php'; ?>
    <div class="content mt-3">

    
<?php if (!$roomMode): ?>
    <div class="table-controls mb-3">
        <input type="text" id="searchInput" class="form-control" placeholder="Search room...">
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-3">Room List</h5>
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center" id="roomTable">
                    <thead class="table-dark">
                        <tr>
                            <th>Room Name</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $rooms->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['RoomName']) ?></td>
                            <td>
                                <a href="roomsched.php?roomID=<?= $row['RoomID'] ?>" class="btn btn-sm btn-primary">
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

<?php else: ?>
    <!-- If you want, you can keep this section, but since "View" now goes to roomsched.php, 
         this block is optional. -->
<?php endif; ?>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById("searchInput")?.addEventListener("keyup", function() {
    var filter = this.value.toLowerCase();
    document.querySelectorAll("#roomTable tbody tr").forEach(function(row) {
        row.style.display = row.textContent.toLowerCase().includes(filter) ? "" : "none";
    });
});
</script>

</body>
</html>
<?php ob_end_flush(); ?>
