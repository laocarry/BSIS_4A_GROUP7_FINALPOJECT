<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include 'db.php';

if (empty($_SESSION['user']) || strtolower($_SESSION['role']) !== 'student') {
    header("Location: login.php");
    exit();
}

$firstname = $lastname = $photo = '';
$hasProfileImage = false;
$notifications = [];
$unreadCount = 0;

$user = $_SESSION['user'];

$stmt = $conn->prepare("
SELECT StudentID, Firstname, Lastname, Photo
FROM student
WHERE maID = ?
");

$stmt->bind_param("s", $user);
$stmt->execute();

$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $studentID = $row['StudentID'];
    $firstname = $row['Firstname'];
    $lastname  = $row['Lastname'];
    $photo     = $row['Photo'];

  $photoPath = $photo;
$fullPath = __DIR__ . "/" . $photo;

$hasProfileImage = !empty($photo) && file_exists($fullPath);
}
$stmt->close();



/* Fetch notifications from student_notifications */
$notifStmt = $conn->prepare("
    SELECT NotificationID, Message, IsRead, CreatedAt
    FROM student_notifications
    WHERE StudentID = ?
    ORDER BY CreatedAt DESC
    LIMIT 5
");
$notifStmt->bind_param("i", $studentID);
$notifStmt->execute();
$notifResult = $notifStmt->get_result();

while ($n = $notifResult->fetch_assoc()) {
    $notifications[] = $n;
    if (!$n['IsRead']) {
        $unreadCount++;
    }
}
$notifStmt->close();

?>

<!-- ================= TOPBAR ================= -->
<nav class="topbar d-flex align-items-center justify-content-between px-4">
    <h5 class="fw-bold mb-0 text-primary"></h5>

    <div class="d-flex align-items-center gap-3">

        <!-- 🔔 Notifications -->
        <div class="dropdown">
           <a href="#" id="notifBell" class="position-relative text-decoration-none" data-bs-toggle="dropdown">
    <i class="bi bi-bell fs-4 text-white"></i>

    <?php if ($unreadCount > 0): ?>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger notif-badge">
            <?= $unreadCount ?>
        </span>
    <?php endif; ?>
</a>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" style="min-width:300px">
                <?php if (empty($notifications)): ?>
                    <li class="dropdown-item text-center text-muted">No notifications</li>
                <?php else: ?>
                    <?php foreach ($notifications as $n): ?>
<li>

<?php if (strpos($n['Message'], 'Make-up Class Proposal') !== false): ?>

<a href="#" class="dropdown-item notif-link <?= !$n['IsRead'] ? 'fw-bold bg-light border-start border-4 border-success' : '' ?>" data-id="<?= $n['NotificationID'] ?>">
    <span><?= htmlspecialchars($n['Message']) ?></span>
    <small class="text-muted d-block">
        <?= date('M d, Y h:i A', strtotime($n['CreatedAt'])) ?>
    </small>
</a>

<?php else: ?>

<span class="dropdown-item text-success" style="cursor:default;">
    <span><?= htmlspecialchars($n['Message']) ?></span>
    <small class="text-muted d-block">
        <?= date('M d, Y h:i A', strtotime($n['CreatedAt'])) ?>
    </small>
</span>

<?php endif; ?>

</li>
<?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </div>

        <!-- 👤 Profile -->
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                <span class="fw-semibold text-white me-2"><?= htmlspecialchars("$firstname $lastname") ?></span>
                <?php if ($hasProfileImage): ?>
                    <img src="<?= htmlspecialchars($photoPath) ?>" class="profile-photo rounded-circle">
                <?php else: ?>
                    <div class="profile-icon rounded-circle d-flex align-items-center justify-content-center">
                        <i class="bi bi-person-circle fs-3 text-secondary"></i>
                    </div>
                <?php endif; ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                <li><a class="dropdown-item" href="edit_profile.php"><i class="bi bi-person-lines-fill me-2 text-primary"></i>Edit Profile</a></li>
                <li><a class="dropdown-item" href="change_password.php"><i class="bi bi-lock-fill me-2 text-success"></i>Change Password</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
            </ul>
        </div>

    </div>
</nav>

<!-- ================= NOTIFICATION MODAL ================= -->
<div class="modal fade" id="notifModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Notification</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">Loading...</div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = new bootstrap.Modal(document.getElementById('notifModal'));
    const modalBody = document.querySelector('#notifModal .modal-body');

    // Open notification modal
    document.querySelectorAll('.notif-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const id = this.dataset.id;
            modalBody.innerHTML = 'Loading...';
            fetch('view_notification_student.php?id=' + id)
                .then(res => res.text())
                .then(html => {
                    modalBody.innerHTML = html;
                    modal.show();
                });
        });
    });

    // Event delegation for vote buttons
    modalBody.addEventListener('click', function(e) {
        if (e.target.classList.contains('vote-btn')) {
            const id = e.target.dataset.id;
            const action = e.target.dataset.action;

            // Disable buttons
            modalBody.querySelectorAll('.vote-btn').forEach(btn => btn.disabled = true);

            fetch('respond_makeup.php', {
                method: 'POST',
                headers: {'Content-Type':'application/x-www-form-urlencoded'},
                body: `id=${id}&action=${action}`
            })
            .then(res => res.text())
            .then(msg => {
                // Reload notification content to show poll and remove buttons
                fetch('view_notification_student.php?id=' + id)
                    .then(r => r.text())
                    .then(html => modalBody.innerHTML = html);
            })
            .catch(() => modalBody.innerHTML = '<span class="text-danger">Failed to respond.</span>');
        }
    });
});

