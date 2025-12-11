<?php
session_start();
include('../config.php');
if(!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

// Handle course deletion
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM courses WHERE id = $id");
    $delete_message = "<div class='success-message'><i class='fas fa-check-circle'></i> Course deleted successfully!</div>";
}

// Initialize variables
$courses_count = 0;
$courses = [];

// Get all courses - ordered by id (newest first)
$courses_query = mysqli_query($conn, "SELECT * FROM courses ORDER BY id DESC");

if($courses_query) {
    $courses_count = mysqli_num_rows($courses_query);
    
    // Check if there are any courses
    if($courses_count > 0) {
        while($row = mysqli_fetch_assoc($courses_query)) {
            $courses[] = $row;
        }
    }
} else {
    // Query failed - show error
    $error_message = "<div class='error-message'><i class='fas fa-exclamation-circle'></i> Error loading courses: " . mysqli_error($conn) . "</div>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Courses - Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-style.css">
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
                <li><a href="view-courses.php" class="active"><i class="fas fa-list"></i> <span>View Courses</span></a></li>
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
                    <i class="fas fa-graduation-cap"></i> All Courses
                    <span style="font-size: 16px; color: #7f8c8d; margin-left: 10px;">
                        (<?php echo $courses_count; ?> courses)
                    </span>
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

            <!-- Messages -->
            <?php 
            if(isset($delete_message)) echo $delete_message;
            if(isset($error_message)) echo $error_message;
            
            // Show delete confirmation if requested
            if(isset($_GET['confirm_delete'])): 
                $id = intval($_GET['confirm_delete']);
                $course = mysqli_fetch_assoc(mysqli_query($conn, "SELECT title FROM courses WHERE id = $id"));
            ?>
                <div class="delete-confirm">
                    <div>
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Are you sure you want to delete "<?php echo htmlspecialchars($course['title']); ?>"?</strong>
                        <p style="margin-top: 5px; font-size: 13px;">This action cannot be undone.</p>
                    </div>
                    <div class="confirm-actions">
                        <a href="?delete=<?php echo $id; ?>" class="confirm-btn confirm-yes">
                            <i class="fas fa-trash"></i> Yes, Delete
                        </a>
                        <a href="view-courses.php" class="confirm-btn confirm-no">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Search Box -->
            <div class="search-box">
                <input type="text" class="form-control" placeholder="Search courses by title or description..." id="searchInput">
                <button class="search-btn" id="searchBtn">
                    <i class="fas fa-search"></i> Search
                </button>
                <a href="add-course.php" class="submit-btn" style="width: auto; padding: 10px 20px;">
                    <i class="fas fa-plus"></i> Add New
                </a>
            </div>

            <!-- Courses Table -->
            <?php if($courses_count > 0): ?>
                <div class="data-table courses-table">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 50px;">ID</th>
                                <th>Course Details</th>
                                <th style="width: 120px;">Icon</th>
                                <th style="width: 150px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="coursesTable">
                            <?php foreach($courses as $course): ?>
                            <tr data-id="<?php echo $course['id']; ?>">
                                <td style="text-align: center;"><?php echo $course['id']; ?></td>
                                <td>
                                    <div>
                                        <div class="course-title"><?php echo htmlspecialchars($course['title']); ?></div>
                                        <div class="course-description"><?php echo htmlspecialchars($course['description']); ?></div>
                                        <div class="course-meta">
                                            <i class="fas fa-hashtag"></i> ID: <?php echo $course['id']; ?>
                                        </div>
                                    </div>
                                </td>
                                <td style="text-align: center;">
                                    <div class="course-icon">
                                        <i class="<?php echo htmlspecialchars($course['icon']); ?>"></i>
                                        <div style="font-size: 11px; color: #95a5a6; margin-top: 5px;">
                                            <?php echo htmlspecialchars($course['icon']); ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="actions-cell">
                                    <div class="data-table-actions">
                                        <a href="edit-course.php?id=<?php echo $course['id']; ?>" class="table-btn btn-edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="?confirm_delete=<?php echo $course['id']; ?>" class="table-btn btn-delete">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination (if you have many courses) -->
                <?php if($courses_count > 10): ?>
                <div class="pagination">
                    <a href="#" class="page-link disabled"><i class="fas fa-chevron-left"></i> Previous</a>
                    <a href="#" class="page-link active">1</a>
                    <a href="#" class="page-link">2</a>
                    <a href="#" class="page-link">3</a>
                    <a href="#" class="page-link">Next <i class="fas fa-chevron-right"></i></a>
                </div>
                <?php endif; ?>
                
            <?php else: ?>
                <!-- Empty State -->
                <div class="empty-state">
                    <i class="fas fa-graduation-cap"></i>
                    <h3>No Courses Found</h3>
                    <p>You haven't added any courses yet. Start by adding your first course to showcase your educational offerings.</p>
                    <a href="add-course.php" class="submit-btn" style="width: auto; padding: 12px 30px; display: inline-flex;">
                        <i class="fas fa-plus-circle"></i> Add Your First Course
                    </a>
                </div>
            <?php endif; ?>
            
            <!-- Quick Stats -->
            <div style="margin-top: 30px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                <h3 style="margin-bottom: 15px; color: #2c3e50; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-chart-bar"></i> Course Statistics
                </h3>
                <div class="stats-grid">
                    <div class="stat-box courses">
                        <div class="stat-number courses"><?php echo $courses_count; ?></div>
                        <div class="stat-label">Total Courses</div>
                    </div>
                    <div class="stat-box published">
                        <div class="stat-number published"><?php echo $courses_count; ?></div>
                        <div class="stat-label">Active</div>
                    </div>
                    <div class="stat-box featured">
                        <div class="stat-number featured">0</div>
                        <div class="stat-label">Featured</div>
                    </div>
                    <div class="stat-box draft">
                        <div class="stat-number draft">0</div>
                        <div class="stat-label">Coming Soon</div>
                    </div>
                </div>
            </div>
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
            
            // Search functionality
            const searchInput = document.getElementById('searchInput');
            const coursesTable = document.getElementById('coursesTable');
            const rows = coursesTable ? coursesTable.getElementsByTagName('tr') : [];
            
            if(searchInput && rows.length > 0) {
                searchInput.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase();
                    
                    Array.from(rows).forEach(row => {
                        const courseTitle = row.querySelector('.course-title').textContent.toLowerCase();
                        const courseDesc = row.querySelector('.course-description').textContent.toLowerCase();
                        
                        if (courseTitle.includes(searchTerm) || courseDesc.includes(searchTerm)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
                
                // Auto-focus search on page load
                searchInput.focus();
            }
            
            // Search button click
            const searchBtn = document.getElementById('searchBtn');
            if(searchBtn) {
                searchBtn.addEventListener('click', function() {
                    if(searchInput) searchInput.focus();
                });
            }
            
            // Confirm delete with confirmation dialog
            const deleteLinks = document.querySelectorAll('a[href*="confirm_delete"]');
            deleteLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const courseTitle = this.closest('tr').querySelector('.course-title').textContent;
                    
                    if(confirm(`Are you sure you want to delete "${courseTitle}"? This action cannot be undone.`)) {
                        window.location.href = this.href;
                    }
                });
            });
        });
        
        // Quick keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + F to focus search
            if((e.ctrlKey || e.metaKey) && e.key === 'f') {
                e.preventDefault();
                const searchInput = document.getElementById('searchInput');
                if(searchInput) searchInput.focus();
            }
            
            // Escape to clear search
            if(e.key === 'Escape') {
                const searchInput = document.getElementById('searchInput');
                if(searchInput) {
                    searchInput.value = '';
                    searchInput.dispatchEvent(new Event('input'));
                }
            }
        });
    </script>
</body>
</html>