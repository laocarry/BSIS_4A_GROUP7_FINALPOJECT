<div class="userpanel">
    <a href="Aadmin.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'Aadmin.php' ? 'active' : ''; ?>">
        <i class="bi bi-person-gear"></i> <span class="link-text">Admin</span>
    </a>
    <a href="Ainstructor.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'Ainstructor.php' ? 'active' : ''; ?>">
        <i class="bi bi-person-badge"></i> <span class="link-text">Instructor</span>
    </a>
    <a href="Astudents.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'Astudents.php' ? 'active' : ''; ?>">
        <i class="bi bi-person"></i> <span class="link-text">Student</span>
    </a>
</div>