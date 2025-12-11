<?php
session_start();
include('../config.php');

if(!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=enrollments_' . date('Y-m-d') . '.csv');

$output = fopen('php://output', 'w');

// Add CSV headers
fputcsv($output, ['ID', 'Name', 'Email', 'Phone', 'Course', 'Status', 'Education', 'Address', 'Experience', 'Message', 'Enrollment Date']);

// Get enrollments
$query = "SELECT e.*, c.title as course_title FROM enrollments e 
          LEFT JOIN courses c ON e.course_id = c.id 
          ORDER BY e.enrollment_date DESC";
$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, [
        $row['id'],
        $row['full_name'],
        $row['email'],
        $row['phone'],
        $row['course_title'],
        $row['status'],
        $row['education'],
        $row['address'],
        $row['previous_experience'],
        $row['message'],
        $row['enrollment_date']
    ]);
}

fclose($output);
exit();