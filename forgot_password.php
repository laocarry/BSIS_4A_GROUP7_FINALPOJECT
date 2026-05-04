<?php
session_start();
include "db.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require "vendor/autoload.php";

// Initialize variables
$error = "";
$success = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $email = strtolower(trim($_POST['email']));

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Enter a valid email address.";
    } else {

        $tables = ['admin','instructor','student'];
        $found = false;

        foreach($tables as $table){
            $stmt = $conn->prepare("SELECT Email FROM $table WHERE LOWER(Email)=?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if($result->num_rows > 0){
                $found = true;

                // Store session values
                $_SESSION['reset_email'] = $email;
                $_SESSION['reset_table'] = $table;

                // Generate secure code
                $code = random_int(100000, 999999);
                $_SESSION['reset_code'] = $code;
                break;
            }
        }

        if($found){
            // Send email
            $mail = new PHPMailer(true);
            try{
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'joseph.lao@bpc.edu.ph';      // your Gmail
                $mail->Password = 'osgr vsvd yfnr tuup';        // 16-char App Password
                $mail->SMTPSecure = 'ssl';
                $mail->Port = 465;

                $mail->setFrom('joseph.lao@bpc.edu.ph');
                $mail->addAddress($email);

                $mail->isHTML(true);
                $mail->Subject = 'Password Reset Code';
                $mail->Body = "
                    <h3>Password Reset Request</h3>
                    <p>Your verification code is:</p>
                    <h2>$code</h2>
                    <p>This code will expire after use.</p>
                ";

                $mail->send();

                // Success message (optional, but we're redirecting anyway)
                $success = "Verification code sent to your email.";
                header("Location: verify_code.php");
                exit();

            } catch(Exception $e){
                $error = "Failed to send email: ".$mail->ErrorInfo;
            }

        } else {
            $error = "Email not found in any account.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password</title>
<style>
body { font-family: Arial, sans-serif; background: #f5f5f5; display: flex; justify-content: center; align-items: center; height: 100vh; }
.form-container { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 320px; text-align: center; }
h2 { color: #333; margin-bottom: 20px; }
input { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 5px; }
button { width: 100%; padding: 10px; background: #4CAF50; color: #fff; border: none; border-radius: 5px; cursor: pointer; }
button:hover { background: #45a049; }
.message { font-size: 14px; margin: 10px 0; }
</style>
</head>
<body>

<div class="form-container">
    <h2>Forgot Password</h2>

    <?php if($error): ?>
        <div class="message" style="color:red;"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if($success): ?>
        <div class="message" style="color:green;"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <?php if(!$success): ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Enter your email" required>
            <button type="submit" style="margin-top:10px;">Send Code</button>
        </form>

        <!-- Back Button -->
        <form action="login.php" method="get" style="margin-top:10px;">
            <button type="submit" style="width:100%; padding:10px; background:#4CAF50; color:#fff; border:none; border-radius:5px; cursor:pointer;">
                &larr; Back
            </button>
        </form>

    <?php else: ?>
        <form method="POST" action="verify_code.php">
            <input type="text" name="code" placeholder="Enter verification code" required>
            <button type="submit" style="margin-top:10px;">Verify Code</button>
        </form>

        <!-- Back Button -->
        <form action="login.php" method="get" style="margin-top:10px;">
            <button type="submit" style="width:100%; padding:10px; background:#4CAF50; color:#fff; border:none; border-radius:5px; cursor:pointer;">
                &larr; Back
            </button>
        </form>
    <?php endif; ?>
</div>

</body>
</html>