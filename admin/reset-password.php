<?php
session_start();
include('../config.php');

$error = '';
$success = '';
$token = isset($_GET['token']) ? mysqli_real_escape_string($conn, $_GET['token']) : '';

// Check if token is valid
if(!empty($token)) {
    $qry = mysqli_query($conn, "SELECT * FROM admins WHERE reset_token='$token' AND token_expiry > NOW()");
    
    if(mysqli_num_rows($qry) == 0) {
        $error = "Invalid or expired reset token. Please request a new password reset.";
        $token = ''; // Clear token
    }
}

// Handle password reset
if(isset($_POST['reset_password'])) {
    $token = mysqli_real_escape_string($conn, $_POST['token']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if(empty($token)) {
        $error = "Invalid reset token";
    } elseif($password !== $confirm_password) {
        $error = "Passwords do not match";
    } elseif(strlen($password) < 6) {
        $error = "Password must be at least 6 characters";
    } else {
        // Hash new password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Update password and clear reset token
        $update_qry = "UPDATE admins SET password='$hashed_password', reset_token=NULL, token_expiry=NULL WHERE reset_token='$token'";
        
        if(mysqli_query($conn, $update_qry)) {
            $success = "Password has been reset successfully! You can now login with your new password.";
            $token = ''; // Clear token after successful reset
        } else {
            $error = "Error resetting password. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - SkyInfotech Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .reset-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            backdrop-filter: blur(10px);
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .reset-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .reset-header h2 {
            color: #333;
            font-size: 28px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .reset-header p {
            color: #666;
            font-size: 14px;
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-10px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert i {
            font-size: 18px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .input-group {
            position: relative;
        }

        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }

        .input-group input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .input-group input:focus {
            border-color: #4CAF50;
            outline: none;
            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
        }

        .password-strength {
            height: 4px;
            background: #eee;
            border-radius: 2px;
            margin-top: 5px;
            overflow: hidden;
        }

        .strength-bar {
            height: 100%;
            width: 0%;
            transition: width 0.3s ease;
        }

        .weak { background: #e74c3c; }
        .medium { background: #f39c12; }
        .strong { background: #27ae60; }

        .password-requirements {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
            line-height: 1.4;
        }

        .requirement {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 2px;
        }

        .requirement.met {
            color: #27ae60;
        }

        .requirement.unmet {
            color: #e74c3c;
        }

        .btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(76, 175, 80, 0.3);
        }

        .btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .form-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .form-footer a {
            color: #4CAF50;
            text-decoration: none;
            font-weight: 500;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .reset-container {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <div class="reset-header">
            <h2><i class="fas fa-key"></i> Reset Password</h2>
            <p>Set a new password for your account</p>
        </div>

        <?php if(!empty($error)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if(!empty($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
            
            <div class="form-footer">
                <a href="index.php">
                    <i class="fas fa-sign-in-alt"></i> Go to Login
                </a>
            </div>
        <?php elseif(!empty($token)): ?>
            <form method="POST">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                
                <div class="form-group">
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" id="password" placeholder="New Password" required 
                               onkeyup="checkPasswordStrength()">
                    </div>
                    <div class="password-strength">
                        <div class="strength-bar" id="strengthBar"></div>
                    </div>
                    <div class="password-requirements" id="requirements">
                        <div class="requirement unmet" id="req-length"><i class="fas fa-times"></i> At least 6 characters</div>
                        <div class="requirement unmet" id="req-case"><i class="fas fa-times"></i> Upper & lowercase letters</div>
                        <div class="requirement unmet" id="req-number"><i class="fas fa-times"></i> At least one number</div>
                        <div class="requirement unmet" id="req-special"><i class="fas fa-times"></i> Special character</div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="confirm_password" id="confirm_password" 
                               placeholder="Confirm New Password" required onkeyup="checkPasswordMatch()">
                    </div>
                    <div id="passwordMatch" style="font-size: 12px; margin-top: 5px;"></div>
                </div>

                <button type="submit" name="reset_password" id="resetBtn" class="btn" disabled>
                    <i class="fas fa-save"></i> Reset Password
                </button>
            </form>

            <div class="form-footer">
                <a href="index.php">
                    <i class="fas fa-arrow-left"></i> Back to Login
                </a>
            </div>
        <?php else: ?>
            <div class="form-footer">
                <p style="color: #666; text-align: center; margin-bottom: 15px;">
                    Please use the password reset link from your email.
                </p>
                <a href="index.php">
                    <i class="fas fa-sign-in-alt"></i> Go to Login
                </a>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const strengthBar = document.getElementById('strengthBar');
            const resetBtn = document.getElementById('resetBtn');
            
            let strength = 0;
            let requirements = {
                length: false,
                case: false,
                number: false,
                special: false
            };
            
            // Check requirements
            if(password.length >= 6) {
                strength++;
                requirements.length = true;
                document.getElementById('req-length').className = 'requirement met';
                document.getElementById('req-length').innerHTML = '<i class="fas fa-check"></i> At least 6 characters';
            } else {
                document.getElementById('req-length').className = 'requirement unmet';
                document.getElementById('req-length').innerHTML = '<i class="fas fa-times"></i> At least 6 characters';
            }
            
            if(password.match(/[a-z]/) && password.match(/[A-Z]/)) {
                strength++;
                requirements.case = true;
                document.getElementById('req-case').className = 'requirement met';
                document.getElementById('req-case').innerHTML = '<i class="fas fa-check"></i> Upper & lowercase letters';
            } else {
                document.getElementById('req-case').className = 'requirement unmet';
                document.getElementById('req-case').innerHTML = '<i class="fas fa-times"></i> Upper & lowercase letters';
            }
            
            if(password.match(/\d/)) {
                strength++;
                requirements.number = true;
                document.getElementById('req-number').className = 'requirement met';
                document.getElementById('req-number').innerHTML = '<i class="fas fa-check"></i> At least one number';
            } else {
                document.getElementById('req-number').className = 'requirement unmet';
                document.getElementById('req-number').innerHTML = '<i class="fas fa-times"></i> At least one number';
            }
            
            if(password.match(/[^a-zA-Z\d]/)) {
                strength++;
                requirements.special = true;
                document.getElementById('req-special').className = 'requirement met';
                document.getElementById('req-special').innerHTML = '<i class="fas fa-check"></i> Special character';
            } else {
                document.getElementById('req-special').className = 'requirement unmet';
                document.getElementById('req-special').innerHTML = '<i class="fas fa-times"></i> Special character';
            }
            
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
            
            // Check if all requirements are met
            checkFormValidity();
        }
        
        function checkPasswordMatch() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const matchElement = document.getElementById('passwordMatch');
            
            if(password && confirmPassword) {
                if(password === confirmPassword) {
                    matchElement.innerHTML = '<span style="color:#27ae60;"><i class="fas fa-check"></i> Passwords match</span>';
                    matchElement.style.color = '#27ae60';
                } else {
                    matchElement.innerHTML = '<span style="color:#e74c3c;"><i class="fas fa-times"></i> Passwords do not match</span>';
                    matchElement.style.color = '#e74c3c';
                }
            } else {
                matchElement.innerHTML = '';
            }
            
            checkFormValidity();
        }
        
        function checkFormValidity() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const resetBtn = document.getElementById('resetBtn');
            
            // Check all requirements
            const req1 = password.length >= 6;
            const req2 = password.match(/[a-z]/) && password.match(/[A-Z]/);
            const req3 = password.match(/\d/);
            const req4 = password.match(/[^a-zA-Z\d]/);
            const req5 = password === confirmPassword && password.length > 0;
            
            // Enable button only if all requirements are met
            if(req1 && req2 && req3 && req4 && req5) {
                resetBtn.disabled = false;
            } else {
                resetBtn.disabled = true;
            }
        }
        
        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('password')?.focus();
        });
    </script>
</body>
</html>