<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // Validate Gmail
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Please enter a valid email address.";
} else {

        // Get user by email only
        $sql = "SELECT Email, Password, Role FROM UserLoginView WHERE Email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $row = $result->fetch_assoc()) {

            // Verify hashed password
            if (password_verify($password, $row['Password'])) {

                $_SESSION['user'] = $email;
                $_SESSION['role'] = strtolower($row['Role']);

                if ($row['Role'] === 'Admin') {
                    header("Location: admin.php");
                } elseif ($row['Role'] === 'Student') {
                    header("Location: students.php");
                } elseif ($row['Role'] === 'Instructor') {
                    header("Location: instructors.php");
                } else {
                    $error = "Unknown user role.";
                }

                exit();

            } else {
                $error = "Invalid credentials. Please try again.";
            }

        } else {
            $error = "Invalid credentials. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<link rel="shortcut icon" href="images/bpclogo.png" type="image/x-icon">

<style>

*{
box-sizing:border-box;
font-family:"Segoe UI",Tahoma,Geneva,Verdana,sans-serif;
}

html,body{
height:100%;
width:100%;
margin:0;
padding:0;
}

body{
background:url('images/bpcbg.jpg') no-repeat center center fixed;
background-size:cover;
display:flex;
justify-content:center;
align-items:center;
}

.login-box{
width:360px;
padding:40px;
border-radius:15px;
background:rgba(255,255,255,0.15);
box-shadow:0 8px 25px rgba(0,0,0,0.3);
backdrop-filter:blur(10px);
color:#fff;
text-align:center;
}

.login-box h2{
margin-bottom:25px;
color:#fff;
}

.login-box input{
width:100%;
padding:12px 15px;
border:none;
border-radius:8px;
background:rgba(255,255,255,0.2);
color:#fff;
margin-bottom:15px;
height:45px;
}

.login-box input::placeholder{
color:#ddd;
}

.password-container{
position:relative;
}

.password-container input{
padding-right:40px;
height:45px;
}

.password-toggle{
position:absolute;
right:12px;
top:20%;
cursor:pointer;
color:#ddd;
font-size:18px;
}

.login-box button{
width:100%;
padding:12px;
background-color:#2e8b57;
color:white;
border:none;
border-radius:8px;
font-size:16px;
margin-top:5px;
}

.login-box button:hover{
background-color:#1e5f3d;
}

.forgot-link{
display:block;
text-align:center;
margin-top:12px;
color:#ffcc70;
text-decoration:none;
font-size:14px;
}

.forgot-link:hover{
text-decoration:underline;
}

.error{
background:rgba(255,0,0,0.2);
border:1px solid rgba(255,0,0,0.3);
padding:8px;
border-radius:5px;
text-align:center;
color:#ffd1d1;
margin-bottom:15px;
}

input:-webkit-autofill,
input:-webkit-autofill:hover,
input:-webkit-autofill:focus,
input:-webkit-autofill:active{
-webkit-box-shadow:0 0 0 30px rgba(255,255,255,0.15) inset !important;
-webkit-text-fill-color:#fff !important;
transition:background-color 9999s ease-in-out 0s;
}

.logo-container{
text-align:center;
margin-bottom:20px;
}

.login-logo{
width:120px;
height:auto;
border-radius:10px;
}

@media (max-width:768px){
.login-box{
width:90%;
padding:30px 20px;
}
}

</style>
</head>

<body>

<div class="login-box">

<div class="logo-container">
<img src="images/bpclogo.png" class="login-logo">
<h5 class="mb-0 text-white">BPC Class Scheduling</h5>
</div>

<?php if (!empty($error)): ?>
<div class="error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<form method="POST" autocomplete="on">

<input type="email" name="email" placeholder="Enter email address" required autocomplete="email">

<div class="password-container">
<input type="password" name="password" id="password" placeholder="Password" required autocomplete="current-password">
<span class="password-toggle" onclick="togglePassword()">
<i class="bi bi-eye-slash" id="toggleIcon"></i>
</span>
</div>

<button type="submit">Log In</button>

<a href="forgot_password.php" class="forgot-link">Forgot password?</a>

</form>
</div>

<script>

function togglePassword(){

const passwordField=document.getElementById('password');
const toggleIcon=document.getElementById('toggleIcon');

if(passwordField.type==='password'){
passwordField.type='text';
toggleIcon.className='bi bi-eye';
}else{
passwordField.type='password';
toggleIcon.className='bi bi-eye-slash';
}

}

</script>

</body>
</html>