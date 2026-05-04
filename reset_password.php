<?php
session_start();
include "db.php";

if(!isset($_SESSION['verified']) || !isset($_SESSION['reset_email']) || !isset($_SESSION['reset_table'])){
    header("Location: forgot_password.php");
    exit();
}

$email = $_SESSION['reset_email'];
$table = $_SESSION['reset_table'];
$message = "";

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if($password !== $confirm){
        $message = "Passwords do not match.";
    } else{
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE $table SET Password=? WHERE Email=?");
        $stmt->bind_param("ss",$hashed,$email);
        if($stmt->execute()){
            session_destroy();
            echo "<script>alert('Password reset successful');window.location='login.php';</script>";
            exit();
        } else{
            $message = "Failed to update password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Password</title>
<style>
body { font-family: Arial, sans-serif; background:#f5f5f5; display:flex; justify-content:center; align-items:center; height:100vh; }
.form-container { background:#fff; padding:30px; border-radius:8px; box-shadow:0 4px 10px rgba(0,0,0,0.1); width:320px; text-align:center; }
h2 { margin-bottom:20px; color:#333; }
input { width:100%; padding:10px; margin:8px 0; border:1px solid #ccc; border-radius:5px; }
button { width:100%; padding:10px; background:#4CAF50; color:#fff; border:none; border-radius:5px; cursor:pointer; }
button:hover { background:#45a049; }
.message { font-size:14px; margin:10px 0; }
a { color:#4CAF50; font-size:14px; text-decoration:none; }
</style>
</head>
<body>

<div class="form-container">
    <h2>Reset Password</h2>
    <?php if($message): ?><div class="message" style="color:red;"><?php echo htmlspecialchars($message); ?></div><?php endif; ?>

    <form method="POST">
        <input type="password" name="password" placeholder="Enter new password" required>
        <input type="password" name="confirm_password" placeholder="Confirm new password" required>
        <button type="submit">Reset Password</button>
    </form>

    <p><a href="login.php">Back to Login</a></p>
</div>

</body>
</html>