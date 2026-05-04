<?php
date_default_timezone_set('Asia/Manila');

session_start();
include 'db.php';
include 'session_timeout.php';

// Check if logged in & admin
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$userEmail = $_SESSION['user'];

/* ================= ADMIN INFO ================= */
$stmt = $conn->prepare("SELECT Firstname, Lastname FROM admin WHERE Email=?");
$stmt->bind_param("s", $userEmail);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();
$stmt->close();

/* ================= COUNTS ================= */
$counts = [
    'admins' => 0,
    'instructors' => 0,
    'students' => 0,
    'makeup_requests' => 0
];

$tables = [
    'admins' => 'admin',
    'instructors' => 'instructor',
    'students' => 'student'
];

foreach ($tables as $key => $table) {
    $res = $conn->query("SELECT COUNT(*) total FROM $table");
    $counts[$key] = $res->fetch_assoc()['total'] ?? 0;
}

/* ================= MAKEUP REQUEST COUNT ================= */
$makeup = $conn->query("
    SELECT COUNT(*) total 
    FROM makeup_requests 
    WHERE Status='Pending'
");

if ($makeup) {
    $counts['makeup_requests'] = $makeup->fetch_assoc()['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root {
    --primary:#1f7a6b;
    --bg:#f4f6f9;
    --radius:14px;
}
body { background:var(--bg); }

.stat-grid {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
    gap:20px;
}
.stat-card {
    background:#fff;
    border-radius:var(--radius);
    padding:22px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    text-decoration:none;
    color:#333;
    box-shadow:0 4px 14px rgba(0,0,0,.06);
    transition:.25s;
}
.stat-card:hover {
    transform:translateY(-4px);
    box-shadow:0 12px 28px rgba(0,0,0,.1);
}
.stat-icon {
    width:48px;
    height:48px;
    border-radius:12px;
    background:#e8f4f2;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:24px;
    color:var(--primary);
}
.panel {
    background:#fff;
    border-radius:var(--radius);
    padding:22px;
    box-shadow:0 4px 14px rgba(0,0,0,.06);
}
.activity-item {
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:12px 0;
    border-bottom:1px solid #eee;
}
.activity-item:last-child { border-bottom:none; }

.highlight {
    border:2px solid #dc3545;
}
</style>
</head>

<body>

<?php include 'sidebar.php'; ?>
<div class="main-content">
<?php include 'topbar.php'; ?>

<div class="container-fluid mt-4">

<h4 class="mb-1">Dashboard</h4>
<p class="text-muted mb-4">

</p>

<!-- ================= STATS ================= -->
<div class="stat-grid mb-4">

<a href="Aadmin.php" class="stat-card">
    <div>
        <small>Total Admins</small>
        <h3><?= $counts['admins'] ?></h3>
    </div>
    <div class="stat-icon">
        <i class="bi bi-person-gear"></i>
    </div>
</a>

<a href="Ainstructor.php" class="stat-card">
    <div>
        <small>Instructors</small>
        <h3><?= $counts['instructors'] ?></h3>
    </div>
    <div class="stat-icon">
        <i class="bi bi-person-video3"></i>
    </div>
</a>

<a href="Astudents.php" class="stat-card">
    <div>
        <small>Students</small>
        <h3><?= $counts['students'] ?></h3>
    </div>
    <div class="stat-icon">
        <i class="bi bi-people"></i>
    </div>
</a>

<a href="admin_makeup_approval.php" 
   class="stat-card <?= $counts['makeup_requests'] > 0 ? 'highlight' : '' ?>">
    <div>
        <small>Pending Make-up Requests</small>
        <h3><?= $counts['makeup_requests'] ?></h3>
    </div>
    <div class="stat-icon">
        <i class="bi bi-calendar-check"></i>
    </div>
</a>

</div>

<!-- ================= REAL-TIME ACTIVITY LOGS ================= -->
<div class="row">
<div class="col-12">
<div class="panel">

<h5 class="mb-3">Recent Activity</h5>

<div id="activity-container">
    <p class="text-muted">Loading activity...</p>
</div>

</div>
</div>
</div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// =================== FORMAT TIME ===================
function formatTime(dateString) {
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('en-US', {
        timeZone: 'Asia/Manila', // force Manila
        month: 'short',
        day: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        hour12: true
    }).format(date);
}

// =================== LOAD ACTIVITY LOGS ===================
async function loadActivityLogs() {
    try {
        const cacheBuster = new Date().getTime(); // prevent caching
        const response = await fetch('fetch_activity_logs.php?_=' + cacheBuster);
        const data = await response.json();

        const container = document.getElementById('activity-container');
        container.innerHTML = '';

        if (!data || data.length === 0) {
            container.innerHTML = '<p class="text-muted mb-0">No activity recorded yet.</p>';
            return;
        }

        data.forEach(log => {
            const div = document.createElement('div');
            div.classList.add('activity-item');
            div.innerHTML = `
                <div>
                    <i class="bi bi-clock-history text-success me-2"></i>
                    ${log.action}
                </div>
                <small class="text-muted activity-time" data-time="${log.created_at}">
                    ${formatTime(log.created_at)}
                </small>
            `;
            container.appendChild(div);
        });
    } catch (err) {
        console.error('Error loading activity logs:', err);
    }
}

// =================== LIVE TIME UPDATE ===================
function updateLiveTimes() {
    document.querySelectorAll('.activity-time').forEach(el => {
        const rawTime = el.getAttribute('data-time');
        el.textContent = formatTime(rawTime);
    });
}

// =================== INITIAL LOAD ===================
loadActivityLogs();

// =================== REFRESH ===================
// Refresh logs every 5 seconds
setInterval(loadActivityLogs, 5000);
// Update displayed times every second
setInterval(updateLiveTimes, 1000);
</script>

</body>
</html>
