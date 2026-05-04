<div class="userpanel">
    <a href="Steacherview.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'teacherview.php' ? 'active' : ''; ?>">
        <i class="bi bi-person-gear"></i> <span class="link-text">Teachers</span>
    </a>
    <a href="Ssectionschedule.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'sectionschedule.php' ? 'active' : ''; ?>">
        <i class="bi bi-person-badge"></i> <span class="link-text">Sections</span>
    </a>
    <a href="Sroomview.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'roomview.php' ? 'active' : ''; ?>">
        <i class="bi bi-person"></i> <span class="link-text">Rooms</span>
    </a>
</div>