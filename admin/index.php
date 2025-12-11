<?php
session_start();
include('../config.php');

// Clear any existing session if coming from logout
if(isset($_GET['logout']) || isset($_GET['clearcache'])) {
    session_unset();
    session_destroy();
    session_start(); // Start fresh session
}

// Clear browser cache headers when accessing login page
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Create admin table if not exists (run only once)
$create_table = "CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    reset_token VARCHAR(100),
    token_expiry DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

mysqli_query($conn, $create_table);

// Check if default admin exists, if not create one
$check_admin = mysqli_query($conn, "SELECT * FROM admins WHERE username='admin'");
if(mysqli_num_rows($check_admin) == 0) {
    // Create default admin with hashed password
    $default_password = password_hash('12345', PASSWORD_DEFAULT);
    $insert_admin = "INSERT INTO admins (username, password, email) VALUES ('admin', '$default_password', 'skyinfotech252@gmail.com')";
    mysqli_query($conn, $insert_admin);
}

// Handle login
if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    
    // Get user from database
    $qry = mysqli_query($conn, "SELECT * FROM admins WHERE username='$username'");
    
    if (!$qry) {
        $error = "Database error: " . mysqli_error($conn);
    } elseif(mysqli_num_rows($qry) > 0){
        $admin = mysqli_fetch_assoc($qry);
        $hashed_password = $admin['password'];
        
        // Verify the password using password_verify()
        if (password_verify($password, $hashed_password)) {
            $_SESSION['admin'] = $username;
            $_SESSION['login_time'] = time();
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password";
        }
    } else {
        $error = "Invalid username";
    }
}

