<?php
// sidebar.php
?>
<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-header">
        <h2><i class="fas fa-cogs"></i> <span>Admin Panel</span></h2>
    </div>
    <ul class="sidebar-menu">
        <li><a href="dashboard.php" <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'class="active"' : ''; ?>>
            <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
        </a></li>
        <li><a href="add-course.php" <?php echo basename($_SERVER['PHP_SELF']) == 'add-course.php' ? 'class="active"' : ''; ?>>
            <i class="fas fa-graduation-cap"></i> <span>Add Course</span>
        </a></li>
        <li><a href="add-gallery.php" <?php echo basename($_SERVER['PHP_SELF']) == 'add-gallery.php' ? 'class="active"' : ''; ?>>
            <i class="fas fa-images"></i> <span>Add Gallery</span>
        </a></li>
        <li><a href="add-blog.php" <?php echo basename($_SERVER['PHP_SELF']) == 'add-blog.php' ? 'class="active"' : ''; ?>>
            <i class="fas fa-blog"></i> <span>Add Blog</span>
        </a></li>
        <li><a href="view-enrollments.php" <?php echo basename($_SERVER['PHP_SELF']) == 'view-enrollments.php' ? 'class="active"' : ''; ?>>
            <i class="fas fa-user-graduate"></i> <span>View Enrollments</span>
        </a></li>
        <li><a href="view-courses.php" <?php echo basename($_SERVER['PHP_SELF']) == 'view-courses.php' ? 'class="active"' : ''; ?>>
            <i class="fas fa-list"></i> <span>View Courses</span>
        </a></li>
        <li><a href="view-gallery.php" <?php echo basename($_SERVER['PHP_SELF']) == 'view-gallery.php' ? 'class="active"' : ''; ?>>
            <i class="fas fa-photo-video"></i> <span>View Gallery</span>
        </a></li>
        <li><a href="view-blogs.php" <?php echo basename($_SERVER['PHP_SELF']) == 'view-blogs.php' ? 'class="active"' : ''; ?>>
            <i class="fas fa-newspaper"></i> <span>View Blogs</span>
        </a></li>
        <li><a href="logout.php">
            <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
        </a></li>
    </ul>
</div>