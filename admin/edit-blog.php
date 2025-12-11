<?php
session_start();
include('../config.php');
if(!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

$blog_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$blog = null;
$success_message = '';
$error_message = '';

// Fetch blog data
if($blog_id > 0) {
    $result = mysqli_query($conn, "SELECT * FROM blogs WHERE id = $blog_id");
    if(mysqli_num_rows($result) > 0) {
        $blog = mysqli_fetch_assoc($result);
    } else {
        $error_message = "<div class='error-message'><i class='fas fa-exclamation-circle'></i> Blog post not found!</div>";
    }
} else {
    header("Location: view-blogs.php");
    exit();
}

// Handle form submission
if(isset($_POST['submit']) && $blog) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $excerpt = mysqli_real_escape_string($conn, $_POST['excerpt']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    // Handle image upload
    $image_path = $blog['image_path']; // Keep existing image by default
    
    if(isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] == 0) {
        $image = $_FILES['featured_image'];
        $target_dir = "../uploads/blogs/";
        
        // Create directory if it doesn't exist
        if(!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        
        $imageFileType = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
        $new_filename = 'blog_' . time() . '_' . uniqid() . '.' . $imageFileType;
        $target_file = $target_dir . $new_filename;
        
        // Check if image file is valid
        $check = getimagesize($image["tmp_name"]);
        if($check !== false) {
            // Allow certain file formats
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if(in_array($imageFileType, $allowed_types)) {
                if(move_uploaded_file($image["tmp_name"], $target_file)) {
                    // Delete old image if exists and not default
                    if(!empty($blog['image_path']) && file_exists("../" . $blog['image_path'])) {
                        unlink("../" . $blog['image_path']);
                    }
                    $image_path = "uploads/blogs/" . $new_filename;
                }
            }
        }
    }
    
    $update_query = "UPDATE blogs SET 
                     title = '$title', 
                     content = '$content', 
                     excerpt = '$excerpt', 
                     author = '$author', 
                     status = '$status', 
                     image_path = '$image_path', 
                     updated_at = NOW() 
                     WHERE id = $blog_id";
    
    if(mysqli_query($conn, $update_query)) {
        $success_message = "<div class='success-message'><i class='fas fa-check-circle'></i> Blog post updated successfully!</div>";
        // Refresh blog data
        $result = mysqli_query($conn, "SELECT * FROM blogs WHERE id = $blog_id");
        $blog = mysqli_fetch_assoc($result);
    } else {
        $error_message = "<div class='error-message'><i class='fas fa-exclamation-circle'></i> Error updating blog: " . mysqli_error($conn) . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Blog - Admin Dashboard</title>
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
        
        .blog-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .blog-info {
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
        
        .current-image {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            margin-top: 20px;
            border: 2px dashed #dee2e6;
        }
        
        .current-image img {
            max-width: 100%;
            max-height: 200px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        
        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            flex-wrap: wrap;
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
            background: #2ecc71;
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
            background: #27ae60;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .btn-preview {
            background: #3498db;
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
        
        .btn-preview:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            display: inline-block;
        }
        
        .status-published {
            background: #d4edda;
            color: #155724;
        }
        
        .status-draft {
            background: #fff3cd;
            color: #856404;
        }
        
        .editor-toolbar {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px 5px 0 0;
            border: 1px solid #dee2e6;
            border-bottom: none;
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }
        
        .editor-btn {
            padding: 8px 12px;
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .editor-btn:hover {
            background: #e9ecef;
            border-color: #3498db;
        }
        
        .char-count {
            font-size: 12px;
            color: #7f8c8d;
            text-align: right;
            margin-top: 5px;
        }
        
        @media (max-width: 768px) {
            .blog-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .btn-cancel, .btn-update, .btn-preview {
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
                    <i class="fas fa-edit"></i> Edit Blog Post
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
            <a href="view-blogs.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Blogs
            </a>

            <!-- Messages -->
            <?php 
            if(isset($success_message)) echo $success_message;
            if(isset($error_message)) echo $error_message;
            
            if(!$blog && !$error_message): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> Invalid blog ID!
                </div>
            <?php endif; ?>

            <?php if($blog): ?>
            <!-- Blog Information -->
            <div class="blog-info">
                <h3 style="color: #2c3e50; margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-info-circle"></i> Blog Information
                </h3>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Blog ID</div>
                        <div class="info-value">#<?php echo $blog['id']; ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Current Status</div>
                        <div class="info-value">
                            <span class="status-badge status-<?php echo $blog['status']; ?>">
                                <?php echo ucfirst($blog['status']); ?>
                            </span>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Created</div>
                        <div class="info-value"><?php echo date('M j, Y', strtotime($blog['created_at'])); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Last Updated</div>
                        <div class="info-value"><?php echo date('M j, Y', strtotime($blog['updated_at'])); ?></div>
                    </div>
                </div>
            </div>

            <!-- Form Container -->
            <div class="form-container">
                <form method="POST" enctype="multipart/form-data" id="blogForm">
                    <div class="form-group">
                        <label for="title">Blog Title *</label>
                        <input type="text" id="title" name="title" class="form-control" 
                               value="<?php echo htmlspecialchars($blog['title']); ?>" 
                               placeholder="Enter blog title" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="excerpt">Short Excerpt *</label>
                        <textarea id="excerpt" name="excerpt" class="form-control" 
                                  placeholder="Write a brief excerpt (150-200 characters)..." 
                                  rows="3" maxlength="200" oninput="updateCharCount('excerpt', 'excerptCount', 200)"><?php echo htmlspecialchars($blog['excerpt']); ?></textarea>
                        <div class="char-count">
                            <span id="excerptCount"><?php echo strlen($blog['excerpt']); ?></span>/200 characters
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="content">Blog Content *</label>
                        <div class="editor-toolbar">
                            <button type="button" class="editor-btn" onclick="formatText('bold')">
                                <i class="fas fa-bold"></i> Bold
                            </button>
                            <button type="button" class="editor-btn" onclick="formatText('italic')">
                                <i class="fas fa-italic"></i> Italic
                            </button>
                            <button type="button" class="editor-btn" onclick="formatText('link')">
                                <i class="fas fa-link"></i> Link
                            </button>
                            <button type="button" class="editor-btn" onclick="formatText('list')">
                                <i class="fas fa-list"></i> List
                            </button>
                            <button type="button" class="editor-btn" onclick="formatText('heading')">
                                <i class="fas fa-heading"></i> Heading
                            </button>
                        </div>
                        <textarea id="content" name="content" class="form-control" 
                                  placeholder="Write your blog content here..." 
                                  rows="15" oninput="updateCharCount('content', 'contentCount', 5000)"><?php echo htmlspecialchars($blog['content']); ?></textarea>
                        <div class="char-count">
                            <span id="contentCount"><?php echo strlen($blog['content']); ?></span>/5000 characters
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="author">Author Name *</label>
                        <input type="text" id="author" name="author" class="form-control" 
                               value="<?php echo htmlspecialchars($blog['author']); ?>" 
                               placeholder="Enter author name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status *</label>
                        <select id="status" name="status" class="form-control" required>
                            <option value="draft" <?php echo $blog['status'] == 'draft' ? 'selected' : ''; ?>>Draft</option>
                            <option value="published" <?php echo $blog['status'] == 'published' ? 'selected' : ''; ?>>Published</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="featured_image">Featured Image</label>
                        <div class="file-upload" onclick="document.getElementById('imageInput').click()">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Click to upload new featured image</p>
                            <p style="font-size: 13px; color: #6c757d; margin-top: 5px;">
                                JPG, PNG, GIF, WebP (Max 5MB)
                            </p>
                            <input type="file" id="imageInput" name="featured_image" style="display: none;" 
                                   accept=".jpg,.jpeg,.png,.gif,.webp" onchange="previewImage()">
                        </div>
                        <span class="file-name" id="fileName">No new file selected</span>
                        
                        <!-- Image Preview -->
                        <div id="preview" style="margin-top: 20px; text-align: center; display: none;">
                            <img id="previewImg" src="#" alt="Preview" style="max-width: 300px; max-height: 200px; border-radius: 8px;">
                        </div>
                        
                        <!-- Current Image -->
                        <?php if(!empty($blog['image_path']) && file_exists("../" . $blog['image_path'])): ?>
                        <div class="current-image">
                            <p style="margin-bottom: 10px; color: #7f8c8d; font-size: 14px;">
                                <i class="fas fa-image"></i> Current Featured Image
                            </p>
                            <img src="../<?php echo $blog['image_path']; ?>" alt="Current Featured Image">
                            <p style="margin-top: 10px; color: #95a5a6; font-size: 12px;">
                                Keep this image unless you upload a new one
                            </p>
                        </div>
                        <?php else: ?>
                        <div class="current-image">
                            <p style="color: #f39c12; margin-bottom: 10px;">
                                <i class="fas fa-exclamation-triangle"></i> No featured image set
                            </p>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="form-actions">
                        <a href="view-blogs.php" class="btn-cancel">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <a href="preview-blog.php?id=<?php echo $blog['id']; ?>" target="_blank" class="btn-preview">
                            <i class="fas fa-eye"></i> Preview
                        </a>
                        <button type="submit" name="submit" class="btn-update">
                            <i class="fas fa-save"></i> Update Blog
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
            
            // Initialize character counters
            updateCharCount('excerpt', 'excerptCount', 200);
            updateCharCount('content', 'contentCount', 5000);
        });
        
        // Update character count
        function updateCharCount(textareaId, counterId, maxLength) {
            const textarea = document.getElementById(textareaId);
            const counter = document.getElementById(counterId);
            
            if(textarea && counter) {
                const length = textarea.value.length;
                counter.textContent = length;
                
                // Change color if near/over limit
                if(length > maxLength * 0.9) {
                    counter.style.color = length > maxLength ? '#dc3545' : '#f39c12';
                } else {
                    counter.style.color = '#7f8c8d';
                }
            }
        }
        
        // Image preview
        function previewImage() {
            const preview = document.getElementById('preview');
            const previewImg = document.getElementById('previewImg');
            const fileName = document.getElementById('fileName');
            const file = document.getElementById('imageInput').files[0];
            
            if (file) {
                // Show file name
                fileName.textContent = file.name;
                fileName.style.color = '#28a745';
                
                // Preview image
                const reader = new FileReader();
                reader.onloadend = function() {
                    previewImg.src = reader.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        }
        
        // Text formatting functions for simple editor
        function formatText(command) {
            const textarea = document.getElementById('content');
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const selectedText = textarea.value.substring(start, end);
            let formattedText = '';
            
            switch(command) {
                case 'bold':
                    formattedText = '**' + selectedText + '**';
                    break;
                case 'italic':
                    formattedText = '*' + selectedText + '*';
                    break;
                case 'link':
                    const url = prompt('Enter URL:', 'https://');
                    if(url) {
                        formattedText = '[' + selectedText + '](' + url + ')';
                    } else {
                        return;
                    }
                    break;
                case 'list':
                    formattedText = '- ' + selectedText.replace(/\n/g, '\n- ');
                    break;
                case 'heading':
                    formattedText = '# ' + selectedText;
                    break;
            }
            
            // Replace selected text with formatted text
            textarea.value = textarea.value.substring(0, start) + formattedText + textarea.value.substring(end);
            
            // Update character count
            updateCharCount('content', 'contentCount', 5000);
        }
        
        // Form validation
        document.getElementById('blogForm')?.addEventListener('submit', function(e) {
            const title = document.getElementById('title').value.trim();
            const excerpt = document.getElementById('excerpt').value.trim();
            const content = document.getElementById('content').value.trim();
            const author = document.getElementById('author').value.trim();
            
            if(!title) {
                e.preventDefault();
                alert('Please enter a blog title');
                document.getElementById('title').focus();
                return false;
            }
            
            if(!excerpt) {
                e.preventDefault();
                alert('Please enter a blog excerpt');
                document.getElementById('excerpt').focus();
                return false;
            }
            
            if(!content) {
                e.preventDefault();
                alert('Please enter blog content');
                document.getElementById('content').focus();
                return false;
            }
            
            if(!author) {
                e.preventDefault();
                alert('Please enter author name');
                document.getElementById('author').focus();
                return false;
            }
            
            // Check excerpt length
            if(excerpt.length > 200) {
                e.preventDefault();
                alert('Excerpt must be 200 characters or less');
                document.getElementById('excerpt').focus();
                return false;
            }
            
            // Optional: Confirm before updating
            if(!confirm('Are you sure you want to update this blog post?')) {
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
            
            // Ctrl/Cmd + P to preview
            if((e.ctrlKey || e.metaKey) && e.key === 'p') {
                e.preventDefault();
                window.open(`preview-blog.php?id=<?php echo $blog_id; ?>`, '_blank');
            }
            
            // Escape to cancel/go back
            if(e.key === 'Escape') {
                window.location.href = 'view-blogs.php';
            }
        });
    </script>
</body>
</html>