<?php
session_start();
include('../config.php');

// Check if user is logged in
if(!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

// Get filter parameters
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$course_filter = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;
$date_filter = isset($_GET['date']) ? $_GET['date'] : '';

// Build query
$query = "SELECT e.*, c.title as course_title FROM enrollments e 
          LEFT JOIN courses c ON e.course_id = c.id 
          WHERE 1=1";

if(!empty($status_filter)) {
    $query .= " AND e.status = '$status_filter'";
}
if($course_filter > 0) {
    $query .= " AND e.course_id = $course_filter";
}
if(!empty($date_filter)) {
    $query .= " AND DATE(e.enrollment_date) = '$date_filter'";
}

$query .= " ORDER BY e.enrollment_date DESC";

$result = mysqli_query($conn, $query);
$total_enrollments = mysqli_num_rows($result);

// Get course list for filter
$courses_result = mysqli_query($conn, "SELECT id, title FROM courses ORDER BY title");
$courses = [];
while($row = mysqli_fetch_assoc($courses_result)) {
    $courses[] = $row;
}

// Handle status update
if(isset($_POST['update_status'])) {
    $enrollment_id = intval($_POST['enrollment_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $update_query = "UPDATE enrollments SET status = '$new_status' WHERE id = $enrollment_id";
    if(mysqli_query($conn, $update_query)) {
        $success_msg = "Status updated successfully!";
    } else {
        $error_msg = "Error updating status: " . mysqli_error($conn);
    }
    header("Location: view-enrollments.php");
    exit();
}

// Handle delete
if(isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $delete_query = "DELETE FROM enrollments WHERE id = $delete_id";
    if(mysqli_query($conn, $delete_query)) {
        $success_msg = "Enrollment deleted successfully!";
    } else {
        $error_msg = "Error deleting enrollment: " . mysqli_error($conn);
    }
    header("Location: view-enrollments.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Enrollments - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-style.css">
    <style>
        .enrollment-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .enrollment-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-left: 4px solid #3498db;
            transition: transform 0.3s ease;
        }
        
        .enrollment-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        
        .enrollment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .enrollment-id {
            font-size: 14px;
            color: #7f8c8d;
            background: #f8f9fa;
            padding: 3px 10px;
            border-radius: 20px;
        }
        
        .enrollment-name {
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .enrollment-course {
            color: #3498db;
            font-weight: 500;
            margin-bottom: 10px;
        }
        
        .enrollment-details {
            margin: 15px 0;
        }
        
        .detail-item {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
            color: #555;
        }
        
        .detail-item i {
            width: 20px;
            color: #7f8c8d;
            margin-right: 10px;
        }
        
        .enrollment-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
        
        .enrollment-date {
            font-size: 12px;
            color: #95a5a6;
        }
        
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-pending { background: #fef9e7; color: #f39c12; }
        .status-contacted { background: #e8f6f3; color: #16a085; }
        .status-enrolled { background: #e8f8f5; color: #27ae60; }
        .status-rejected { background: #fdedec; color: #e74c3c; }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        .btn-small {
            padding: 5px 15px;
            font-size: 12px;
            border-radius: 4px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .btn-view { background: #3498db; color: white; }
        .btn-edit { background: #f39c12; color: white; }
        .btn-delete { background: #e74c3c; color: white; }
        .btn-email { background: #9b59b6; color: white; }
        
        /* Filter Section */
        .filter-section {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .filter-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            align-items: end;
        }
        
        .filter-group {
            display: flex;
            flex-direction: column;
        }
        
        .filter-group label {
            margin-bottom: 5px;
            font-weight: 500;
            color: #2c3e50;
        }
        
        .filter-group select,
        .filter-group input {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .filter-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        /* Enrollment Summary */
        .enrollment-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .summary-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .summary-card h4 {
            margin: 0 0 10px 0;
            color: #7f8c8d;
            font-size: 14px;
        }
        
        .summary-count {
            font-size: 32px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .summary-pending { border-top: 4px solid #f39c12; }
        .summary-contacted { border-top: 4px solid #16a085; }
        .summary-enrolled { border-top: 4px solid #27ae60; }
        .summary-rejected { border-top: 4px solid #e74c3c; }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .enrollment-grid {
                grid-template-columns: 1fr;
            }
            
            .filter-form {
                grid-template-columns: 1fr;
            }
            
            .enrollment-summary {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Include Sidebar -->
        <?php include('sidebar.php'); ?>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar -->
            <div class="topbar">
                <div class="welcome-text">
                    <h2><i class="fas fa-user-graduate"></i> Student Enrollments</h2>
                </div>
                <div>
                    <span class="total-count">Total: <?php echo $total_enrollments; ?> enrollments</span>
                    <a href="dashboard.php" class="logout-btn" style="margin-left: 10px;">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </div>

            <?php if(isset($success_msg)): ?>
                <div class="alert alert-success" style="margin: 20px;">
                    <i class="fas fa-check-circle"></i> <?php echo $success_msg; ?>
                </div>
            <?php endif; ?>
            
            <?php if(isset($error_msg)): ?>
                <div class="alert alert-error" style="margin: 20px;">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error_msg; ?>
                </div>
            <?php endif; ?>

            <!-- Enrollment Summary -->
            <div class="enrollment-summary">
                <?php
                $status_counts = [
                    'pending' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM enrollments WHERE status = 'pending'"))['count'],
                    'contacted' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM enrollments WHERE status = 'contacted'"))['count'],
                    'enrolled' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM enrollments WHERE status = 'enrolled'"))['count'],
                    'rejected' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM enrollments WHERE status = 'rejected'"))['count']
                ];
                ?>
                <div class="summary-card summary-pending">
                    <h4>Pending</h4>
                    <div class="summary-count"><?php echo $status_counts['pending']; ?></div>
                </div>
                <div class="summary-card summary-contacted">
                    <h4>Contacted</h4>
                    <div class="summary-count"><?php echo $status_counts['contacted']; ?></div>
                </div>
                <div class="summary-card summary-enrolled">
                    <h4>Enrolled</h4>
                    <div class="summary-count"><?php echo $status_counts['enrolled']; ?></div>
                </div>
                <div class="summary-card summary-rejected">
                    <h4>Rejected</h4>
                    <div class="summary-count"><?php echo $status_counts['rejected']; ?></div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <form method="GET" class="filter-form">
                    <div class="filter-group">
                        <label for="status"><i class="fas fa-filter"></i> Status</label>
                        <select name="status" id="status">
                            <option value="">All Status</option>
                            <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="contacted" <?php echo $status_filter == 'contacted' ? 'selected' : ''; ?>>Contacted</option>
                            <option value="enrolled" <?php echo $status_filter == 'enrolled' ? 'selected' : ''; ?>>Enrolled</option>
                            <option value="rejected" <?php echo $status_filter == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="course_id"><i class="fas fa-book"></i> Course</label>
                        <select name="course_id" id="course_id">
                            <option value="0">All Courses</option>
                            <?php foreach($courses as $course): ?>
                                <option value="<?php echo $course['id']; ?>" 
                                    <?php echo $course_filter == $course['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($course['title']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="date"><i class="fas fa-calendar"></i> Date</label>
                        <input type="date" name="date" id="date" value="<?php echo $date_filter; ?>">
                    </div>
                    
                    <div class="filter-group filter-actions">
                        <button type="submit" class="btn" style="background: #3498db; color: white; padding: 8px 20px;">
                            <i class="fas fa-search"></i> Filter
                        </button>
                        <a href="view-enrollments.php" class="btn" style="background: #95a5a6; color: white; padding: 8px 20px;">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                        <a href="export-enrollments.php" class="btn" style="background: #27ae60; color: white; padding: 8px 20px;">
                            <i class="fas fa-download"></i> Export CSV
                        </a>
                    </div>
                </form>
            </div>

            <!-- Enrollment Grid -->
            <div class="enrollment-grid">
                <?php if(mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <div class="enrollment-card">
                            <div class="enrollment-header">
                                <div>
                                    <div class="enrollment-name"><?php echo htmlspecialchars($row['full_name']); ?></div>
                                    <div class="enrollment-course">
                                        <i class="fas fa-graduation-cap"></i> 
                                        <?php echo htmlspecialchars($row['course_title'] ?: 'Unknown Course'); ?>
                                    </div>
                                </div>
                                <span class="enrollment-id">#<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></span>
                            </div>
                            
                            <div class="enrollment-details">
                                <div class="detail-item">
                                    <i class="fas fa-envelope"></i>
                                    <span><?php echo htmlspecialchars($row['email']); ?></span>
                                </div>
                                <div class="detail-item">
                                    <i class="fas fa-phone"></i>
                                    <span><?php echo htmlspecialchars($row['phone']); ?></span>
                                </div>
                                <?php if(!empty($row['education'])): ?>
                                <div class="detail-item">
                                    <i class="fas fa-graduation-cap"></i>
                                    <span><?php echo htmlspecialchars($row['education']); ?></span>
                                </div>
                                <?php endif; ?>
                                <?php if(!empty($row['address'])): ?>
                                <div class="detail-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span><?php echo htmlspecialchars(substr($row['address'], 0, 50)); ?>...</span>
                                </div>
                                <?php endif; ?>
                                <?php if(!empty($row['message'])): ?>
                                <div class="detail-item">
                                    <i class="fas fa-comment"></i>
                                    <span><?php echo htmlspecialchars(substr($row['message'], 0, 80)); ?>...</span>
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="enrollment-meta">
                                <div class="enrollment-date">
                                    <i class="far fa-clock"></i> 
                                    <?php echo date('M d, Y h:i A', strtotime($row['enrollment_date'])); ?>
                                </div>
                                <span class="status-badge status-<?php echo $row['status']; ?>">
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </div>
                            
                            <div class="action-buttons">
                                <a href="javascript:void(0)" onclick="viewEnrollment(<?php echo $row['id']; ?>)" 
                                   class="btn-small btn-view">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <a href="javascript:void(0)" onclick="updateStatus(<?php echo $row['id']; ?>)" 
                                   class="btn-small btn-edit">
                                    <i class="fas fa-edit"></i> Status
                                </a>
                                <a href="mailto:<?php echo $row['email']; ?>?subject=Regarding Your Enrollment" 
                                   class="btn-small btn-email">
                                    <i class="fas fa-envelope"></i> Email
                                </a>
                                <a href="view-enrollments.php?delete=<?php echo $row['id']; ?>" 
                                   class="btn-small btn-delete" 
                                   onclick="return confirm('Are you sure you want to delete this enrollment?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 40px; background: white; border-radius: 10px;">
                        <i class="fas fa-user-graduate" style="font-size: 60px; color: #ddd; margin-bottom: 20px;"></i>
                        <h3>No enrollments found</h3>
                        <p>No student enrollments match your filter criteria.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- View Modal -->
    <div id="viewModal" class="modal">
        <div class="modal-content">
            <div id="modalContent"></div>
        </div>
    </div>

    <!-- Update Status Modal -->
    <div id="statusModal" class="modal">
        <div class="modal-content">
            <form method="POST" id="statusForm">
                <h3>Update Enrollment Status</h3>
                <input type="hidden" name="enrollment_id" id="enrollmentId">
                <div class="form-group">
                    <label for="status">Status</label>
                    <select name="status" id="statusSelect" class="form-control" required>
                        <option value="pending">Pending</option>
                        <option value="contacted">Contacted</option>
                        <option value="enrolled">Enrolled</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="submit" name="update_status" class="btn primary">
                        <i class="fas fa-save"></i> Update Status
                    </button>
                    <button type="button" onclick="closeModal('statusModal')" class="btn secondary">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function viewEnrollment(id) {
            fetch('get-enrollment.php?id=' + id)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('modalContent').innerHTML = data;
                    document.getElementById('viewModal').style.display = 'flex';
                });
        }
        
        function updateStatus(id) {
            document.getElementById('enrollmentId').value = id;
            document.getElementById('statusModal').style.display = 'flex';
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modals = document.querySelectorAll('.modal');
            modals.forEach(modal => {
                if (event.target == modal) {
                    modal.style.display = 'none';
                }
            });
        }
        
        // Auto-refresh every 2 minutes
        setTimeout(() => {
            window.location.reload();
        }, 120000);
    </script>
</body>
</html>