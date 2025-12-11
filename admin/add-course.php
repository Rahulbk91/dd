<?php
session_start();
include('../config.php');
if(!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

if(isset($_POST['submit'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $icon = mysqli_real_escape_string($conn, $_POST['icon']);

    if(mysqli_query($conn, "INSERT INTO courses (title, description, icon) VALUES ('$title','$desc','$icon')")) {
        $success_message = "<div class='success-message'><i class='fas fa-check-circle'></i> Course Added Successfully!</div>";
    } else {
        $error_message = "<div class='error-message'><i class='fas fa-exclamation-circle'></i> Error adding course. Please try again.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Course - Admin Dashboard</title>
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
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
                <li><a href="add-course.php" class="active"><i class="fas fa-graduation-cap"></i> <span>Add Course</span></a></li>
                <li><a href="add-gallery.php"><i class="fas fa-images"></i> <span>Add Gallery</span></a></li>
                <li><a href="add-blog.php"><i class="fas fa-blog"></i> <span>Add Blog</span></a></li>
                <li><a href="view-courses.php"><i class="fas fa-list"></i> <span>View Courses</span></a></li>
                <li><a href="view-gallery.php"><i class="fas fa-photo-video"></i> <span>View Gallery</span></a></li>
                <li><a href="view-blogs.php"><i class="fas fa-newspaper"></i> <span>View Blogs</span></a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar -->
            <div class="topbar">
                <div class="page-title">
                    <i class="fas fa-graduation-cap"></i> Add New Course
                </div>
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

            <!-- Form Container -->
            <div class="form-container">
                <?php 
                if(isset($success_message)) echo $success_message;
                if(isset($error_message)) echo $error_message;
                ?>
                
                <form method="POST">
                    <div class="form-group">
                        <label for="title">Course Title</label>
                        <input type="text" id="title" name="title" class="form-control" 
                               placeholder="Enter course title" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Course Description</label>
                        <textarea id="description" name="description" class="form-control" 
                                  placeholder="Describe the course content, objectives, and benefits..." 
                                  rows="6"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="icon">FontAwesome Icon</label>
                        <input type="text" id="icon" name="icon" class="form-control" 
                               placeholder="fas fa-icon-name" 
                               oninput="updateIconPreview()">
                        <span class="form-hint">
                            Example: <code>fas fa-code</code>, <code>fas fa-laptop-code</code>, <code>fas fa-chart-line</code>
                            <br>
                            <a href="https://fontawesome.com/icons" target="_blank" rel="noopener noreferrer">
                                <i class="fas fa-external-link-alt"></i> Browse FontAwesome Icons
                            </a>
                        </span>
                        
                        <!-- Icon Preview -->
                        <div class="icon-preview" id="iconPreview">
                            <i class="fas fa-question-circle"></i>
                            <span>Icon Preview</span>
                        </div>
                    </div>
                    
                    <button type="submit" name="submit" class="submit-btn">
                        <i class="fas fa-plus-circle"></i> Add Course
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Update icon preview
        function updateIconPreview() {
            const iconInput = document.getElementById('icon');
            const iconPreview = document.getElementById('iconPreview');
            const iconClass = iconInput.value.trim();
            
            if (iconClass) {
                iconPreview.innerHTML = `<i class="${iconClass}"></i><span>Preview: ${iconClass}</span>`;
            } else {
                iconPreview.innerHTML = `<i class="fas fa-question-circle"></i><span>Icon Preview</span>`;
            }
        }
        
        // Initialize preview on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateIconPreview();
            
            // Add time-based greeting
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
        });
    </script>
</body>
</html>