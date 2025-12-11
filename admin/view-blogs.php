<?php
session_start();
include('../config.php');
if(!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

// Handle blog deletion
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Get blog details to delete image if exists
    $result = mysqli_query($conn, "SELECT image_path FROM blogs WHERE id = $id");
    if($row = mysqli_fetch_assoc($result) && !empty($row['image_path'])) {
        $image_file = "../" . $row['image_path'];
        if(file_exists($image_file) && $image_file !== '../uploads/') {
            unlink($image_file);
        }
    }
    
    // Delete from database
    mysqli_query($conn, "DELETE FROM blogs WHERE id = $id");
    $delete_message = "<div class='success-message'><i class='fas fa-check-circle'></i> Blog post deleted successfully!</div>";
}

// Handle status toggle
if(isset($_GET['toggle_status'])) {
    $id = intval($_GET['toggle_status']);
    $current_status = mysqli_fetch_assoc(mysqli_query($conn, "SELECT status FROM blogs WHERE id = $id"))['status'];
    $new_status = ($current_status == 'published') ? 'draft' : 'published';
    
    mysqli_query($conn, "UPDATE blogs SET status = '$new_status', updated_at = NOW() WHERE id = $id");
    $status_message = "<div class='success-message'><i class='fas fa-check-circle'></i> Blog status updated to $new_status!</div>";
}

// Get all blogs
$blogs_query = mysqli_query($conn, "SELECT * FROM blogs ORDER BY created_at DESC");
$blogs_count = mysqli_num_rows($blogs_query);

// Initialize statistics
$published_count = 0;
$draft_count = 0;
$recent_count = 0;
$blogs = [];

if($blogs_count > 0) {
    while($row = mysqli_fetch_assoc($blogs_query)) {
        $blogs[] = $row;
        
        // Count statistics
        if($row['status'] == 'published') {
            $published_count++;
        } else {
            $draft_count++;
        }
        
        // Count recent (last 7 days)
        $created_date = strtotime($row['created_at']);
        $seven_days_ago = strtotime('-7 days');
        if($created_date > $seven_days_ago) {
            $recent_count++;
        }
    }
}

// Filter blogs by status if requested
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$filtered_blogs = $blogs;

if($filter == 'published') {
    $filtered_blogs = array_filter($blogs, function($blog) {
        return $blog['status'] == 'published';
    });
} elseif($filter == 'draft') {
    $filtered_blogs = array_filter($blogs, function($blog) {
        return $blog['status'] == 'draft';
    });
}

