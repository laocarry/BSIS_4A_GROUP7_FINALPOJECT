
<div class="sidebar">
    
    <div class="sidebar-logo text-center">
       <img src="images/bpclogo.png" alt="Logo" style="height:60px; width:60px;">
    </div>

    <h2 class="mb-5 mt-2">Teacher Panel</h2>

    <a href="instructors.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'instructors.php' ? 'active' : ''; ?>">
        <i class="bi bi-calendar3"></i> <span class="link-text">My Schedule</span>
    </a>

      <a href="sectionschedule.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'sectionschedule.php' ? 'active' : ''; ?>">
        <i class="bi bi-calendar-check"></i> <span class="link-text"> Class Management</span>
    </a>

       <a href="teacher_view_proposal.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'teacher_view_proposal.php' ? 'active' : ''; ?>">
        <i class="bi-hand-thumbs-up"></i> <span class="link-text">Makeup Class Votes</span>
    </a>

       <a href="teacher_view_request.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'teacher_view_request.php' ? 'active' : ''; ?>">
        <i class="bi-hourglass-split"></i> <span class="link-text">Makeup Class Status</span>
    </a>
    
  
 

 
</div>
