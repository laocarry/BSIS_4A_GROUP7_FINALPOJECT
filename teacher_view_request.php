<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include 'db.php';
include 'session_timeout.php';
if (empty($_SESSION['user']) || $_SESSION['role'] !== 'instructor') {
    header("Location: login.php");
    exit();
}

$instructorID = $_SESSION['user'];

// Fetch all requests by this instructor
$stmt = $conn->prepare("
    SELECT 
        mr.RequestID,
        mr.MakeupDate,
        mr.DayOfWeek,
        mr.StartTime,
        mr.EndTime,
        mr.ClassType,
        mr.IsOnline,
        mr.RoomID,
        mr.Status,
        mr.NotificationSent,
        r.RoomName
    FROM makeup_requests mr
    LEFT JOIN rooms r ON mr.RoomID = r.RoomID
    WHERE mr.RequestedBy = ?
    ORDER BY mr.MakeupDate DESC
");

$stmt->bind_param("i", $instructorID);
$stmt->execute();
$requests = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Makeup Requests</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="shortcut icon" href="images/bpclogo.png" type="image/x-icon">

    <style>
        .main-content {
            position: relative;
            z-index: 1;
        }
        .navbar, .dropdown-menu {
            z-index: 1050;
        }
    </style>
</head>
<body>

<?php include 'Tsidebar.php'; ?>
<div class="main-content">
<?php include 'STopbar.php'; ?>

<div class="content">
<div class="container mt-4">
    <h3>Your Make-up Class Requests</h3>

    <table class="table table-striped table-bordered mt-3">
        <thead class="table-dark text-white">
            <tr>
                <th>Date</th>
                <th>Day</th>
                <th>Start</th>
                <th>End</th>
                <th>Class Type</th>
                <th>Room</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>

        <?php while ($row = $requests->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['MakeupDate']) ?></td>
                <td><?= htmlspecialchars($row['DayOfWeek']) ?></td>
                <td><?= date("g:i A", strtotime($row['StartTime'])) ?></td>
                <td><?= date("g:i A", strtotime($row['EndTime'])) ?></td>
                <td><?= htmlspecialchars($row['ClassType']) ?></td>
                <td>
                    <?= $row['IsOnline'] 
                        ? '<span class="text-info">Online</span>' 
                        : htmlspecialchars($row['RoomName'] ?? '—') ?>
                </td>
                <td>
                    <?php
                        if ($row['Status'] === 'Approved') {
                            echo "<span class='badge bg-success'>Approved</span>";
                        } elseif ($row['Status'] === 'Rejected') {
                            echo "<span class='badge bg-danger'>Rejected</span>";
                        } else {
                            echo "<span class='badge bg-warning text-dark'>Pending</span>";
                        }
                    ?>
                </td>

                <td>

                    <?php if ($row['Status'] === 'Pending'): ?>

                        <span class="text-muted">Waiting Approval</span>

                    <?php elseif ($row['NotificationSent'] == 1): ?>

                        <span class="badge bg-secondary">Sent</span>

                    <?php else: ?>

                       <form method="POST" action="send_makeup_notification.php" onsubmit="return confirm('Are you sure you want to send this notification?');">
    <input type="hidden" name="requestID" value="<?= $row['RequestID'] ?>">
    <button type="submit" class="btn btn-primary btn-sm">
        <i class="bi bi-send"></i> Send
    </button>
</form>

                    <?php endif; ?>

                </td>

            </tr>
        <?php endwhile; ?>

        </tbody>
    </table>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>