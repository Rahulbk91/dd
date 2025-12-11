<?php
session_start();
include('../config.php');
if(!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

$course_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$course = null;
$success_message = '';
$error_message = '';

// Fetch course data
if($course_id > 0) {
    $result = mysqli_query($conn, "SELECT * FROM courses WHERE id = $course_id");
    if(mysqli_num_rows($result) > 0) {
        $course = mysqli_fetch_assoc($result);
    } else {
        $error_message = "<div class='error-message'><i class='fas fa-exclamation-circle'></i> Course not found!</div>";
    }
} else {
    header("Location: view-courses.php");
    exit();
}

// Handle form submission
if(isset($_POST['submit']) && $course) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $icon = mysqli_real_escape_string($conn, $_POST['icon']);

    $update_query = "UPDATE courses SET title = '$title', description = '$desc', icon = '$icon' WHERE id = $course_id";
    
    if(mysqli_query($conn, $update_query)) {
        $success_message = "<div class='success-message'><i class='fas fa-check-circle'></i> Course updated successfully!</div>";
        // Refresh course data
        $result = mysqli_query($conn, "SELECT * FROM courses WHERE id = $course_id");
        $course = mysqli_fetch_assoc($result);
    } else {
        $error_message = "<div class='error-message'><i class='fas fa-exclamation-circle'></i> Error updating course: " . mysqli_error($conn) . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course - Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-style.css">
    <style>
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #3498db;
            text-decoration: none;
            font-weight: 500;
            margin-bottom: 20px;
            padding: 8px 15px;
            background: #f8f9fa;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .back-btn:hover {
            background: #e9ecef;
            color: #2980b9;
            transform: translateX(-3px);
        }
        
        .course-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .course-info {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 25px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        
        .info-item {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        
        .info-label {
            font-size: 12px;
            color: #7f8c8d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 16px;
            color: #2c3e50;
            font-weight: 500;
        }
        
        .preview-container {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            margin-top: 20px;
        }
        
        .preview-icon {
            font-size: 60px;
            color: #3498db;
            margin-bottom: 15px;
        }
        
        .preview-title {
            font-size: 20px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .preview-description {
            color: #7f8c8d;
            line-height: 1.6;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn-cancel {
            background: #6c757d;
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s;
            flex: 1;
        }
        
        .btn-cancel:hover {
            background: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .btn-update {
            background: #3498db;
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s;
            flex: 2;
        }
        
        .btn-update:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        @media (max-width: 768px) {
            .course-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .btn-cancel, .btn-update {
                width: 100%;
            }
        }
    </style>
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
                <li><a href="add-course.php"><i class="fas fa-graduation-cap"></i> <span>Add Course</span></a></li>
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
                    <i class="fas fa-edit"></i> Edit Course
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

            <!-- Back Button -->
            <a href="view-courses.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Courses
            </a>

            <!-- Messages -->
            <?php 
            if(isset($success_message)) echo $success_message;
            if(isset($error_message)) echo $error_message;
            
            if(!$course && !$error_message): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> Invalid course ID!
                </div>
            <?php endif; ?>

            <?php if($course): ?>
            <!-- Course Information -->
            <div class="course-info">
                <h3 style="color: #2c3e50; margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-info-circle"></i> Course Information
                </h3>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Course ID</div>
                        <div class="info-value">#<?php echo $course['id']; ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Current Icon</div>
                        <div class="info-value" style="display: flex; align-items: center; gap: 10px;">
                            <i class="<?php echo htmlspecialchars($course['icon']); ?>"></i>
                            <span><?php echo htmlspecialchars($course['icon']); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Container -->
            <div class="form-container">
                <form method="POST" id="courseForm">
                    <div class="form-group">
                        <label for="title">Course Title</label>
                        <input type="text" id="title" name="title" class="form-control" 
                               value="<?php echo htmlspecialchars($course['title']); ?>" 
                               placeholder="Course Title" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Course Description</label>
                        <textarea id="description" name="description" class="form-control" 
                                  placeholder="Describe the course content, objectives, and benefits..." 
                                  rows="6"><?php echo htmlspecialchars($course['description']); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="icon">FontAwesome Icon</label>
                        <input type="text" id="icon" name="icon" class="form-control" 
                               value="<?php echo htmlspecialchars($course['icon']); ?>" 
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
                            <i class="<?php echo htmlspecialchars($course['icon']); ?>"></i>
                            <span>Icon Preview</span>
                        </div>
                    </div>
                    
                    <!-- Course Preview -->
                    <div class="preview-container">
                        <h3 style="color: #2c3e50; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; justify-content: center;">
                            <i class="fas fa-eye"></i> Course Preview
                        </h3>
                        <div class="preview-icon" id="previewCourseIcon">
                            <i class="<?php echo htmlspecialchars($course['icon']); ?>"></i>
                        </div>
                        <div class="preview-title" id="previewCourseTitle">
                            <?php echo htmlspecialchars($course['title']); ?>
                        </div>
                        <div class="preview-description" id="previewCourseDesc">
                            <?php echo htmlspecialchars($course['description']); ?>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="form-actions">
                        <a href="view-courses.php" class="btn-cancel">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <button type="submit" name="submit" class="btn-update">
                            <i class="fas fa-save"></i> Update Course
                        </button>
                    </div>
                </form>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Add time-based greeting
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
            
            // Initialize form listeners
            initializeFormListeners();
        });
        
        // Update icon preview
        function updateIconPreview() {
            const iconInput = document.getElementById('icon');
            const iconPreview = document.getElementById('iconPreview');
            const previewCourseIcon = document.getElementById('previewCourseIcon');
            const iconClass = iconInput.value.trim();
            
            if (iconClass) {
                iconPreview.innerHTML = `<i class="${iconClass}"></i><span>Preview: ${iconClass}</span>`;
                previewCourseIcon.innerHTML = `<i class="${iconClass}"></i>`;
            } else {
                iconPreview.innerHTML = `<i class="fas fa-question-circle"></i><span>Icon Preview</span>`;
                previewCourseIcon.innerHTML = `<i class="fas fa-question-circle"></i>`;
            }
        }
        
        // Initialize form listeners for real-time preview
        function initializeFormListeners() {
            const titleInput = document.getElementById('title');
            const descriptionInput = document.getElementById('description');
            const iconInput = document.getElementById('icon');
            const previewCourseTitle = document.getElementById('previewCourseTitle');
            const previewCourseDesc = document.getElementById('previewCourseDesc');
            const previewCourseIcon = document.getElementById('previewCourseIcon');
            
            // Update title preview
            if(titleInput && previewCourseTitle) {
                titleInput.addEventListener('input', function() {
                    previewCourseTitle.textContent = this.value || 'Course Title';
                });
            }
            
            // Update description preview
            if(descriptionInput && previewCourseDesc) {
                descriptionInput.addEventListener('input', function() {
                    previewCourseDesc.textContent = this.value || 'Course description will appear here...';
                });
            }
            
            // Update icon preview
            if(iconInput && previewCourseIcon) {
                iconInput.addEventListener('input', function() {
                    const iconClass = this.value.trim();
                    if (iconClass) {
                        previewCourseIcon.innerHTML = `<i class="${iconClass}"></i>`;
                    } else {
                        previewCourseIcon.innerHTML = `<i class="fas fa-question-circle"></i>`;
                    }
                });
            }
            
            // Initialize icon preview
            updateIconPreview();
        }
        
        // Form validation
        document.getElementById('courseForm')?.addEventListener('submit', function(e) {
            const title = document.getElementById('title').value.trim();
            const icon = document.getElementById('icon').value.trim();
            
            if(!title) {
                e.preventDefault();
                alert('Please enter a course title');
                document.getElementById('title').focus();
                return false;
            }
            
            if(!icon) {
                e.preventDefault();
                alert('Please enter an icon class');
                document.getElementById('icon').focus();
                return false;
            }
            
            // Optional: Confirm before updating
            if(!confirm('Are you sure you want to update this course?')) {
                e.preventDefault();
                return false;
            }
        });
        
        // Quick keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + S to save
            if((e.ctrlKey || e.metaKey) && e.key === 's') {
                e.preventDefault();
                document.querySelector('.btn-update').click();
            }
            
            // Escape to cancel/go back
            if(e.key === 'Escape') {
                window.location.href = 'view-courses.php';
            }
        });
    </script>
</body>
</html>