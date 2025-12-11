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

// Handle form submission - Using the same approach as add-blog.php
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    
    // Handle image upload
    $image_name = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        
        if(in_array($file_extension, $allowed_extensions)) {
            $upload_dir = '../uploads/';
            if(!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            // Generate unique filename
            $new_filename = 'gallery_' . time() . '_' . uniqid() . '.' . $file_extension;
            $target_file = $upload_dir . $new_filename;
            
            if(move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $image_name = $new_filename;
            } else {
                $error_msg = "Failed to upload image.";
            }
        } else {
            $error_msg = "Invalid file type. Only JPG, JPEG, PNG, GIF, and WEBP are allowed.";
        }
    } else {
        // Check for specific upload errors
        if(isset($_FILES['image'])) {
            $upload_error = $_FILES['image']['error'];
            switch($upload_error) {
                case UPLOAD_ERR_INI_SIZE:
                case UPLOAD_ERR_FORM_SIZE:
                    $error_msg = "File is too large (max 5MB).";
                    break;
                case UPLOAD_ERR_PARTIAL:
                    $error_msg = "File was only partially uploaded.";
                    break;
                case UPLOAD_ERR_NO_FILE:
                    $error_msg = "No file was selected.";
                    break;
                default:
                    $error_msg = "Please select a valid image file.";
                    break;
            }
        } else {
            $error_msg = "Please select an image file.";
        }
    }
    
    // Insert into database if no errors
    if(empty($error_msg) && !empty($image_name)) {
        $query = "INSERT INTO gallery (title, image) VALUES ('$title', '$image_name')";
        
        if(mysqli_query($conn, $query)) {
            $success_msg = "Image added to gallery successfully!";
            // Clear form fields
            $_POST['title'] = '';
        } else {
            $error_msg = "Database Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Gallery - Admin Dashboard</title>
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
                <li><a href="add-course.php"><i class="fas fa-graduation-cap"></i> <span>Add Course</span></a></li>
                <li><a href="add-gallery.php" class="active"><i class="fas fa-images"></i> <span>Add Gallery</span></a></li>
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
                    <i class="fas fa-plus-circle"></i> Add Gallery Image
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
                
                <form method="POST" enctype="multipart/form-data" id="galleryForm">
                    <div class="form-group">
                        <label for="title"><i class="fas fa-heading"></i> Image Title</label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               class="form-control" 
                               placeholder="Enter image title (optional)" 
                               value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>">
                        <small style="color: #7f8c8d; display: block; margin-top: 5px;">
                            Optional title for the image
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <label for="image"><i class="fas fa-image"></i> Upload Image <span class="required">*</span></label>
                        <input type="file" 
                               id="image" 
                               name="image" 
                               class="form-control file-input" 
                               accept="image/*"
                               required>
                        <div class="image-preview" id="imagePreview">
                            <img id="previewImage" src="#" alt="Image Preview">
                        </div>
                        <small style="color: #7f8c8d; display: block; margin-top: 5px;">
                            JPG, PNG, GIF, WebP (Max 5MB)
                        </small>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-submit" name="submit">
                            <i class="fas fa-plus-circle"></i> Add to Gallery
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
        // Image preview functionality
        document.getElementById('image').addEventListener('change', function(event) {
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

        // Form validation
        document.getElementById('galleryForm').addEventListener('submit', function(e) {
            const fileInput = document.getElementById('image');
            const file = fileInput.files[0];
            
            if (!file) {
                e.preventDefault();
                alert('Please select an image file to upload.');
                return false;
            }
            
            // File size validation (5MB)
            const maxSize = 5 * 1024 * 1024;
            if (file.size > maxSize) {
                e.preventDefault();
                alert('File is too large. Maximum size is 5MB.');
                return false;
            }
            
            // File type validation
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            if (!allowedTypes.includes(file.type)) {
                e.preventDefault();
                alert('Only JPG, JPEG, PNG, GIF & WebP files are allowed.');
                return false;
            }
            
            return true;
        });

        // Form reset function
        function resetForm() {
            document.getElementById('imagePreview').style.display = 'none';
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Hide preview initially
            document.getElementById('imagePreview').style.display = 'none';
        });
    </script>
</body>
</html>