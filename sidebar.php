
<div class="sidebar">
    
    <div class="sidebar-logo text-center">
       <img src="images/bpclogo.png" alt="Logo" style="height:60px; width:60px;">
    </div>

    <h2 class="mb-5 mt-2">Admin Panel</h2>

    <a href="admin.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin.php' ? 'active' : ''; ?>">
        <i class=" bi-speedometer2"></i> <span class="link-text">Dashboard</span>
    </a>

    <a href="Arooms.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'Arooms.php' ? 'active' : ''; ?>">
        <i class="bi bi-building"></i> <span class="link-text">Room Management</span>
    </a>
    <a href="schoolyear.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'schoolyear.php' ? 'active' : ''; ?>">
        <i class="bi bi-journal-text"></i> <span class="link-text">Program Management</span>
    </a>
    <a href="ManageSchedule.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'ManageSchedule.php' ? 'active' : ''; ?>">
        <i class="bi bi-calendar3"></i> <span class="link-text">Schedule Management</span>
    </a>
    <a href="admin_makeup_approval.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin_makeup_approval.php' ? 'active' : ''; ?>">
        <i class="bi bi-calendar-check"></i> <span class="link-text">Make-Up Class Request</span>
   
</div>
