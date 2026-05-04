<?php
session_start();
include 'db.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$userEmail = $_SESSION['user'];

date_default_timezone_set('Asia/Manila');

function e($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// ================= FUNCTION: NOTIFY INSTRUCTOR =================
function notifyInstructor($conn, $instructorID, $message, $filePath = null) {
    $stmt = $conn->prepare("
        INSERT INTO notifications (InstructorID, Message, FilePath)
        VALUES (?, ?, ?)
    ");
    $stmt->bind_param("iss", $instructorID, $message, $filePath);
    $stmt->execute();
    $stmt->close();
}
// ================= FUNCTION: LOG ACTIVITY =================
function logActivity($conn, $adminEmail, $action) {
    $stmt = $conn->prepare("
        INSERT INTO activity_logs (user_email, action)
        VALUES (?, ?)
    ");
    $stmt->bind_param("ss", $adminEmail, $action);
    $stmt->execute();
    $stmt->close();
}

$message = '';
$message_type = '';

/* ================= APPROVE ================= */
if (isset($_GET['approve'])) {

    $id = intval($_GET['approve']);

    $stmt = $conn->prepare("SELECT * FROM makeup_requests WHERE RequestID=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $req = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($req) {

        $conf = $conn->prepare("
            SELECT COUNT(*) cnt FROM classschedules
            WHERE DayOfWeek=?
              AND (InstructorID=? OR SectionID=? OR (IsOnline=0 AND RoomID=?))
              AND (StartTime < ? AND EndTime > ?)
        ");
        $conf->bind_param("siiiss",
            $req['DayOfWeek'],
            $req['InstructorID'],
            $req['SectionID'],
            $req['RoomID'],
            $req['EndTime'],
            $req['StartTime']
        );
        $conf->execute();
        $cnt = $conf->get_result()->fetch_assoc()['cnt'];
        $conf->close();

        if ($cnt > 0) {
            $message = "Schedule conflict detected.";
            $message_type = "danger";
        } else {

            $expireAt = date(
                'Y-m-d H:i:s',
                strtotime($req['MakeupDate'].' '.$req['EndTime'])
            );

            $ins = $conn->prepare("
                INSERT INTO classschedules
                (SectionID, CurriculumID, ClassType, IsOnline,
                 InstructorID, RoomID, DayOfWeek,
                 StartTime, EndTime, IsMakeup, ExpireAt)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?)
            ");
            $ins->bind_param("iisiisssss",
                $req['SectionID'],
                $req['CurriculumID'],
                $req['ClassType'],
                $req['IsOnline'],
                $req['InstructorID'],
                $req['RoomID'],
                $req['DayOfWeek'],
                $req['StartTime'],
                $req['EndTime'],
                $expireAt
            );
            $ins->execute();
            $ins->close();

            $conn->query("
                UPDATE makeup_requests
                SET Status='Approved', ReviewedAt=NOW()
                WHERE RequestID=$id
            ");

            // 📄 CREATE APPROVAL FILE (WORD)
$dir = "uploads/approvals/";
if (!is_dir($dir)) mkdir($dir, 0777, true);

// TEMPLATE FILE
$template = $dir . "MAKE-UP-CLASS-FORM.docx";

if (!file_exists($template)) {
    die("Approval template not found.");
}

// FINAL FILE PER REQUEST
$filename = "Makeup_Approval_$id.docx";
$filepath = $dir . $filename;

// COPY TEMPLATE (WORD FILE)
copy($template, $filepath);


            // 🔔 notify instructor (APPROVED + FILE)
            notifyInstructor(
                $conn,
                $req['InstructorID'],
                "Your make-up class request has been APPROVED. Download the approval file.",
                $filepath
            );
            
            // ================= LOG ACTIVITY =================
$adminName = $_SESSION['user']; // email of logged-in admin
logActivity(
    $conn,
    $adminName,
    "Approved make-up request (RequestID: $id, Instructor: {$req['Firstname']} {$req['Lastname']}, Section: {$req['SectionID']})"
);

            $message = "Make-up request approved.";
            $message_type = "success";
        }
    }
}

/* ================= REJECT ================= */
if (isset($_GET['reject'])) {

    $id = intval($_GET['reject']);

    $get = $conn->prepare("SELECT InstructorID FROM makeup_requests WHERE RequestID=?");
    $get->bind_param("i", $id);
    $get->execute();
    $t = $get->get_result()->fetch_assoc();
    $get->close();

    $conn->query("
        UPDATE makeup_requests
        SET Status='Rejected', ReviewedAt=NOW()
        WHERE RequestID=$id
    ");

    notifyInstructor(
        $conn,
        $t['InstructorID'],
        "Your make-up class request has been REJECTED."
    );
    
    // ================= LOG ACTIVITY =================
$adminName = $_SESSION['user'];
logActivity(
    $conn,
    $adminName,
    "Rejected make-up request (RequestID: $id, InstructorID: {$t['InstructorID']})"
);

    $message = "Request rejected.";
    $message_type = "info";
}

/* ================= FETCH ================= */
$requests = $conn->query("
    SELECT mr.*, s.SectionName, i.Firstname, i.Lastname, r.RoomName
    FROM makeup_requests mr
    JOIN sections s ON mr.SectionID=s.SectionID
    JOIN instructor i ON mr.InstructorID=i.InstructorID
    LEFT JOIN rooms r ON mr.RoomID=r.RoomID
    WHERE mr.Status='Pending'
    ORDER BY mr.CreatedAt ASC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Make-up Requests</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="shortcut icon" href="images/bpclogo.png" type="image/x-icon">
    <link rel="stylesheet" href="style.css">
</head>

<body>
<?php include 'sidebar.php'; ?>
<div class="main-content">
<?php include 'topbar.php'; ?>

<div class="container mt-4">
<h4>Pending Make-up Requests</h4>

<?php if ($message): ?>
<div class="alert alert-<?= e($message_type) ?>"><?= e($message) ?></div>
<?php endif; ?>

<table class="table table-bordered table-striped align-middle">
<thead class="table-dark">
<tr>
<th>Teacher</th>
<th>Section</th>
<th>Class Type</th>
<th>Mode</th>
<th>Date</th>
<th>Time</th>
<th>Requested</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php while ($r = $requests->fetch_assoc()): ?>
<tr>
<td><?= e($r['Firstname'].' '.$r['Lastname']) ?></td>
<td><?= e($r['SectionName']) ?></td>
<td><?= e($r['ClassType']) ?></td>
<td><?= $r['IsOnline'] ? 'Online' : 'F2F ('.e($r['RoomName']).')' ?></td>
<td><?= e($r['MakeupDate']) ?></td>
<td><?= e($r['StartTime'].' - '.$r['EndTime']) ?></td>
<td><?= e(date('M d, Y h:i A', strtotime($r['CreatedAt']))) ?></td>
<td>
<a href="?approve=<?= $r['RequestID'] ?>" 
   class="btn btn-success btn-sm"
   onclick="return confirm('Are you sure you want to APPROVE this request?');">
   Approve
</a>

<a href="?reject=<?= $r['RequestID'] ?>" 
   class="btn btn-danger btn-sm"
   onclick="return confirm('Are you sure you want to REJECT this request?');">
   Reject
</a>
</td>
</tr>
<?php endwhile; ?>

</tbody>
</table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
