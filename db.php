<?php
$host = "localhost";      // Server name or IP
$db   = "Class6";       // Database name (use the exact name as in phpMyAdmin)
$user = "root";           // Username
$pass = "";               // Password

// Create MySQL connection
$conn = mysqli_connect($host, $user, $pass, $db);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
