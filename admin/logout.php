<?php
session_start();

// Start output buffering
ob_start();

// Log the logout activity (optional)
if(isset($_SESSION['admin'])) {
    $username = $_SESSION['admin'];
    error_log("Admin logout: " . $username . " at " . date('Y-m-d H:i:s'));
}

// Unset all session variables
$_SESSION = array();

// Delete the session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Destroy the session
session_destroy();

// Clear all browser cache headers
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("X-Accel-Expires: 0"); // For Nginx

// Clear output buffer
ob_end_clean();

// Add a random parameter to prevent caching
$cache_buster = time();
header("Location: index.php?logout=" . $cache_buster . "&clearcache=1");
exit();
?>