    <?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    include 'db.php';

    // Default values
    $firstname = '';
    $lastname = '';
    $photo = '';
    $hasProfileImage = false;

    // Check if someone is logged in
    if (!empty($_SESSION['user']) && !empty($_SESSION['role'])) {


    $userID = $_SESSION['user'];
    $role = strtolower($_SESSION['role']);

    $query = "";
    $idColumn = "";

    switch (strtolower($role)) {

        case 'instructor':
            $query = "SELECT Firstname, Lastname, Photo FROM instructor WHERE insID = ?";
            break;

        case 'student':
            $query = "SELECT Firstname, Lastname, Photo FROM student WHERE maID = ?";
            break;

        default:
            $query = "SELECT Firstname, Lastname, Photo FROM admin WHERE admID = ?";
            break;
    }

    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $userID);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $firstname = $row['Firstname'] ?? '';
        $lastname  = $row['Lastname'] ?? '';
        $photo     = $row['Photo'] ?? '';


    $photoPath = $photo;
    $fullPath  = __DIR__ . "/" . $photo;

    $hasProfileImage = !empty($photo) && file_exists($fullPath);
    }
    $stmt->close();      
    

        } else {
            error_log("SQL Prepare Failed in topbar.php: " . $conn->error);
        }

        // Fetch latest notifications if instructor
        $notifications = [];
        $unreadCount = 0;
    if ($role === 'instructor') {
        $instructorID = $userID;

        $notifStmt = $conn->prepare("
            SELECT * FROM notifications 
            WHERE InstructorID=? 
            ORDER BY CreatedAt DESC 
            LIMIT 5
        ");
        $notifStmt->bind_param("s", $instructorID);
        $notifStmt->execute();

        $notifResult = $notifStmt->get_result();
        while ($n = $notifResult->fetch_assoc()) {
            $notifications[] = $n;
            if (!$n['IsRead']) $unreadCount++;
        }

        $notifStmt->close();
    }
            $notifStmt = $conn->prepare("SELECT * FROM notifications WHERE InstructorID=? ORDER BY CreatedAt DESC LIMIT 5");
            $notifStmt->bind_param("i", $instructorID);
            $notifStmt->execute();
            $notifResult = $notifStmt->get_result();
            while ($n = $notifResult->fetch_assoc()) {
                $notifications[] = $n;
                if (!$n['IsRead']) $unreadCount++;
            }
            $notifStmt->close();
        

    ?>

    <!-- Topbar -->
    <nav class="topbar d-flex align-items-center justify-content-between px-4">
        <!-- Left: Page title -->
        <h5 class="fw-bold mb-0 text-primary"></h5>

        <!-- Right: Profile + Notifications -->
        <div class="d-flex align-items-center gap-3">

            <!-- Notification Dropdown -->
            <div class="dropdown">
                <a href="#" class="position-relative text-decoration-none" id="notifDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell fs-4 text-dark"></i>
                    <?php if ($unreadCount > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?= $unreadCount ?>
                            <span class="visually-hidden">unread notifications</span>
                        </span>
                    <?php endif; ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" aria-labelledby="notifDropdown" style="min-width: 300px;">
                    <?php if (empty($notifications)): ?>
                        <li class="dropdown-item text-center text-muted">No notifications</li>
                    <?php else: ?>
                        <?php foreach ($notifications as $n): ?>
                            <li>
                                <a href="#" class="dropdown-item d-flex flex-column notif-link" data-id="<?= $n['RequestID'] ?? $n['NotificationID'] ?>">
                                    <span class="<?= !$n['IsRead'] ? 'fw-bold' : '' ?>"><?= htmlspecialchars($n['Message']) ?></span>
                                    <small class="text-muted"><?= date('M d, Y h:i A', strtotime($n['CreatedAt'])) ?></small>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Profile Dropdown -->
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="fw-semibold text-dark me-2">
                        <?= htmlspecialchars($firstname . ' ' . $lastname) ?>
                    </span>

                    <?php if ($hasProfileImage): ?>
        <img src="<?= htmlspecialchars($photoPath) ?>" class="profile-photo rounded-circle">
    <?php else: ?>
                        <div class="profile-icon d-flex align-items-center justify-content-center rounded-circle">
                            <i class="bi bi-person-circle fs-3 text-secondary"></i>
                        </div>
                    <?php endif; ?>
                </a>

                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" aria-labelledby="profileDropdown">
                    <li><a class="dropdown-item" href="edit_profile.php"><i class="bi bi-person-lines-fill me-2 text-primary"></i>Edit Profile</a></li>
                    <li><a class="dropdown-item" href="change_password.php"><i class="bi bi-lock-fill me-2 text-success"></i>Change Password</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Notification Modal -->
    <div class="modal fade" id="notifModal" tabindex="-1" aria-labelledby="notifModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="notifModalLabel">Notification</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">Loading...</div>
        </div>
    </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const notifLinks = document.querySelectorAll('.notif-link');
        const modal = new bootstrap.Modal(document.getElementById('notifModal'));
        const modalBody = document.querySelector('#notifModal .modal-body');

        notifLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const notifID = this.dataset.id;

                modalBody.innerHTML = 'Loading...';

                fetch('view_notification.php?id=' + notifID)
                    .then(response => response.text())
                    .then(data => {
                        modalBody.innerHTML = data;
                        modal.show();
                    })
                    .catch(err => {
                        modalBody.innerHTML = 'Failed to load notification.';
                        console.error(err);
                    });
            });
        });
    });
    </script>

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
        background-color: #ffffff;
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
