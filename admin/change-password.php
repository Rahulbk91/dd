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

// Handle password change
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    $username = $_SESSION['admin'];
    
    // Validate inputs
    if(empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error_msg = "All fields are required.";
    } elseif($new_password != $confirm_password) {
        $error_msg = "New passwords do not match.";
    } elseif(strlen($new_password) < 6) {
        $error_msg = "New password must be at least 6 characters.";
    } else {
        // Get current password hash from database
        $query = mysqli_query($conn, "SELECT password FROM admins WHERE username = '$username'");
        
        if(mysqli_num_rows($query) == 1) {
            $admin = mysqli_fetch_assoc($query);
            $hashed_password = $admin['password'];
            
            // Verify current password
            if(password_verify($current_password, $hashed_password)) {
                // Hash the new password
                $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                
                // Update password in database
                $update_query = "UPDATE admins SET password = '$new_hashed_password' WHERE username = '$username'";
                
                if(mysqli_query($conn, $update_query)) {
                    $success_msg = "Password changed successfully!";
                    
                    // Clear form fields
                    $_POST = array();
                } else {
                    $error_msg = "Error updating password: " . mysqli_error($conn);
                }
            } else {
                $error_msg = "Current password is incorrect.";
            }
        } else {
            $error_msg = "User not found.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - Admin Dashboard</title>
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
                <li><a href="add-gallery.php"><i class="fas fa-images"></i> <span>Add Gallery</span></a></li>
                <li><a href="add-blog.php"><i class="fas fa-blog"></i> <span>Add Blog</span></a></li>
                <li><a href="view-courses.php"><i class="fas fa-list"></i> <span>View Courses</span></a></li>
                <li><a href="view-gallery.php"><i class="fas fa-photo-video"></i> <span>View Gallery</span></a></li>
                <li><a href="view-blogs.php"><i class="fas fa-newspaper"></i> <span>View Blogs</span></a></li>
                <li><a href="change-password.php" class="active"><i class="fas fa-key"></i> <span>Change Password</span></a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar -->
            <div class="topbar">
                <div class="page-title">
                    <i class="fas fa-key"></i> Change Password
                </div>
                <div class="welcome-text">
                    Welcome, <strong><?php echo htmlspecialchars($_SESSION['admin']); ?></strong>
                </div>
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>

            <!-- Password Change Form -->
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

                <form method="POST" id="passwordForm">
                    <div class="form-group">
                        <label for="current_password"><i class="fas fa-lock"></i> Current Password</label>
                        <div class="input-group">
                            <input type="password" 
                                   id="current_password" 
                                   name="current_password" 
                                   class="form-control" 
                                   placeholder="Enter current password" 
                                   required>
                            <span class="show-password-btn" onclick="togglePassword('current_password')">
                                <i class="fas fa-eye"></i>
                            </span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="new_password"><i class="fas fa-key"></i> New Password</label>
                        <div class="input-group">
                            <input type="password" 
                                   id="new_password" 
                                   name="new_password" 
                                   class="form-control" 
                                   placeholder="Enter new password" 
                                   required>
                            <span class="show-password-btn" onclick="togglePassword('new_password')">
                                <i class="fas fa-eye"></i>
                            </span>
                        </div>
                        <small class="form-text">
                            <i class="fas fa-info-circle"></i> Password must be at least 6 characters
                        </small>
                        <div class="password-strength" id="passwordStrength" style="margin-top: 10px;">
                            <div class="strength-label">Strength: <span id="strengthText">None</span></div>
                            <div class="strength-bar">
                                <div id="strengthBar" class="strength-fill"></div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password"><i class="fas fa-key"></i> Confirm New Password</label>
                        <div class="input-group">
                            <input type="password" 
                                   id="confirm_password" 
                                   name="confirm_password" 
                                   class="form-control" 
                                   placeholder="Confirm new password" 
                                   required>
                            <span class="show-password-btn" onclick="togglePassword('confirm_password')">
                                <i class="fas fa-eye"></i>
                            </span>
                        </div>
                        <small class="form-text">
                            <i class="fas fa-info-circle"></i> Re-enter your new password
                        </small>
                        <div id="passwordMatch" style="margin-top: 5px;"></div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="change_password" class="btn-submit">
                            <i class="fas fa-save"></i> Change Password
                        </button>
                        <a href="dashboard.php" class="btn-cancel">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
                
                <div class="password-tips" style="margin-top: 30px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                    <h4><i class="fas fa-lightbulb"></i> Password Tips:</h4>
                    <ul style="margin: 10px 0 0 20px; color: #666;">
                        <li>Use at least 8 characters</li>
                        <li>Include uppercase and lowercase letters</li>
                        <li>Add numbers and special characters</li>
                        <li>Avoid common words and personal information</li>
                        <li>Don't reuse old passwords</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = field.nextElementSibling.querySelector('i');
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                field.type = 'password';
                icon.className = 'fas fa-eye';
            }
        }
        
        // Check password strength
        function checkPasswordStrength(password) {
            let strength = 0;
            
            if (password.length >= 8) strength++;
            if (password.length >= 12) strength++;
            if (/[a-z]/.test(password)) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/\d/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;
            
            return strength;
        }
        
        // Update password strength indicator
        function updatePasswordStrength() {
            const password = document.getElementById('new_password').value;
            const strength = checkPasswordStrength(password);
            const strengthBar = document.getElementById('strengthBar');
            const strengthText = document.getElementById('strengthText');
            
            let width = '0%';
            let color = '#e74c3c';
            let text = 'Very Weak';
            
            if (strength <= 2) {
                width = '25%';
                color = '#e74c3c';
                text = 'Weak';
            } else if (strength <= 4) {
                width = '50%';
                color = '#f39c12';
                text = 'Fair';
            } else if (strength <= 5) {
                width = '75%';
                color = '#3498db';
                text = 'Good';
            } else {
                width = '100%';
                color = '#2ecc71';
                text = 'Strong';
            }
            
            strengthBar.style.width = width;
            strengthBar.style.backgroundColor = color;
            strengthText.textContent = text;
            strengthText.style.color = color;
        }
        
        // Check if passwords match
        function checkPasswordMatch() {
            const password = document.getElementById('new_password').value;
            const confirm = document.getElementById('confirm_password').value;
            const matchDiv = document.getElementById('passwordMatch');
            
            if (confirm === '') {
                matchDiv.innerHTML = '';
                return;
            }
            
            if (password === confirm) {
                matchDiv.innerHTML = '<span style="color:#2ecc71;"><i class="fas fa-check-circle"></i> Passwords match</span>';
            } else {
                matchDiv.innerHTML = '<span style="color:#e74c3c;"><i class="fas fa-times-circle"></i> Passwords do not match</span>';
            }
        }
        
        // Form validation
        document.getElementById('passwordForm').addEventListener('submit', function(e) {
            const current = document.getElementById('current_password').value;
            const newPass = document.getElementById('new_password').value;
            const confirm = document.getElementById('confirm_password').value;
            
            if (!current || !newPass || !confirm) {
                e.preventDefault();
                alert('Please fill in all fields.');
                return false;
            }
            
            if (newPass !== confirm) {
                e.preventDefault();
                alert('New passwords do not match.');
                return false;
            }
            
            if (newPass.length < 6) {
                e.preventDefault();
                alert('New password must be at least 6 characters.');
                return false;
            }
            
            return true;
        });
        
        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            const newPasswordField = document.getElementById('new_password');
            const confirmPasswordField = document.getElementById('confirm_password');
            
            newPasswordField.addEventListener('input', updatePasswordStrength);
            newPasswordField.addEventListener('input', checkPasswordMatch);
            confirmPasswordField.addEventListener('input', checkPasswordMatch);
            
            // Initialize
            updatePasswordStrength();
        });
    </script>
    
    <style>
        /* Additional styles for password page */
        .password-strength {
            margin-top: 10px;
        }
        
        .strength-label {
            margin-bottom: 5px;
            font-size: 14px;
            color: #666;
        }
        
        .strength-bar {
            width: 100%;
            height: 6px;
            background: #eee;
            border-radius: 3px;
            overflow: hidden;
        }
        
        .strength-fill {
            height: 100%;
            width: 0%;
            transition: width 0.3s, background-color 0.3s;
            border-radius: 3px;
        }
        
        .show-password-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
        }
        
        .show-password-btn:hover {
            color: #3498db;
        }
        
        .input-group {
            position: relative;
        }
        
        .btn-cancel {
            display: inline-block;
            padding: 10px 20px;
            background: #95a5a6;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-left: 10px;
            transition: background 0.3s;
        }
        
        .btn-cancel:hover {
            background: #7f8c8d;
        }
        
        .password-tips h4 {
            margin-bottom: 10px;
            color: #2c3e50;
        }
    </style>
</body>
</html>