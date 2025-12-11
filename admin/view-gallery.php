<?php
session_start();
include('../config.php');
if(!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

// Handle image deletion
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Get image filename to delete from server
    $result = mysqli_query($conn, "SELECT image FROM gallery WHERE id = $id");
    if($row = mysqli_fetch_assoc($result)) {
        $image_file = "../uploads/" . $row['image'];
        // Delete from server if exists
        if(file_exists($image_file)) {
            unlink($image_file);
        }
    }
    
    // Delete from database
    mysqli_query($conn, "DELETE FROM gallery WHERE id = $id");
    $delete_message = "<div class='success-message'><i class='fas fa-check-circle'></i> Image deleted successfully!</div>";
}

// Get all gallery images
$gallery_query = mysqli_query($conn, "SELECT * FROM gallery ORDER BY id DESC");
$gallery_count = mysqli_num_rows($gallery_query);

if($gallery_count > 0) {
    $gallery_images = [];
    while($row = mysqli_fetch_assoc($gallery_query)) {
        $gallery_images[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Gallery - Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-style.css">
    <style>
        .gallery-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .gallery-stats {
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
            border-top: 4px solid #9b59b6;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: #9b59b6;
            margin-bottom: 10px;
        }
        
        .stat-label {
            color: #7f8c8d;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .gallery-item {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        
        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        
        .gallery-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
        }
        
        .gallery-info {
            padding: 15px;
        }
        
        .gallery-title {
            font-weight: 600;
            color: #2c3e50;
            font-size: 16px;
            margin-bottom: 10px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .gallery-meta {
            font-size: 12px;
            color: #95a5a6;
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 15px;
        }
        
        .gallery-actions {
            display: flex;
            gap: 10px;
        }
        
        .gallery-btn {
            flex: 1;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 13px;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            transition: all 0.3s;
        }
        
        .btn-view {
            background: #3498db;
            color: white;
        }
        
        .btn-view:hover {
            background: #2980b9;
        }
        
        .btn-delete {
            background: #e74c3c;
            color: white;
        }
        
        .btn-delete:hover {
            background: #c0392b;
        }
        
        .empty-gallery {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .empty-gallery i {
            font-size: 70px;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        .empty-gallery h3 {
            color: #6c757d;
            margin-bottom: 15px;
            font-size: 22px;
        }
        
        .empty-gallery p {
            color: #7f8c8d;
            margin-bottom: 25px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }
        
        .view-mode-toggle {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .mode-btn {
            padding: 8px 15px;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        
        .mode-btn.active {
            background: #9b59b6;
            color: white;
            border-color: #9b59b6;
        }
        
        .mode-btn:hover:not(.active) {
            background: #e9ecef;
        }
        
        .table-view {
            display: none;
        }
        
        .gallery-table {
            width: 100%;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .gallery-table th {
            background: #f1f8ff;
            padding: 15px;
            text-align: left;
            color: #2c3e50;
            font-weight: 600;
        }
        
        .gallery-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        
        .gallery-table tr:hover {
            background: #f8f9fa;
        }
        
        .table-image {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
        }
        
        @media (max-width: 768px) {
            .gallery-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .gallery-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }
            
            .gallery-actions {
                flex-direction: column;
            }
            
            .gallery-btn {
                width: 100%;
            }
        }
        
        @media (max-width: 480px) {
            .gallery-grid {
                grid-template-columns: 1fr;
            }
            
            .gallery-image {
                height: 180px;
            }
            
            .view-mode-toggle {
                flex-direction: column;
            }
        }
        
        .lightbox {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }
        
        .lightbox img {
            max-width: 90%;
            max-height: 80%;
            border-radius: 8px;
            box-shadow: 0 0 30px rgba(0,0,0,0.5);
        }
        
        .lightbox-title {
            color: white;
            margin-top: 20px;
            font-size: 18px;
            text-align: center;
            padding: 0 20px;
        }
        
        .lightbox-close {
            position: absolute;
            top: 20px;
            right: 20px;
            color: white;
            font-size: 30px;
            cursor: pointer;
            background: rgba(0,0,0,0.5);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .image-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-label {
            color: #7f8c8d;
            font-weight: 500;
        }
        
        .info-value {
            color: #2c3e50;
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
                <li><a href="view-gallery.php" class="active"><i class="fas fa-photo-video"></i> <span>View Gallery</span></a></li>
                <li><a href="view-blogs.php"><i class="fas fa-newspaper"></i> <span>View Blogs</span></a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar -->
            <div class="topbar">
                <div class="page-title">
                    <i class="fas fa-images"></i> Image Gallery
                    <span style="font-size: 16px; color: #7f8c8d; margin-left: 10px;">
                        (<?php echo $gallery_count; ?> images)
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
            <?php if(isset($delete_message)) echo $delete_message; ?>
            
            <!-- Delete Confirmation -->
            <?php if(isset($_GET['confirm_delete'])): 
                $id = intval($_GET['confirm_delete']);
                $image = mysqli_fetch_assoc(mysqli_query($conn, "SELECT title FROM gallery WHERE id = $id"));
            ?>
                <div class="delete-confirm">
                    <div>
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Are you sure you want to delete this image?</strong>
                        <?php if($image['title']): ?>
                            <p style="margin-top: 5px;">Title: "<?php echo htmlspecialchars($image['title']); ?>"</p>
                        <?php endif; ?>
                        <p style="margin-top: 5px; font-size: 13px; color: #dc3545;">This will permanently remove the image from both the gallery and server!</p>
                    </div>
                    <div class="confirm-actions">
                        <a href="?delete=<?php echo $id; ?>" class="confirm-btn confirm-yes">
                            <i class="fas fa-trash"></i> Yes, Delete
                        </a>
                        <a href="view-gallery.php" class="confirm-btn confirm-no">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Gallery Stats -->
            <div class="gallery-stats">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $gallery_count; ?></div>
                    <div class="stat-label">Total Images</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $gallery_count; ?></div>
                    <div class="stat-label">Active Images</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">0</div>
                    <div class="stat-label">Featured</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">0</div>
                    <div class="stat-label">This Month</div>
                </div>
            </div>

            <!-- Gallery Header -->
            <div class="gallery-header">
                <div>
                    <a href="add-gallery.php" class="submit-btn" style="width: auto; padding: 10px 20px;">
                        <i class="fas fa-plus"></i> Add New Image
                    </a>
                </div>
                
                <div class="view-mode-toggle">
                    <button class="mode-btn active" data-mode="grid">
                        <i class="fas fa-th"></i> Grid View
                    </button>
                    <button class="mode-btn" data-mode="table">
                        <i class="fas fa-list"></i> List View
                    </button>
                </div>
            </div>

            <!-- Gallery Content -->
            <?php if($gallery_count > 0): ?>
                <!-- Grid View -->
                <div class="gallery-view" id="gridView">
                    <div class="gallery-grid">
                        <?php foreach($gallery_images as $image): 
                            $image_path = "../uploads/" . $image['image'];
                            $file_exists = file_exists($image_path);
                        ?>
                            <div class="gallery-item" data-id="<?php echo $image['id']; ?>">
                                <div class="gallery-image-container">
                                    <?php if($file_exists): ?>
                                        <img src="<?php echo $image_path; ?>" 
                                             alt="<?php echo htmlspecialchars($image['title']); ?>" 
                                             class="gallery-image"
                                             onclick="openLightbox('<?php echo $image_path; ?>', '<?php echo htmlspecialchars($image['title']); ?>')">
                                    <?php else: ?>
                                        <div style="width: 100%; height: 200px; background: #f8f9fa; display: flex; align-items: center; justify-content: center; color: #dc3545;">
                                            <i class="fas fa-exclamation-triangle"></i> Image not found
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="gallery-info">
                                    <div class="gallery-title">
                                        <?php echo $image['title'] ? htmlspecialchars($image['title']) : 'Untitled Image'; ?>
                                    </div>
                                    <div class="gallery-meta">
                                        <i class="fas fa-hashtag"></i> ID: <?php echo $image['id']; ?>
                                        <?php if($file_exists): ?>
                                            <span style="margin-left: 10px;">
                                                <i class="fas fa-check-circle" style="color: #28a745;"></i> File exists
                                            </span>
                                        <?php else: ?>
                                            <span style="margin-left: 10px;">
                                                <i class="fas fa-exclamation-circle" style="color: #dc3545;"></i> File missing
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="gallery-actions">
                                        <a href="#" class="gallery-btn btn-view" 
                                           onclick="openLightbox('<?php echo $image_path; ?>', '<?php echo htmlspecialchars($image['title']); ?>'); return false;">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="?confirm_delete=<?php echo $image['id']; ?>" class="gallery-btn btn-delete">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Table View -->
                <div class="table-view" id="tableView">
                    <table class="gallery-table">
                        <thead>
                            <tr>
                                <th style="width: 80px;">Image</th>
                                <th>Title</th>
                                <th style="width: 100px;">ID</th>
                                <th style="width: 120px;">Status</th>
                                <th style="width: 150px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($gallery_images as $image): 
                                $image_path = "../uploads/" . $image['image'];
                                $file_exists = file_exists($image_path);
                            ?>
                            <tr>
                                <td>
                                    <?php if($file_exists): ?>
                                        <img src="<?php echo $image_path; ?>" 
                                             alt="<?php echo htmlspecialchars($image['title']); ?>" 
                                             class="table-image"
                                             onclick="openLightbox('<?php echo $image_path; ?>', '<?php echo htmlspecialchars($image['title']); ?>')"
                                             style="cursor: pointer;">
                                    <?php else: ?>
                                        <div style="width: 80px; height: 60px; background: #f8f9fa; display: flex; align-items: center; justify-content: center; color: #dc3545; border-radius: 4px;">
                                            <i class="fas fa-exclamation-triangle"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div style="font-weight: 500; color: #2c3e50;">
                                        <?php echo $image['title'] ? htmlspecialchars($image['title']) : 'Untitled Image'; ?>
                                    </div>
                                </td>
                                <td>#<?php echo $image['id']; ?></td>
                                <td>
                                    <?php if($file_exists): ?>
                                        <span style="color: #28a745; font-size: 12px; background: #d4edda; padding: 3px 8px; border-radius: 12px;">
                                            <i class="fas fa-check-circle"></i> Active
                                        </span>
                                    <?php else: ?>
                                        <span style="color: #dc3545; font-size: 12px; background: #f8d7da; padding: 3px 8px; border-radius: 12px;">
                                            <i class="fas fa-exclamation-circle"></i> Missing
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 8px;">
                                        <a href="#" class="table-btn btn-view" 
                                           onclick="openLightbox('<?php echo $image_path; ?>', '<?php echo htmlspecialchars($image['title']); ?>'); return false;">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="?confirm_delete=<?php echo $image['id']; ?>" class="table-btn btn-delete">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
            <?php else: ?>
                <!-- Empty Gallery -->
                <div class="empty-gallery">
                    <i class="fas fa-images"></i>
                    <h3>No Images Found</h3>
                    <p>Your gallery is empty. Start by uploading images to showcase your work, projects, or portfolio.</p>
                    <a href="add-gallery.php" class="submit-btn" style="width: auto; padding: 12px 30px; display: inline-flex;">
                        <i class="fas fa-plus-circle"></i> Add Your First Image
                    </a>
                </div>
            <?php endif; ?>
            
            <!-- Lightbox -->
            <div class="lightbox" id="lightbox">
                <div class="lightbox-close" onclick="closeLightbox()">
                    <i class="fas fa-times"></i>
                </div>
                <img id="lightbox-img" src="" alt="">
                <div class="lightbox-title" id="lightbox-title"></div>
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
            
            // Initialize view mode toggle
            initializeViewMode();
            
            // Confirm delete with dialog
            const deleteLinks = document.querySelectorAll('a[href*="confirm_delete"]');
            deleteLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const imageTitle = this.closest('.gallery-item')?.querySelector('.gallery-title')?.textContent ||
                                     this.closest('tr')?.querySelector('td:nth-child(2)')?.textContent;
                    
                    if(confirm(`Are you sure you want to delete "${imageTitle}"?\nThis will permanently remove the image from both the gallery and server!`)) {
                        window.location.href = this.href;
                    }
                });
            });
        });
        
        // View Mode Toggle
        function initializeViewMode() {
            const gridView = document.getElementById('gridView');
            const tableView = document.getElementById('tableView');
            const modeBtns = document.querySelectorAll('.mode-btn');
            
            // Check if saved preference exists
            const savedView = localStorage.getItem('galleryViewMode') || 'grid';
            
            // Set initial view
            if(savedView === 'grid') {
                gridView.style.display = 'block';
                tableView.style.display = 'none';
                modeBtns[0].classList.add('active');
                modeBtns[1].classList.remove('active');
            } else {
                gridView.style.display = 'none';
                tableView.style.display = 'block';
                modeBtns[0].classList.remove('active');
                modeBtns[1].classList.add('active');
            }
            
            // Add click events
            modeBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const mode = this.getAttribute('data-mode');
                    
                    // Update button states
                    modeBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Update view
                    if(mode === 'grid') {
                        gridView.style.display = 'block';
                        tableView.style.display = 'none';
                    } else {
                        gridView.style.display = 'none';
                        tableView.style.display = 'block';
                    }
                    
                    // Save preference
                    localStorage.setItem('galleryViewMode', mode);
                });
            });
        }
        
        // Lightbox functions
        function openLightbox(imageSrc, title) {
            const lightbox = document.getElementById('lightbox');
            const lightboxImg = document.getElementById('lightbox-img');
            const lightboxTitle = document.getElementById('lightbox-title');
            
            // Check if image exists
            fetch(imageSrc)
                .then(response => {
                    if(response.ok) {
                        lightboxImg.src = imageSrc;
                        lightboxTitle.textContent = title || 'Untitled Image';
                    } else {
                        lightboxImg.src = 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300" viewBox="0 0 400 300"><rect width="400" height="300" fill="%23f8f9fa"/><text x="200" y="150" text-anchor="middle" font-family="Arial" font-size="16" fill="%23dc3545">Image not found</text></svg>';
                        lightboxTitle.textContent = 'Image file not found on server';
                    }
                })
                .catch(() => {
                    lightboxImg.src = 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300" viewBox="0 0 400 300"><rect width="400" height="300" fill="%23f8f9fa"/><text x="200" y="150" text-anchor="middle" font-family="Arial" font-size="16" fill="%23dc3545">Image not found</text></svg>';
                    lightboxTitle.textContent = 'Image file not found on server';
                });
            
            lightbox.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
        
        function closeLightbox() {
            const lightbox = document.getElementById('lightbox');
            lightbox.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
        
        // Close lightbox on ESC key
        document.addEventListener('keydown', function(e) {
            if(e.key === 'Escape') {
                closeLightbox();
            }
        });
        
        // Close lightbox when clicking outside image
        document.getElementById('lightbox')?.addEventListener('click', function(e) {
            if(e.target === this) {
                closeLightbox();
            }
        });
        
        // Quick keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + N to add new image
            if((e.ctrlKey || e.metaKey) && e.key === 'n') {
                e.preventDefault();
                window.location.href = 'add-gallery.php';
            }
            
            // G to switch to grid view
            if(e.key === 'g' && !e.ctrlKey && !e.metaKey) {
                e.preventDefault();
                document.querySelector('.mode-btn[data-mode="grid"]').click();
            }
            
            // L to switch to list view
            if(e.key === 'l' && !e.ctrlKey && !e.metaKey) {
                e.preventDefault();
                document.querySelector('.mode-btn[data-mode="table"]').click();
            }
        });
    </script>
</body>
</html>