$filtered_count = count($filtered_blogs);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Blogs - Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-style.css">
    <style>
        .blogs-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .blogs-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card.total { border-top: 4px solid #3498db; }
        .stat-card.published { border-top: 4px solid #2ecc71; }
        .stat-card.draft { border-top: 4px solid #f39c12; }
        .stat-card.recent { border-top: 4px solid #9b59b6; }
        
        .stat-number {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .stat-number.total { color: #3498db; }
        .stat-number.published { color: #2ecc71; }
        .stat-number.draft { color: #f39c12; }
        .stat-number.recent { color: #9b59b6; }
        
        .stat-label {
            color: #7f8c8d;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .filter-tabs {
            display: flex;
            gap: 5px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .filter-tab {
            padding: 8px 20px;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            color: #495057;
            transition: all 0.3s;
        }
        
        .filter-tab:hover {
            background: #e9ecef;
        }
        
        .filter-tab.active {
            background: #3498db;
            color: white;
            border-color: #3498db;
        }
        
        .blog-item {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: all 0.3s;
            margin-bottom: 20px;
        }
        
        .blog-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        
        .blog-content {
            padding: 20px;
        }
        
        .blog-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .blog-title {
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
            line-height: 1.4;
        }
        
        .blog-excerpt {
            color: #7f8c8d;
            line-height: 1.6;
            margin-bottom: 15px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .blog-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            font-size: 13px;
            color: #95a5a6;
            margin-bottom: 15px;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .blog-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .blog-btn {
            padding: 6px 15px;
            border-radius: 4px;
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s;
        }
        
        .btn-preview {
            background: #3498db;
            color: white;
        }
        
        .btn-preview:hover {
            background: #2980b9;
        }
        
        .btn-edit {
            background: #f39c12;
            color: white;
        }
        
        .btn-edit:hover {
            background: #e67e22;
        }
        
        .btn-status {
            background: #2ecc71;
            color: white;
        }
        
        .btn-status.draft {
            background: #f1c40f;
        }
        
        .btn-status:hover {
            opacity: 0.9;
        }
        
        .btn-delete {
            background: #e74c3c;
            color: white;
        }
        
        .btn-delete:hover {
            background: #c0392b;
        }
        
        .empty-blogs {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .empty-blogs i {
            font-size: 70px;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        .empty-blogs h3 {
            color: #6c757d;
            margin-bottom: 15px;
            font-size: 22px;
        }
        
        .empty-blogs p {
            color: #7f8c8d;
            margin-bottom: 25px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }
        
        .blog-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
        }
        
        .no-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
        }
        
        .blog-status-badge {
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-published {
            background: #d4edda;
            color: #155724;
        }
        
        .status-draft {
            background: #fff3cd;
            color: #856404;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 30px;
            gap: 5px;
        }
        
        .page-link {
            padding: 8px 15px;
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            color: #3498db;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .page-link:hover {
            background: #f8f9fa;
            border-color: #3498db;
        }
        
        .page-link.active {
            background: #3498db;
            color: white;
            border-color: #3498db;
        }
        
        .search-box {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .search-box input {
            flex: 1;
        }
        
        .search-btn {
            background: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        
        .search-btn:hover {
            background: #2980b9;
        }
        
        @media (max-width: 768px) {
            .blogs-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .blog-header {
                flex-direction: column;
            }
            
            .blog-actions {
                width: 100%;
            }
            
            .blog-btn {
                flex: 1;
                justify-content: center;
            }
            
            .search-box {
                flex-direction: column;
            }
            
            .search-box input,
            .search-btn {
                width: 100%;
            }
        }
        
        @media (max-width: 480px) {
            .blogs-stats {
                grid-template-columns: 1fr 1fr;
            }
            
            .filter-tabs {
                justify-content: center;
            }
            
            .filter-tab {
                flex: 1;
                text-align: center;
                min-width: 100px;
            }
        }
        
        .blog-content-preview {
            max-height: 100px;
            overflow: hidden;
            position: relative;
        }
        
        .blog-content-preview::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 30px;
            background: linear-gradient(transparent, white);
        }
        
        .view-full {
            color: #3498db;
            text-decoration: none;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-top: 10px;
        }
        
        .view-full:hover {
            text-decoration: underline;
        }
        
        .delete-confirm {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #dc3545;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .confirm-actions {
            display: flex;
            gap: 10px;
        }
        
        .confirm-btn {
            padding: 6px 15px;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
            border: none;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .confirm-yes {
            background: #dc3545;
            color: white;
        }
        
        .confirm-yes:hover {
            background: #c82333;
        }
        
        .confirm-no {
            background: #6c757d;
            color: white;
        }
        
        .confirm-no:hover {
            background: #5a6268;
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
                <li><a href="view-blogs.php" class="active"><i class="fas fa-newspaper"></i> <span>View Blogs</span></a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar -->
            <div class="topbar">
                <div class="page-title">
                    <i class="fas fa-newspaper"></i> Blog Posts
                    <span style="font-size: 16px; color: #7f8c8d; margin-left: 10px;">
                        (<?php echo $blogs_count; ?> posts)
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
            if(isset($status_message)) echo $status_message;
            ?>
            
            <!-- Delete Confirmation -->
            <?php if(isset($_GET['confirm_delete'])): 
                $id = intval($_GET['confirm_delete']);
                $blog = mysqli_fetch_assoc(mysqli_query($conn, "SELECT title FROM blogs WHERE id = $id"));
            ?>
                <div class="delete-confirm">
                    <div>
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Are you sure you want to delete "<?php echo htmlspecialchars($blog['title']); ?>"?</strong>
                        <p style="margin-top: 5px; font-size: 13px; color: #dc3545;">This will permanently delete the blog post and associated image!</p>
                    </div>
                    <div class="confirm-actions">
                        <a href="?delete=<?php echo $id; ?>" class="confirm-btn confirm-yes">
                            <i class="fas fa-trash"></i> Yes, Delete
                        </a>
                        <a href="view-blogs.php" class="confirm-btn confirm-no">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Blog Statistics -->
            <div class="blogs-stats">
                <div class="stat-card total">
                    <div class="stat-number total"><?php echo $blogs_count; ?></div>
                    <div class="stat-label">Total Posts</div>
                </div>
                <div class="stat-card published">
                    <div class="stat-number published"><?php echo $published_count; ?></div>
                    <div class="stat-label">Published</div>
                </div>
                <div class="stat-card draft">
                    <div class="stat-number draft"><?php echo $draft_count; ?></div>
                    <div class="stat-label">Drafts</div>
                </div>
                <div class="stat-card recent">
                    <div class="stat-number recent"><?php echo $recent_count; ?></div>
                    <div class="stat-label">Last 7 Days</div>
                </div>
            </div>

            <!-- Blogs Header -->
            <div class="blogs-header">
                <div>
                    <a href="add-blog.php" class="submit-btn" style="width: auto; padding: 10px 20px;">
                        <i class="fas fa-plus"></i> Add New Blog
                    </a>
                </div>
                
                <div class="search-box">
                    <input type="text" class="form-control" placeholder="Search blog posts..." id="searchInput">
                    <button class="search-btn" id="searchBtn">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </div>

            <!-- Filter Tabs -->
            <div class="filter-tabs">
                <a href="?filter=all" class="filter-tab <?php echo $filter == 'all' ? 'active' : ''; ?>">
                    All (<?php echo $blogs_count; ?>)
                </a>
                <a href="?filter=published" class="filter-tab <?php echo $filter == 'published' ? 'active' : ''; ?>">
                    Published (<?php echo $published_count; ?>)
                </a>
                <a href="?filter=draft" class="filter-tab <?php echo $filter == 'draft' ? 'active' : ''; ?>">
                    Drafts (<?php echo $draft_count; ?>)
                </a>
            </div>

            <!-- Blogs List -->
            <?php if($filtered_count > 0): ?>
                <div id="blogsList">
                    <?php foreach($filtered_blogs as $blog): 
                        $image_path = !empty($blog['image_path']) ? "../" . $blog['image_path'] : '';
                        $image_exists = !empty($image_path) && file_exists($image_path);
                        $excerpt = !empty($blog['excerpt']) ? $blog['excerpt'] : substr(strip_tags($blog['content']), 0, 150) . '...';
                        $created_date = date('M j, Y', strtotime($blog['created_at']));
                        $updated_date = date('M j, Y', strtotime($blog['updated_at']));
                    ?>
                        <div class="blog-item" data-id="<?php echo $blog['id']; ?>" data-status="<?php echo $blog['status']; ?>">
                            <?php if($image_exists): ?>
                                <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>" class="blog-image">
                            <?php else: ?>
                                <div class="no-image">
                                    <i class="fas fa-newspaper"></i> No Featured Image
                                </div>
                            <?php endif; ?>
                            
                            <div class="blog-content">
                                <div class="blog-header">
                                    <div style="flex: 1;">
                                        <h3 class="blog-title"><?php echo htmlspecialchars($blog['title']); ?></h3>
                                        <div class="blog-meta">
                                            <span class="meta-item">
                                                <i class="far fa-user"></i> <?php echo htmlspecialchars($blog['author']); ?>
                                            </span>
                                            <span class="meta-item">
                                                <i class="far fa-calendar"></i> <?php echo $created_date; ?>
                                            </span>
                                            <span class="meta-item">
                                                <i class="fas fa-sync-alt"></i> Updated: <?php echo $updated_date; ?>
                                            </span>
                                        </div>
                                    </div>
                                    <span class="blog-status-badge status-<?php echo $blog['status']; ?>">
                                        <?php echo ucfirst($blog['status']); ?>
                                    </span>
                                </div>
                                
                                <div class="blog-excerpt">
                                    <?php echo htmlspecialchars($excerpt); ?>
                                </div>
                                
                                <div class="blog-actions">
                                    <a href="edit-blog.php?id=<?php echo $blog['id']; ?>" class="blog-btn btn-edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="?toggle_status=<?php echo $blog['id']; ?>" class="blog-btn btn-status <?php echo $blog['status']; ?>">
                                        <?php if($blog['status'] == 'published'): ?>
                                            <i class="fas fa-eye-slash"></i> Unpublish
                                        <?php else: ?>
                                            <i class="fas fa-eye"></i> Publish
                                        <?php endif; ?>
                                    </a>
                                    <a href="?confirm_delete=<?php echo $blog['id']; ?>" class="blog-btn btn-delete">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                    <a href="#" class="blog-btn btn-preview" onclick="previewBlog(<?php echo $blog['id']; ?>)">
                                        <i class="fas fa-eye"></i> Preview
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Pagination -->
                <?php if($filtered_count > 5): ?>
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
                <div class="empty-blogs">
                    <i class="fas fa-newspaper"></i>
                    <h3>
                        <?php if($filter == 'published'): ?>
                            No Published Blog Posts
                        <?php elseif($filter == 'draft'): ?>
                            No Draft Blog Posts
                        <?php else: ?>
                            No Blog Posts Found
                        <?php endif; ?>
                    </h3>
                    <p>
                        <?php if($filter == 'published'): ?>
                            You don't have any published blog posts yet. Create and publish your first blog post to share with your audience.
                        <?php elseif($filter == 'draft'): ?>
                            You don't have any draft blog posts. Start writing your first blog post!
                        <?php else: ?>
                            Your blog is empty. Start by creating your first blog post to share knowledge, updates, or news with your audience.
                        <?php endif; ?>
                    </p>
                    <a href="add-blog.php" class="submit-btn" style="width: auto; padding: 12px 30px; display: inline-flex;">
                        <i class="fas fa-plus-circle"></i> Create Your First Blog Post
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Blog Preview Modal -->
    <div id="previewModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 9999; overflow-y: auto; padding: 20px;">
        <div style="background: white; max-width: 800px; margin: 20px auto; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 30px rgba(0,0,0,0.3);">
            <div style="padding: 20px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0; color: #2c3e50;">Blog Preview</h3>
                <button onclick="closePreview()" style="background: none; border: none; font-size: 20px; color: #7f8c8d; cursor: pointer;">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="previewContent" style="padding: 30px;">
                <!-- Preview content will be loaded here -->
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
            
            // Initialize search functionality
            initializeSearch();
            
            // Confirm delete with dialog
            const deleteLinks = document.querySelectorAll('a[href*="confirm_delete"]');
            deleteLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const blogTitle = this.closest('.blog-item')?.querySelector('.blog-title')?.textContent;
                    
                    if(confirm(`Are you sure you want to delete "${blogTitle}"?\nThis will permanently delete the blog post and associated image!`)) {
                        window.location.href = this.href;
                    }
                });
            });
            
            // Confirm status toggle
            const statusLinks = document.querySelectorAll('a[href*="toggle_status"]');
            statusLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const blogTitle = this.closest('.blog-item')?.querySelector('.blog-title')?.textContent;
                    const currentStatus = this.closest('.blog-item')?.getAttribute('data-status');
                    const newStatus = currentStatus === 'published' ? 'draft' : 'published';
                    
                    if(confirm(`Are you sure you want to change the status of "${blogTitle}" to ${newStatus}?`)) {
                        window.location.href = this.href;
                    }
                });
            });
        });
        
        // Search functionality
        function initializeSearch() {
            const searchInput = document.getElementById('searchInput');
            const blogsList = document.getElementById('blogsList');
            const blogItems = blogsList ? blogsList.getElementsByClassName('blog-item') : [];
            
            if(searchInput && blogItems.length > 0) {
                searchInput.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase();
                    
                    Array.from(blogItems).forEach(item => {
                        const blogTitle = item.querySelector('.blog-title').textContent.toLowerCase();
                        const blogExcerpt = item.querySelector('.blog-excerpt').textContent.toLowerCase();
                        const blogAuthor = item.querySelector('.meta-item:nth-child(1)').textContent.toLowerCase();
                        
                        if (blogTitle.includes(searchTerm) || blogExcerpt.includes(searchTerm) || blogAuthor.includes(searchTerm)) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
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
        }
        
        // Blog preview function
        function previewBlog(blogId) {
            // In a real application, you would fetch the blog data via AJAX
            // For now, we'll redirect to a preview page or show a modal
            
            // Open in new tab for preview
            window.open(`preview-blog.php?id=${blogId}`, '_blank');
            
            // Alternative: Show modal with AJAX content
            // fetch(`get-blog-preview.php?id=${blogId}`)
            //     .then(response => response.text())
            //     .then(html => {
            //         document.getElementById('previewContent').innerHTML = html;
            //         document.getElementById('previewModal').style.display = 'block';
            //         document.body.style.overflow = 'hidden';
            //     });
        }
        
        function closePreview() {
            document.getElementById('previewModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }
        
        // Close preview on ESC key
        document.addEventListener('keydown', function(e) {
            if(e.key === 'Escape') {
                closePreview();
            }
        });
        
        // Quick keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + F to focus search
            if((e.ctrlKey || e.metaKey) && e.key === 'f') {
                e.preventDefault();
                const searchInput = document.getElementById('searchInput');
                if(searchInput) searchInput.focus();
            }
            
            // Ctrl/Cmd + N to add new blog
            if((e.ctrlKey || e.metaKey) && e.key === 'n') {
                e.preventDefault();
                window.location.href = 'add-blog.php';
            }
            
            // Escape to clear search
            if(e.key === 'Escape') {
                const searchInput = document.getElementById('searchInput');
                if(searchInput) {
                    searchInput.value = '';
                    searchInput.dispatchEvent(new Event('input'));
                }
            }
            
            // 1, 2, 3 for filter shortcuts
            if(e.key === '1' && !e.ctrlKey && !e.metaKey) {
                e.preventDefault();
                window.location.href = '?filter=all';
            }
            if(e.key === '2' && !e.ctrlKey && !e.metaKey) {
                e.preventDefault();
                window.location.href = '?filter=published';
            }
            if(e.key === '3' && !e.ctrlKey && !e.metaKey) {
                e.preventDefault();
                window.location.href = '?filter=draft';
            }
        });
    </script>
</body>
</html>