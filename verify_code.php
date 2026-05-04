<?php
session_start();

if(!isset($_SESSION['reset_email']) || !isset($_SESSION['reset_code']) || !isset($_SESSION['reset_table'])){
    exit("Invalid session. Please start over.");
}

$error = "";
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $code = trim($_POST['code']);
    if($code == $_SESSION['reset_code']){
        $_SESSION['verified'] = true;
        header("Location: reset_password.php");
        exit();
    } else{
        $error = "Invalid verification code.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Verify Code</title>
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
    <h2>Verify Code</h2>
    <?php if($error): ?>
        <div class="message" style="color:red;"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="code" placeholder="Enter verification code" required>
        <button type="submit" style="margin-top:10px;">Verify</button>
    </form>

    <!-- Back Button -->
    <form action="forgot_password.php" method="get" style="margin-top:10px;">
        <button type="submit" style="width:100%; padding:10px; background:#4CAF50; color:#fff; border:none; border-radius:5px; cursor:pointer;">
            &larr; Back
        </button>
    </form>
</div>

</body>
</html>