<?php
include '../config.php';

// Get form data
$name = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$subject = mysqli_real_escape_string($conn, $_POST['subject']);
$message = mysqli_real_escape_string($conn, $_POST['message']);

// Initialize response variables
$response = array();
$response['success'] = false;
$response['message'] = '';

try {
    // Save to database (without created_at column)
    $sql = "INSERT INTO contact_messages (name, email, subject, message) 
            VALUES ('$name', '$email', '$subject', '$message')";
    
    if(mysqli_query($conn, $sql)) {
        $message_id = mysqli_insert_id($conn);
        
        // Try to send email notification (but don't fail if email doesn't work)
        $email_sent = false;
        
        // Comment out the email function for now since it's not working
        // $email_sent = sendEmailNotification($name, $email, $subject, $message, $message_id);
        
        // For now, just log that we would send email
        logContactMessage($message_id, $name, $email, $subject, $message);
        
        // Always return success even if email fails
        $response['success'] = true;
        $response['message'] = 'Message sent successfully! Thank you for contacting us. We will get back to you soon.';
        
    } else {
        throw new Exception('Database error: ' . mysqli_error($conn));
    }
    
} catch (Exception $e) {
    $response['message'] = 'Error: ' . $e->getMessage();
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($response);

// Function to log contact messages to a file (for debugging)
function logContactMessage($message_id, $name, $email, $subject, $message) {
    $log_file = '../contact_log.txt';
    $timestamp = date('Y-m-d H:i:s');
    
    $log_entry = "========================================\n";
    $log_entry .= "New Contact Form Submission\n";
    $log_entry .= "Message ID: $message_id\n";
    $log_entry .= "Time: $timestamp\n";
    $log_entry .= "Name: $name\n";
    $log_entry .= "Email: $email\n";
    $log_entry .= "Subject: $subject\n";
    $log_entry .= "Message:\n$message\n";
    $log_entry .= "========================================\n\n";
    
    // Create file if it doesn't exist
    if (!file_exists($log_file)) {
        file_put_contents($log_file, '');
    }
    
    file_put_contents($log_file, $log_entry, FILE_APPEND | LOCK_EX);
}

// Function to send email notification (commented out for now)
/*
function sendEmailNotification($name, $email, $subject, $message, $message_id) {
    // Email configuration
    $to = "skyinfotech252@gmail.com";
    $email_subject = "New Contact Form Message: " . $subject;
    
    // Simple text email
    $email_message = "New contact form submission from your website:\n\n";
    $email_message .= "Name: $name\n";
    $email_message .= "Email: $email\n";
    $email_message .= "Subject: $subject\n\n";
    $email_message .= "Message:\n$message\n\n";
    $email_message .= "Timestamp: " . date('Y-m-d H:i:s');
    
    $headers = "From: noreply@skyinfotech.com\r\n";
    $headers .= "Reply-To: $email\r\n";
    
    // Send email
    return mail($to, $email_subject, $email_message, $headers);
}
*/

// Close database connection
mysqli_close($conn);
?>