// Handle forgot password request
if(isset($_POST['forgot_password'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    $qry = mysqli_query($conn, "SELECT * FROM admins WHERE email='$email'");
    
    if (!$qry) {
        $error = "Database error: " . mysqli_error($conn);
    } elseif(mysqli_num_rows($qry) > 0){
        $admin = mysqli_fetch_assoc($qry);
        
        // Generate reset token
        $token = bin2hex(random_bytes(50));
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        // Store token in database
        $update_qry = "UPDATE admins SET reset_token='$token', token_expiry='$expiry' WHERE email='$email'";
        if(mysqli_query($conn, $update_qry)) {
            // Send email (in production, use PHPMailer or similar)
            $reset_link = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/reset-password.php?token=$token";
            
            $to = $email;
            $subject = "Password Reset - SkyInfotech Admin";
            $message = "Hello,\n\n";
            $message .= "You requested a password reset for your SkyInfotech Admin account.\n\n";
            $message .= "Click the link below to reset your password:\n";
            $message .= $reset_link . "\n\n";
            $message .= "This link will expire in 1 hour.\n\n";
            $message .= "If you didn't request this, please ignore this email.\n";
            
            $headers = "From: no-reply@skyinfotech.com\r\n";
            $headers .= "Reply-To: skyinfotech252@gmail.com\r\n";
            
            // In production, use proper email sending
            // mail($to, $subject, $message, $headers);
            
            // For demo, we'll show the link
            $success = "Password reset link has been sent to your email.";
            $demo_link = "<div style='background:#f8f9fa; padding:10px; margin:10px 0; border-radius:5px;'>
                            <strong>Demo Link:</strong><br>
                            <a href='reset-password.php?token=$token' style='color:#3498db;'>$reset_link</a>
                          </div>";
        } else {
            $error = "Error updating reset token: " . mysqli_error($conn);
        }
    } else {
        $error = "Email not found in our system";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - SkyInfotech</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="index.css" type="text/css">
    <style>
        /* Add pre-filled credentials hint */
        .credentials-hint {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            margin: 15px 0;
            text-align: center;
            font-size: 14px;
            color: #666;
            border-left: 3px solid #4CAF50;
        }
        
        .credentials-hint strong {
            color: #333;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h2><i class="fas fa-user-shield"></i> SkyInfotech <span class="logo">Admin</span></h2>
            <p>Secure access to your administration panel</p>
        </div>

        <!-- Show default credentials if no admin exists yet -->
        <?php
        $check = mysqli_query($conn, "SELECT * FROM admins WHERE username='admin'");
        if(mysqli_num_rows($check) == 0) {
            echo '<div class="credentials-hint">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Default credentials will be created:</strong> admin / 12345
                  </div>';
        }
        ?>

        <!-- Tabs for Login/Forgot Password -->
        <div class="tabs">
            <div class="tab active" onclick="showTab('login')">Login</div>
            <div class="tab" onclick="showTab('forgot')">Forgot Password</div>
        </div>

        <!-- Login Form -->
       
                <div id="login-form" class="form-container active">
                    <?php if(isset($error) && isset($_POST['login'])): ?>
                        <div class="alert alert-error">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <?php if(isset($_GET['logout'])): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> You have been successfully logged out.
                        </div>
                    <?php endif; ?>

                    <form method="POST" autocomplete="off" id="loginForm">
                        <!-- Fake fields to trick browser autofill -->
                        <input style="display:none" type="text" name="fakeusernameremembered"/>
                        <input style="display:none" type="password" name="fakepasswordremembered"/>
                        
                        <div class="form-group">
                            <div class="input-group">
                                <i class="fas fa-user"></i>
                                <input type="text" name="username" id="username" 
                                    placeholder="Username" required 
                                    autocomplete="new-username"
                                    value="<?php echo isset($_GET['logout']) ? '' : ''; ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="input-group">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="password" id="loginPassword" 
                                    placeholder="Password" required 
                                    autocomplete="new-password"
                                    value="">
                                <span class="show-password-btn" onclick="togglePassword()">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>
                            <div class="password-strength">
                                <div class="strength-bar" id="loginStrength"></div>
                            </div>
                        </div>

                        <button type="submit" name="login" class="btn">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </button>
                    </form>

                    <div class="form-footer">
                        <a href="javascript:void(0)" onclick="showTab('forgot')">
                            <i class="fas fa-key"></i> Forgot your password?
                        </a>
                    </div>
                </div>

        <!-- Forgot Password Form -->
        <div id="forgot-form" class="form-container">
            <?php if(isset($success)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
                
                <?php if(isset($demo_link)): ?>
                    <?php echo $demo_link; ?>
                <?php endif; ?>
                
                <a href="javascript:void(0)" onclick="showTab('login')" class="back-to-login">
                    <i class="fas fa-arrow-left"></i> Back to Login
                </a>
            <?php else: ?>
                <?php if(isset($error) && isset($_POST['forgot_password'])): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <p style="color: #666; margin-bottom: 20px; text-align: center;">
                    Enter your email address and we'll send you a link to reset your password.
                </p>

                <form method="POST">
                    <div class="form-group">
                        <div class="input-group">
                            <i class="fas fa-envelope"></i>
                            <input type="email" name="email" placeholder="Enter your email address" required value="skyinfotech252@gmail.com">
                        </div>
                    </div>

                    <button type="submit" name="forgot_password" class="btn">
                        <i class="fas fa-paper-plane"></i> Send Reset Link
                    </button>
                </form>

                <div class="form-footer">
                    <a href="javascript:void(0)" onclick="showTab('login')">
                        <i class="fas fa-arrow-left"></i> Back to Login
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

               <script>
// ========== MAIN FUNCTIONS ==========

// Tab switching functionality
function showTab(tabName) {
    // Update active tab
    const tabs = document.querySelectorAll('.tab');
    tabs.forEach(tab => tab.classList.remove('active'));
    
    const activeTab = tabName === 'login' 
        ? document.querySelector('.tab:nth-child(1)') 
        : document.querySelector('.tab:nth-child(2)');
    activeTab.classList.add('active');
    
    // Update active form
    const forms = document.querySelectorAll('.form-container');
    forms.forEach(form => form.classList.remove('active'));
    document.getElementById(tabName + '-form').classList.add('active');
    
    // Clear form cache when switching to login tab
    if(tabName === 'login') {
        clearFormCache();
        setTimeout(() => document.getElementById('username')?.focus(), 300);
    }
}

// Toggle password visibility - FIXED FUNCTION
function togglePassword() {
    const passwordField = document.getElementById('loginPassword');
    if (!passwordField) return;
    
    // Find the eye icon within the same input group
    const inputGroup = passwordField.closest('.input-group');
    if (!inputGroup) return;
    
    const eyeIcon = inputGroup.querySelector('.show-password-btn i');
    if (!eyeIcon) return;
    
    if(passwordField.type === 'password') {
        passwordField.type = 'text';
        eyeIcon.className = 'fas fa-eye-slash';
        eyeIcon.title = 'Hide password';
    } else {
        passwordField.type = 'password';
        eyeIcon.className = 'fas fa-eye';
        eyeIcon.title = 'Show password';
    }
    
    // Keep focus on password field
    passwordField.focus();
}

// Clear form cache
function clearFormCache() {
    const form = document.getElementById('loginForm');
    if(form) form.reset();
    
    const usernameField = document.getElementById('username');
    const passwordField = document.getElementById('loginPassword');
    
    if(usernameField) usernameField.value = '';
    if(passwordField) {
        passwordField.value = '';
        passwordField.type = 'password'; // Ensure it's password type
        updatePasswordStrength(''); // Reset strength indicator
        
        // Reset eye icon to show state
        const inputGroup = passwordField.closest('.input-group');
        if (inputGroup) {
            const eyeIcon = inputGroup.querySelector('.show-password-btn i');
            if (eyeIcon) {
                eyeIcon.className = 'fas fa-eye';
                eyeIcon.title = 'Show password';
            }
        }
    }
}

// Update password strength indicator
function updatePasswordStrength(password) {
    const strengthBar = document.getElementById('loginStrength');
    if(!strengthBar) return;
    
    let strength = 0;
    
    // Check password criteria
    if(password.length >= 6) strength++;
    if(/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
    if(/\d/.test(password)) strength++;
    if(/[^a-zA-Z\d]/.test(password)) strength++;
    
    // Update strength bar
    strengthBar.className = 'strength-bar';
    if(strength <= 1) {
        strengthBar.classList.add('weak');
        strengthBar.style.width = '25%';
    } else if(strength <= 3) {
        strengthBar.classList.add('medium');
        strengthBar.style.width = '66%';
    } else {
        strengthBar.classList.add('strong');
        strengthBar.style.width = '100%';
    }
}

// Check if logout message already exists
function logoutMessageExists() {
    const loginForm = document.getElementById('login-form');
    if(!loginForm) return false;
    
    const existingMessage = loginForm.querySelector('.alert-success');
    return existingMessage !== null;
}

// Show logout success message (single instance)
function showLogoutMessage() {
    const urlParams = new URLSearchParams(window.location.search);
    if(!urlParams.has('logout')) return;
    
    // Check if message already exists to prevent duplicates
    if(logoutMessageExists()) return;
    
    // Create and show success message
    const successDiv = document.createElement('div');
    successDiv.className = 'alert alert-success';
    successDiv.innerHTML = '<i class="fas fa-check-circle"></i> You have been successfully logged out.';
    successDiv.style.animation = 'fadeIn 0.5s ease-out';
    
    const loginForm = document.getElementById('login-form');
    if(loginForm) {
        loginForm.insertBefore(successDiv, loginForm.firstChild);
    }
    
    // Remove logout parameter from URL
    setTimeout(() => {
        if(window.history.replaceState) {
            const newUrl = window.location.pathname;
            window.history.replaceState({}, document.title, newUrl);
        }
        
        // Fade out message after 3 seconds
        setTimeout(() => {
            if(successDiv.parentNode) {
                successDiv.style.opacity = '0';
                successDiv.style.transition = 'opacity 0.5s ease';
                setTimeout(() => {
                    if(successDiv.parentNode) {
                        successDiv.parentNode.removeChild(successDiv);
                    }
                }, 500);
            }
        }, 3000);
    }, 100);
}

// ========== EVENT HANDLERS ==========

// Handle password input for strength indicator
function handlePasswordInput(e) {
    updatePasswordStrength(e.target.value);
}

// Handle form submission
function handleFormSubmit(e) {
    // Additional safety: clear password field on submit
    setTimeout(() => {
        const passwordField = document.getElementById('loginPassword');
        if(passwordField) passwordField.value = '';
    }, 100);
}

// Handle page load and cache clearing
function initializePage() {
    // Clear form cache on load
    clearFormCache();
    
    // Clear again after delay for browser autofill
    setTimeout(clearFormCache, 300);
    
    // Auto-focus username field
    const usernameField = document.getElementById('username');
    if(usernameField) {
        setTimeout(() => usernameField.focus(), 500);
    }
    
    // Show logout message if applicable (only once)
    showLogoutMessage();
}

// Handle browser back/forward navigation
function handlePageShow(event) {
    if(event.persisted) {
        clearFormCache();
        // Don't show logout message again on back/forward
    }
}

// ========== EVENT LISTENERS ==========

// DOM Ready - Single initialization
document.addEventListener('DOMContentLoaded', function() {
    initializePage();
    
    // Set up event listeners
    const passwordField = document.getElementById('loginPassword');
    const loginForm = document.getElementById('loginForm');
    
    if(passwordField) {
        passwordField.addEventListener('input', handlePasswordInput);
    }
    
    if(loginForm) {
        loginForm.addEventListener('submit', handleFormSubmit);
    }
    
    // Show password button events - FIXED SELECTOR
    const showPasswordBtns = document.querySelectorAll('.show-password-btn');
    showPasswordBtns.forEach(btn => {
        btn.addEventListener('click', togglePassword);
    });
    
    // Also allow clicking on the icon itself
    const eyeIcons = document.querySelectorAll('.show-password-btn i');
    eyeIcons.forEach(icon => {
        icon.addEventListener('click', function(e) {
            e.stopPropagation();
            togglePassword();
        });
    });
    
    // Allow Enter key to submit form
    document.addEventListener('keypress', function(e) {
        if(e.key === 'Enter' && document.activeElement.type !== 'textarea') {
            const activeForm = document.querySelector('.form-container.active form');
            if(activeForm) {
                const submitBtn = activeForm.querySelector('button[type="submit"]');
                if(submitBtn) submitBtn.click();
            }
        }
    });
});

// Handle browser page show event (back/forward navigation)
window.addEventListener('pageshow', handlePageShow);

// Handle tab switching for mobile
window.addEventListener('resize', function() {
    // Ensure correct tab is shown on resize
    const activeTab = document.querySelector('.tab.active');
    if(activeTab) {
        const tabName = activeTab.textContent.toLowerCase().includes('login') ? 'login' : 'forgot';
        showTab(tabName);
    }
});

// ========== UTILITY FUNCTIONS ==========

// Check if element exists
function elementExists(selector) {
    return document.querySelector(selector) !== null;
}

// Get URL parameter
function getUrlParam(name) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(name);
}

// ========== INITIALIZATION ==========

// Initialize password strength on page load (only once)
window.addEventListener('load', function() {
    // Reset password strength indicator
    updatePasswordStrength('');
    
    // Check for logout parameter
    if(getUrlParam('logout')) {
        // Force clear all form data
        clearFormCache();
        
        // Ensure we're on login tab
        if(document.querySelector('.tab:nth-child(2)')?.classList.contains('active')) {
            setTimeout(() => showTab('login'), 100);
        }
    }
    
    // Add animation to form containers
    const forms = document.querySelectorAll('.form-container');
    forms.forEach(form => {
        form.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
    });
});

// Also make sure your HTML has the correct structure:
// The eye button should be INSIDE the .input-group div
</script>
</body>
</html>