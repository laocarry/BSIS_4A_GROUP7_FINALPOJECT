<?php
// session_auto_logout.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set timeout duration in seconds
$timeout_duration = 300; // 5 mins

// Check if user has been inactive too long
if (isset($_SESSION['LAST_ACTIVITY'])) {
    if ((time() - $_SESSION['LAST_ACTIVITY']) > $timeout_duration) {
        session_unset();
        session_destroy();
        header("Location: logout.php");
        exit();
    }
}

// Update last activity timestamp
$_SESSION['LAST_ACTIVITY'] = time();
?>

<script>
    let timeout = <?php echo $timeout_duration * 1000; ?>;
    let timer;

    function resetTimer() {
        clearTimeout(timer);
        timer = setTimeout(() => {
            window.location.href = "logout.php";
        }, timeout);
    }

    window.onload = resetTimer;
    document.onmousemove = resetTimer;
    document.onkeydown = resetTimer;
    document.onclick = resetTimer;
    document.onscroll = resetTimer;
</script>
