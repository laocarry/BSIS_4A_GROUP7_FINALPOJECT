<?php
session_start();
include 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['user']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['user'];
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $current = $_POST['current_password'];
    $new     = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    // Fetch password
    $stmt = $conn->prepare("SELECT Password FROM $table WHERE Email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if (!$user) {
        echo "<script>alert('User not found.');</script>";
    } else {

        $dbPassword = $user['Password'];
        $isValid = false;

        // ✅ CASE 1: Already hashed
        if (password_verify($current, $dbPassword)) {
            $isValid = true;
        }

        // ✅ CASE 2: Old plain-text password (auto-upgrade)
        elseif ($current === $dbPassword) {
            $isValid = true;

            // convert to hash automatically
            $newHash = password_hash($current, PASSWORD_DEFAULT);
            $updateOld = $conn->prepare("UPDATE $table SET Password=? WHERE Email=?");
            $updateOld->bind_param("ss", $newHash, $email);
            $updateOld->execute();
            $updateOld->close();
        }

        if (!$isValid) {
            echo "<script>alert('Incorrect current password.');</script>";
        }
        elseif ($new !== $confirm) {
            echo "<script>alert('New passwords do not match.');</script>";
        }
        elseif (strlen($new) < 6) {
            echo "<script>alert('Password must be at least 6 characters.');</script>";
        }
        else {

            // ✅ Hash new password
            $hashedPassword = password_hash($new, PASSWORD_DEFAULT);

            $update = $conn->prepare("UPDATE $table SET Password=? WHERE Email=?");
            $update->bind_param("ss", $hashedPassword, $email);

            if ($update->execute()) {
                echo "<script>alert('Password updated successfully!'); window.location='change_password.php';</script>";
            } else {
                echo "<script>alert('Failed to update password.');</script>";
            }

            $update->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card mx-auto shadow" style="max-width: 500px;">
        <div class="card-header bg-success text-white text-center fw-bold">Change Password</div>
        <div class="card-body">
           <form method="POST" autocomplete="off">
    <div class="mb-3">
        <label class="form-label">Current Password</label>
        <input type="password" name="current_password" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">New Password</label>
        <input type="password" name="new_password" class="form-control" required minlength="6">
    </div>

    <div class="mb-3">
        <label class="form-label">Confirm New Password</label>
        <input type="password" name="confirm_password" class="form-control" required minlength="6">
    </div>

    <!-- Update Password Button -->
    <button type="submit" class="btn btn-success w-100 mb-2">Update Password</button>

    <!-- Back Button -->
    <a href="javascript:history.back()" class="btn btn-success w-100">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</form>
        </div>
    </div>
</div>
</body>
</html>
