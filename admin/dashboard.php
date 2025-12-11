<?php
session_start();
include('../config.php');

// Check if user is logged in
if(!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

// Get counts for dashboard
$course_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM courses"))['count'];
$gallery_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM gallery"))['count'];

// Get blog count if table exists
$blog_count = 0;
$blog_table_check = mysqli_query($conn, "SHOW TABLES LIKE 'blogs'");
if(mysqli_num_rows($blog_table_check) > 0) {
    $blog_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM blogs"))['count'];
}

// Get recent blog posts (if any)
$recent_blogs = [];
if($blog_count > 0) {
    $recent_blog_query = mysqli_query($conn, "SELECT id, title, status, created_at FROM blogs ORDER BY created_at DESC LIMIT 5");
    while($row = mysqli_fetch_assoc($recent_blog_query)) {
        $recent_blogs[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-style.css" type="text/css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-cogs"></i> <span>Admin Panel</span></h2>
            </div>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
                <li><a href="add-course.php"><i class="fas fa-graduation-cap"></i> <span>Add Course</span></a></li>
                <li><a href="add-gallery.php"><i class="fas fa-images"></i> <span>Add Gallery</span></a></li>
                <li><a href="add-blog.php"><i class="fas fa-blog"></i> <span>Add Blog</span></a></li>
                <li><a href="view-courses.php"><i class="fas fa-list"></i> <span>View Courses</span></a></li>
                <li><a href="view-gallery.php"><i class="fas fa-photo-video"></i> <span>View Gallery</span></a></li>
                <li><a href="view-blogs.php"><i class="fas fa-newspaper"></i> <span>View Blogs</span></a></li>
                <li><a href="change-password.php"><i class="fas fa-key"></i> <span>Change Password</span></a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar -->
            <div class="topbar">
                <div class="welcome-text">
                    Welcome, <strong><?php echo htmlspecialchars($_SESSION['admin']); ?></strong>
                    <span style="font-size: 14px; color: #7f8c8d; margin-left: 10px;">
                        <i class="fas fa-calendar"></i> <?php echo date('F j, Y'); ?>
                    </span>
                </div>
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>

            <!-- Dashboard Cards -->
                <div class="dashboard-cards">
                    <div class="card courses">
                        <i class="fas fa-graduation-cap"></i>
                        <div class="card-count"><?php echo $course_count; ?></div>
                        <div class="card-title">Total Courses</div>
                    </div>
                    <div class="card gallery">
                        <i class="fas fa-images"></i>
                        <div class="card-count"><?php echo $gallery_count; ?></div>
                        <div class="card-title">Gallery Images</div>
                    </div>
                    <div class="card blogs">
                        <i class="fas fa-blog"></i>
                        <div class="card-count"><?php echo $blog_count; ?></div>
                        <div class="card-title">Blog Posts</div>
                    </div>
                    <div class="card enrollments">
                        <i class="fas fa-user-graduate"></i>
                        <?php
                        $enrollment_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM enrollments"))['count'];
                        ?>
                        <div class="card-count"><?php echo $enrollment_count; ?></div>
                        <div class="card-title">Enrollments</div>
                    </div>
                </div>

            <!-- Dashboard Content -->
            <div class="dashboard-content">
                <!-- Quick Actions -->
                    <div class="quick-actions">
                        <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
                        <div class="action-buttons">
                            <a href="view-enrollments.php" class="action-btn">
                                <i class="fas fa-user-graduate"></i> View Enrollments
                            </a>
                            <a href="add-course.php" class="action-btn">
                                <i class="fas fa-plus-circle"></i> Add New Course
                            </a>
                            <a href="add-gallery.php" class="action-btn">
                                <i class="fas fa-image"></i> Add Gallery Image
                            </a>
                            <a href="add-blog.php" class="action-btn">
                                <i class="fas fa-blog"></i> Add New Blog Post
                            </a>
                        </div>
                    </div>

                <!-- Recent Blog Posts -->
                <div class="recent-blogs">
                    <h3><i class="fas fa-clock"></i> Recent Blog Posts</h3>
                    <?php if(count($recent_blogs) > 0): ?>
                        <ul class="blog-list">
                            <?php foreach($recent_blogs as $blog): ?>
                                <li class="blog-item">
                                    <div>
                                        <div class="blog-title"><?php echo htmlspecialchars(substr($blog['title'], 0, 40)); ?><?php echo strlen($blog['title']) > 40 ? '...' : ''; ?></div>
                                        <div class="blog-meta">
                                            <i class="far fa-calendar"></i> <?php echo date('M j, Y', strtotime($blog['created_at'])); ?>
                                        </div>
                                    </div>
                                    <span class="blog-status <?php echo $blog['status']; ?>">
                                        <?php echo ucfirst($blog['status']); ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="view-all">
                            <a href="view-blogs.php" class="view-all-link">
                                <i class="fas fa-arrow-right"></i> View All Blog Posts
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="no-blogs">
                            <i class="fas fa-newspaper"></i>
                            <p>No blog posts yet</p>
                            <a href="add-blog.php" style="display: inline-block; margin-top: 10px; padding: 8px 16px; background: #2ecc71; color: white; text-decoration: none; border-radius: 4px;">
                                <i class="fas fa-plus"></i> Create Your First Blog
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Simple greeting based on time of day
        document.addEventListener('DOMContentLoaded', function() {
            const hour = new Date().getHours();
            const greeting = document.createElement('span');
            
            if(hour < 12) {
                greeting.innerHTML = ' <i class="fas fa-sun"></i> Good Morning';
            } else if(hour < 18) {
                greeting.innerHTML = ' <i class="fas fa-sun"></i> Good Afternoon';
            } else {
                greeting.innerHTML = ' <i class="fas fa-moon"></i> Good Evening';
            }
            
            document.querySelector('.welcome-text').appendChild(greeting);
            
            // Auto-refresh dashboard every 5 minutes
            setTimeout(() => {
                window.location.reload();
            }, 300000); // 5 minutes
        });
    </script>
</body>
</html>