// Mark notifications as read when bell is clicked
document.getElementById('notifBell').addEventListener('click', function () {
    fetch('mark_notifications_read_student.php')
        .then(() => {
            const badge = document.querySelector('.notif-badge');
            if (badge) badge.remove();
        });
});
</script>

<style>
/* Add your previous CSS here */
</style>



<style>
/* Notification badge */
.topbar .badge {
    font-size: 0.65rem;
}
.dropdown-menu li a {
    white-space: normal;
}

/* Sidebar */
.sidebar {
    width: 60px;
    height: 100vh;
    background-color: #04310a;
    padding-top: 30px;
    position: fixed;
    transition: width 0.3s ease;
    overflow-x: hidden;
}
.sidebar:hover { width: 220px; }

.sidebar h2 {
    text-align: center;
    color: rgb(255, 255, 255);
    margin-bottom: 30px;
    font-size: 18px;
    white-space: nowrap;
    opacity: 0;
    transition: opacity 0.3s ease;
}
.sidebar:hover h2 { opacity: 1; }

.sidebar a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 15px;
    color: #ffffff;
    text-decoration: none;
    transition: background-color 0.3s;
    font-weight: 500;
    white-space: nowrap;
}
.sidebar a:hover,
.sidebar a.active { background-color: #4f8f5f; color: white; }

.sidebar a i {
    font-size: 18px;
    min-width: 24px;
    text-align: center;
}

.sidebar .link-text {
    display: none;
    opacity: 0;
    transition: opacity 0.3s ease;
}
.sidebar:hover .link-text {
    display: inline;
    opacity: 1;
}

/* Main Content */
.main-content {
    margin-left: 60px;
    width: calc(100% - 60px);
    transition: margin-left 0.3s ease, width 0.3s ease;
}
.sidebar:hover ~ .main-content {
    margin-left: 220px;
    width: calc(100% - 220px);
}

/* topbar */
.topbar {
    top: 0;
    left: 80px;
    right: 0;
    height: 80px;
    background-color: #1e5514;
    padding-right: 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: left 0.3s ease;
}

/* Profile photo */
.profile-photo {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 50%;
    transition: all 0.3s ease;
}

.profile-icon {
    width: 40px;
    height: 40px;
    background: #f0f2f5;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.profile-photo:hover,
.profile-icon:hover {
    box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.2);
}

.dropdown-toggle::after {
    display: none !important;
}

.dropdown-menu {
    border-radius: 12px;
    overflow: hidden;
    min-width: 200px;
}

.dropdown-item {
    padding: 10px 15px;
    font-size: 14px;
}

.dropdown-item:hover {
    background-color: #ffffff;
}

/* userpanel and other panel */
.userpanel {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 15px;
    background-color: #fff;
    padding: 10px 0;
    border-bottom: 2px solid #f2f2f2;
    box-shadow: 0 1px 4px rgba(0,0,0,0.05);
    position: sticky;
    top: 0;
    z-index: 100;
}

.userpanel a {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    text-decoration: none;
    color: #444;
    font-weight: 500;
    font-size: 15px;
    padding: 10px 30px;
    width: 450px;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.userpanel a:hover {
    background-color: #9fc5a1;
    color: #000;
}

.userpanel a.active {
    background-color: #4f8f5f;
    color: #fff;
    font-weight: 600;
}

.userpanel i {
    font-size: 1rem;
}

.userpanel-container {
    max-width: 800px;
    margin: 0 auto;
}
</style>