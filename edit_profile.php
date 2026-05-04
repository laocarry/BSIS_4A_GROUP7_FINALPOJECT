<?php
session_start();
include 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['user']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

$userID = $_SESSION['user'];
$role = $_SESSION['role'];

// Determine table based on role
switch ($role) {
    case 'instructor':
        $table = 'instructor';
        break;
    case 'student':
        $table = 'student';
        break;
    default:
        $table = 'admin';
        break;
}

// Fetch user data
switch ($role) {
    case 'instructor':
        $stmt = $conn->prepare("SELECT Firstname, Lastname, Email, Photo FROM instructor WHERE insID=?");
        break;
    case 'student':
        $stmt = $conn->prepare("SELECT Firstname, Lastname, Email, Photo FROM student WHERE maID=?");
        break;
    default:
        $stmt = $conn->prepare("SELECT Firstname, Lastname, Email, Photo FROM admin WHERE admID=?");
        break;
}

$stmt->bind_param("s", $userID);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = $_POST['firstname'];
    $lname = $_POST['lastname'];
    $newEmail = $_POST['email'];
    $profileImagePath = $user['Photo'];

    // Handle new profile photo
    if (!empty($_FILES['profile_image']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $fileName = basename($_FILES["profile_image"]["name"]);
        $targetFile = $targetDir . uniqid() . "_" . $fileName;

        if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $targetFile)) {
            $profileImagePath = $targetFile;
        }
    }

    // Update query
switch ($role) {
    case 'instructor':
        $update = $conn->prepare("UPDATE instructor SET Firstname=?, Lastname=?, Email=?, Photo=? WHERE insID=?");
        break;
    case 'student':
        $update = $conn->prepare("UPDATE student SET Firstname=?, Lastname=?, Email=?, Photo=? WHERE maID=?");
        break;
    default:
        $update = $conn->prepare("UPDATE admin SET Firstname=?, Lastname=?, Email=?, Photo=? WHERE admID=?");
        break;
}

$update->bind_param("sssss", $fname, $lname, $newEmail, $profileImagePath, $userID);

    if ($update->execute()) {
        // Update session data
      
        $_SESSION['Firstname'] = $fname;
        $_SESSION['Lastname'] = $lname;
        $_SESSION['Photo'] = $profileImagePath;

        echo "<script>alert('Profile updated successfully!'); window.history.back();</script>";
    } else {
        echo "<script>alert('Failed to update profile.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile</title>
    <!-- Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card mx-auto shadow" style="max-width: 500px;">
        <div class="card-header bg-success text-white text-center fw-bold">Edit Profile</div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="text-center mb-3">
                    <?php if (!empty($user['Photo']) && file_exists($user['Photo'])): ?>
                        <img src="<?php echo $user['Photo']; ?>" class="rounded-circle" width="100" height="100">
                    <?php else: ?>
                        <i class="bi bi-person-circle text-secondary" style="font-size: 80px;"></i>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Profile Photo</label>
                    <input type="file" name="profile_image" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">First Name</label>
                    <input type="text" name="firstname" value="<?php echo htmlspecialchars($user['Firstname'] ?? ''); ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="lastname" value="<?php echo htmlspecialchars($user['Lastname'] ?? ''); ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($user['Email'] ?? ''); ?>" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success w-100 mb-2">Save Changes</button>

<a href="javascript:history.back()" class="btn btn-success w-100">
    <i class=""></i> Back
</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
