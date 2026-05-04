<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php'; // ensure $conn is defined

// Default values
$firstname = '';
$lastname = '';
$photo = '';
$hasProfileImage = false;

// Check if someone is logged in
if (!empty($_SESSION['user']) && !empty($_SESSION['role'])) {
    $userID = $_SESSION['user'];
    $role = $_SESSION['role'];

    // Choose the correct query based on the role
    switch ($role) {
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

    // Prepare & execute safely
    $stmt = $conn->prepare($query);
    if ($stmt) {
        $stmt->bind_param("s", $userID);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $row = $result->fetch_assoc()) {
            $firstname = $row['Firstname'] ?? 'User';
            $lastname = $row['Lastname'] ?? '';
            $photo = $row['Photo'] ?? '';
            $hasProfileImage = !empty($photo) && file_exists($photo);
        }

        $stmt->close();
    } else {
        error_log("SQL Prepare Failed in topbar.php: " . $conn->error);
    }
}
?>

<!-- Topbar -->
<nav class="topbar d-flex align-items-center justify-content-between px-4 ">
    <!-- Left: Page title -->
    <h5 class="fw-bold mb-0 text-primary"></h5>

    <!-- Right: Profile Dropdown -->
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="fw-semibold text-dark me-3">
                <?php echo htmlspecialchars($firstname . ' ' . $lastname); ?>
            </span>

            <?php if ($hasProfileImage): ?>
                <img src="<?php echo htmlspecialchars($photo); ?>" alt="Profile" class="profile-photo rounded-circle me-2">
            <?php else: ?>
                <div class="profile-icon d-flex align-items-center justify-content-center rounded-circle me-2">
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
</nav>
<style>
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
    position: flex;
    top: 0;
    left: 80px;
    right: 0;
    height: 80px;
    background-color: #ffffff;
    padding-right: 20px;
    transition: left 0.3s ease; /* smooth animation */
   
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

/* userpanel and other panel*/
.userpanel {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 15px; /* smaller gap for tighter layout */
    background-color: #fff;
    padding: 10px 0;
    border-bottom: 2px solid #f2f2f2;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
    position: sticky;
    top: 0;
    z-index: 100;
}

/* Links */
.userpanel a {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    text-decoration: none;
    color: #444;
    font-weight: 500;
    font-size: 15px;
    padding: 10px 30px; /* adjust this for longer buttons */
    width: 450px;       /* all buttons same width */
    border-radius: 8px;
    transition: all 0.3s ease;
}

/* Hover effect */
.userpanel a:hover {
    background-color: #9fc5a1;
    color: #000;
}

/* Active (current page) */
.userpanel a.active {
    background-color: #4f8f5f;
    color: #fff;
    font-weight: 600;
}

/* Icon size */
.userpanel i {
    font-size: 1rem;
}

/* Optional: make the bar slightly narrower if it’s inside a page container */
.userpanel-container {
    max-width: 800px;
    margin: 0 auto;
}</style>


