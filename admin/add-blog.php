<?php
session_start();
include('../config.php');

// Check if user is logged in
if(!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

$success_msg = '';
$error_msg = '';

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $excerpt = mysqli_real_escape_string($conn, $_POST['excerpt']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $author = $_SESSION['admin'];
    
    // Handle image upload
    $image_path = '';
    if(isset($_FILES['blog_image']) && $_FILES['blog_image']['error'] == 0) {
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $file_extension = strtolower(pathinfo($_FILES['blog_image']['name'], PATHINFO_EXTENSION));
        
        if(in_array($file_extension, $allowed_extensions)) {
            $upload_dir = '../uploads/blogs/';
            if(!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            // Generate unique filename
            $new_filename = 'blog_' . time() . '_' . uniqid() . '.' . $file_extension;
            $target_file = $upload_dir . $new_filename;
            
            if(move_uploaded_file($_FILES['blog_image']['tmp_name'], $target_file)) {
                $image_path = 'uploads/blogs/' . $new_filename;
            } else {
                $error_msg = "Failed to upload image.";
            }
        } else {
            $error_msg = "Invalid file type. Only JPG, JPEG, PNG, GIF, and WEBP are allowed.";
        }
    }
    
    // Insert into database WITHOUT slug column
    $query = "INSERT INTO blogs (title, content, excerpt, image_path, author, status) 
              VALUES ('$title', '$content', '$excerpt', '$image_path', '$author', '$status')";
    
    if(mysqli_query($conn, $query)) {
        $success_msg = "Blog post added successfully!";
        // Clear form fields
        $_POST = array();
    } else {
        $error_msg = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Blog - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
    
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
                <li><a href="add-course.php"><i class="fas fa-graduation-cap"></i> <span>Add Course</span></a></li>
                <li><a href="add-gallery.php"><i class="fas fa-images"></i> <span>Add Gallery</span></a></li>
                <li><a href="add-blog.php" class="active"><i class="fas fa-blog"></i> <span>Add Blog</span></a></li>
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
                    <i class="fas fa-plus-circle"></i> Add New Blog Post
                </div>
                <div>
                    <a href="dashboard.php" class="back-btn">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                    <a href="logout.php" class="logout-btn" style="margin-left: 10px;">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>

            <!-- Form Container -->
            <div class="form-container">
                <?php if($success_msg): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo $success_msg; ?>
                    </div>
                <?php endif; ?>
                
                <?php if($error_msg): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error_msg; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="title"><i class="fas fa-heading"></i> Blog Title</label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               class="form-control" 
                               placeholder="Enter blog post title" 
                               value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>"
                               required>
                        <div class="char-count" id="title-count">0/150 characters</div>
                    </div>

                    <div class="form-group">
                        <label for="excerpt"><i class="fas fa-align-left"></i> Excerpt (Short Description)</label>
                        <textarea id="excerpt" 
                                  name="excerpt" 
                                  class="form-control" 
                                  placeholder="Enter a short description (displayed on blog listing)" 
                                  rows="3"><?php echo isset($_POST['excerpt']) ? htmlspecialchars($_POST['excerpt']) : ''; ?></textarea>
                        <div class="char-count" id="excerpt-count">0/250 characters</div>
                    </div>

                    <div class="form-group">
                        <label for="content"><i class="fas fa-edit"></i> Content</label>
                        <textarea id="content" 
                                  name="content" 
                                  class="form-control" 
                                  placeholder="Write your blog post content here..." 
                                  rows="15"><?php echo isset($_POST['content']) ? htmlspecialchars($_POST['content']) : ''; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="blog_image"><i class="fas fa-image"></i> Featured Image</label>
                        <input type="file" 
                               id="blog_image" 
                               name="blog_image" 
                               class="form-control file-input" 
                               accept="image/*">
                        <div class="image-preview" id="imagePreview">
                            <img id="previewImage" src="#" alt="Image Preview">
                        </div>
                        <small style="color: #7f8c8d; display: block; margin-top: 5px;">
                            Recommended size: 1200x630 pixels. Max file size: 2MB.
                        </small>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-toggle-on"></i> Status</label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="status" value="published" checked>
                                <span>Published</span>
                                <span class="status-badge published">Live</span>
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="status" value="draft">
                                <span>Draft</span>
                                <span class="status-badge draft">Hidden</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-paper-plane"></i> Publish Blog Post
                        </button>
                        <button type="reset" class="btn-reset" onclick="resetForm()">
                            <i class="fas fa-redo"></i> Reset Form
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Initialize CKEditor for content field
        CKEDITOR.replace('content', {
            toolbar: [
                { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike'] },
                { name: 'paragraph', items: ['NumberedList', 'BulletedList', 'Blockquote'] },
                { name: 'links', items: ['Link', 'Unlink'] },
                { name: 'insert', items: ['Image', 'Table', 'HorizontalRule'] },
                { name: 'styles', items: ['Styles', 'Format'] },
                { name: 'tools', items: ['Maximize'] },
                '/',
                { name: 'document', items: ['Source'] }
            ],
            height: 400
        });

        // Image preview functionality
        document.getElementById('blog_image').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('previewImage');
            const previewContainer = document.getElementById('imagePreview');
            
            if (file) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.style.display = 'block';
                }
                
                reader.readAsDataURL(file);
            } else {
                previewContainer.style.display = 'none';
            }
        });

        // Character counters
        document.getElementById('title').addEventListener('input', function() {
            const count = this.value.length;
            document.getElementById('title-count').textContent = `${count}/150 characters`;
        });

        document.getElementById('excerpt').addEventListener('input', function() {
            const count = this.value.length;
            document.getElementById('excerpt-count').textContent = `${count}/250 characters`;
        });

        // Form reset function
        function resetForm() {
            document.getElementById('imagePreview').style.display = 'none';
            document.getElementById('title-count').textContent = '0/150 characters';
            document.getElementById('excerpt-count').textContent = '0/250 characters';
            CKEDITOR.instances.content.setData('');
        }

        // Initialize character counts on page load
        document.addEventListener('DOMContentLoaded', function() {
            const titleField = document.getElementById('title');
            const excerptField = document.getElementById('excerpt');
            
            document.getElementById('title-count').textContent = 
                `${titleField.value.length}/150 characters`;
            document.getElementById('excerpt-count').textContent = 
                `${excerptField.value.length}/250 characters`;
        });
    </script>
</body>
</html>