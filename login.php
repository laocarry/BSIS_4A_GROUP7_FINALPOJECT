<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $userID = trim($_POST["userID"]);
    $password = $_POST["password"];

    if (empty($userID) || empty($password)) {
        $error = "Please enter your ID and password.";
    } else {

        // Query using UserID from the view
        $sql = "SELECT * FROM UserLoginView WHERE UserID = ?";
        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            $error = "Database error: " . $conn->error;
        } else {
            $stmt->bind_param("s", $userID);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $row = $result->fetch_assoc()) {

                $dbPassword = $row['Password'];

                // Password check (supports hashed or plaintext)
                if (password_verify($password, $dbPassword) || $password === $dbPassword) {

                    $_SESSION['user'] = $userID;
                    $_SESSION['role'] = strtolower($row['Role']);

                    // Redirect based on role
                    switch ($row['Role']) {
                        case 'Admin':
                            header("Location: Aadmin.php");
                            break;
                        case 'Student':
                            header("Location: students.php");
                            break;
                        case 'Instructor':
                            header("Location: instructors.php");
                            break;
                        default:
                            $error = "Unknown role: " . htmlspecialchars($row['Role']);
                    }
                    exit();

                } else {
                    $error = "Invalid password.";
                }

            } else {
                $error = "User ID not found.";
            }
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

<input type="text" name="userID" placeholder="Enter ID" required>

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