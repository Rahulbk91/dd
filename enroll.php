<?php
include 'config.php';

// Get course details if course_id is provided
$course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;
$course_title = '';
$course_description = '';

if ($course_id > 0) {
    $result = mysqli_query($conn, "SELECT title, description FROM courses WHERE id = $course_id");
    if ($row = mysqli_fetch_assoc($result)) {
        $course_title = $row['title'];
        $course_description = $row['description'];
    }
}

// Handle form submission
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $course_id = mysqli_real_escape_string($conn, $_POST['course_id']);
    $course_name = mysqli_real_escape_string($conn, $_POST['course_name']);
    $education = mysqli_real_escape_string($conn, $_POST['education']);
    $previous_experience = mysqli_real_escape_string($conn, $_POST['previous_experience']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Insert into database
    $sql = "INSERT INTO enrollments (full_name, email, phone, address, course_id, course_name, education, previous_experience, message) 
            VALUES ('$full_name', '$email', '$phone', '$address', '$course_id', '$course_name', '$education', '$previous_experience', '$message')";
    
    if (mysqli_query($conn, $sql)) {
        $success_message = "🎉 Your enrollment request has been submitted successfully! We'll contact you within 24 hours.";
        
        // Send email notification (optional)
        $to = "skyinfotech252@gmail.com";
        $subject = "New Enrollment - " . $course_name;
        $email_message = "New enrollment request:\n\n";
        $email_message .= "Name: $full_name\n";
        $email_message .= "Email: $email\n";
        $email_message .= "Phone: $phone\n";
        $email_message .= "Course: $course_name\n";
        $email_message .= "Education: $education\n\n";
        $email_message .= "Message: $message\n";
        
        $headers = "From: $email";
        mail($to, $subject, $email_message, $headers);
        
        // Clear form
        $full_name = $email = $phone = $address = $education = $previous_experience = $message = '';
    } else {
        $error_message = "❌ Error submitting enrollment. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enroll Now - SkyInfotech Computer Institute</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Additional styles for enroll page */
        .enrollment-hero {
            background: linear-gradient(135deg, #4CAF50, #2E7D32);
            color: white;
            padding: 80px 0;
            text-align: center;
        }
        
        .enrollment-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .enrollment-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 40px;
        }
        
        @media (max-width: 768px) {
            .enrollment-content {
                grid-template-columns: 1fr;
            }
        }
        
        .course-info-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border-top: 5px solid #4CAF50;
        }
        
        .course-info-card h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 1.5rem;
        }
        
        .course-info-card p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        
        .course-highlight {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
        }
        
        .enrollment-form {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .form-header h2 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .form-header p {
            color: #666;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #4CAF50;
            outline: none;
            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
        }
        
        .required::after {
            content: " *";
            color: #e53935;
        }
        
        .submit-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #4CAF50, #2E7D32);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(76, 175, 80, 0.3);
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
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
        
        .back-to-courses {
            display: inline-block;
            margin-top: 30px;
            color: #4CAF50;
            text-decoration: none;
            font-weight: 500;
        }
        
        .back-to-courses:hover {
            text-decoration: underline;
        }
        
        .progress-steps {
            display: flex;
            justify-content: space-between;
            margin: 40px auto;
            max-width: 800px;
            position: relative;
        }
        
        .step {
            text-align: center;
            position: relative;
            z-index: 1;
        }
        
        .step-number {
            width: 40px;
            height: 40px;
            background: #e0e0e0;
            color: #666;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-weight: bold;
        }
        
        .step.active .step-number {
            background: #4CAF50;
            color: white;
        }
        
        .step.completed .step-number {
            background: #2E7D32;
            color: white;
        }
        
        .progress-steps::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 10%;
            right: 10%;
            height: 2px;
            background: #e0e0e0;
            z-index: 0;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">SkyInfotech</a>
            <ul class="nav-links">
                <li><a href="index.php#home">Home</a></li>
                <li><a href="index.php#courses">Courses</a></li>
                <li><a href="index.php#contact">Contact</a></li>
                <li><a href="enroll.php" class="active">Enroll Now</a></li>
            </ul>
        </div>
    </nav>

    <!-- Enrollment Hero -->
    <section class="enrollment-hero">
        <div class="enrollment-container">
            <h1>Enroll Now</h1>
            <p>Start your tech journey with SkyInfotech Computer Institute</p>
        </div>
    </section>

    <!-- Progress Steps -->
    <div class="enrollment-container">
        <div class="progress-steps">
            <div class="step active">
                <div class="step-number">1</div>
                <p>Course Selection</p>
            </div>
            <div class="step active">
                <div class="step-number">2</div>
                <p>Personal Details</p>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <p>Confirmation</p>
            </div>
        </div>
    </div>

    <!-- Enrollment Content -->
    <div class="enrollment-container">
        <?php if ($success_message): ?>
            <div class="alert alert-success">
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="alert alert-error">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>
        
        <div class="enrollment-content">
            <!-- Course Information -->
            <div class="course-info-side">
                <div class="course-info-card">
                    <h3>Course Details</h3>
                    <?php if ($course_title): ?>
                        <h4><?php echo htmlspecialchars($course_title); ?></h4>
                        <p><?php echo htmlspecialchars($course_description); ?></p>
                        <div class="course-highlight">
                            <p><i class="fas fa-check-circle"></i> Duration: 3-6 Months</p>
                            <p><i class="fas fa-check-circle"></i> Certificate provided</p>
                            <p><i class="fas fa-check-circle"></i> Job placement assistance</p>
                            <p><i class="fas fa-check-circle"></i> Flexible timings available</p>
                        </div>
                    <?php else: ?>
                        <p>Please select a course from our courses page to enroll.</p>
                        <a href="index.php#courses" class="btn primary">Browse Courses</a>
                    <?php endif; ?>
                </div>
                
                <div class="course-info-card">
                    <h3>Why Choose Us?</h3>
                    <ul style="color: #666; line-height: 1.8;">
                        <li>✅ 15+ Years of Experience</li>
                        <li>✅ Industry Expert Trainers</li>
                        <li>✅ Hands-on Practical Training</li>
                        <li>✅ 100% Placement Assistance</li>
                        <li>✅ Affordable Fees</li>
                        <li>✅ Flexible Payment Options</li>
                    </ul>
                </div>
            </div>
            
            <!-- Enrollment Form -->
            <div class="enrollment-form">
                <div class="form-header">
                    <h2>Student Enrollment Form</h2>
                    <p>Fill in your details to complete enrollment</p>
                </div>
                
                <form method="POST" action="" id="enrollmentForm">
                    <div class="form-group">
                        <label for="full_name" class="required">Full Name</label>
                        <input type="text" id="full_name" name="full_name" class="form-control" required 
                               value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="required">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" required
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="phone" class="required">Phone Number</label>
                        <input type="tel" id="phone" name="phone" class="form-control" required
                               value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" class="form-control" rows="3"><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="course_name" class="required">Course Interested In</label>
                        <input type="text" id="course_name" name="course_name" class="form-control" required readonly
                               value="<?php echo $course_title ? htmlspecialchars($course_title) : (isset($_POST['course_name']) ? htmlspecialchars($_POST['course_name']) : ''); ?>">
                        <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="education">Highest Education</label>
                        <select id="education" name="education" class="form-control">
                            <option value="">Select Education</option>
                            <option value="High School" <?php echo (isset($_POST['education']) && $_POST['education'] == 'High School') ? 'selected' : ''; ?>>High School</option>
                            <option value="Intermediate" <?php echo (isset($_POST['education']) && $_POST['education'] == 'Intermediate') ? 'selected' : ''; ?>>Intermediate</option>
                            <option value="Bachelor's Degree" <?php echo (isset($_POST['education']) && $_POST['education'] == 'Bachelor\'s Degree') ? 'selected' : ''; ?>>Bachelor's Degree</option>
                            <option value="Master's Degree" <?php echo (isset($_POST['education']) && $_POST['education'] == 'Master\'s Degree') ? 'selected' : ''; ?>>Master's Degree</option>
                            <option value="Other" <?php echo (isset($_POST['education']) && $_POST['education'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="previous_experience">Previous Experience (if any)</label>
                        <textarea id="previous_experience" name="previous_experience" class="form-control" rows="3"><?php echo isset($_POST['previous_experience']) ? htmlspecialchars($_POST['previous_experience']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Additional Message</label>
                        <textarea id="message" name="message" class="form-control" rows="3" placeholder="Any questions or specific requirements..."><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-paper-plane"></i> Submit Enrollment
                    </button>
                </form>
                
                <p style="text-align: center; margin-top: 20px; color: #666;">
                    We'll contact you within 24 hours to confirm your enrollment
                </p>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 40px;">
            <a href="index.php#courses" class="back-to-courses">
                <i class="fas fa-arrow-left"></i> Back to Courses
            </a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <!-- Your existing footer content -->
                <div class="footer-col">
                    <h3>SkyInfotech</h3>
                    <p>Empowering individuals with cutting-edge technology education since 2005.</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 SkyInfotech Computer Institute. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="script.js"></script>
</body>
</html>