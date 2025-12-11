<?php
session_start();
include('../config.php');

if(!isset($_SESSION['admin'])) {
    die("Unauthorized access");
}

$id = intval($_GET['id']);
$query = "SELECT e.*, c.title as course_title FROM enrollments e 
          LEFT JOIN courses c ON e.course_id = c.id 
          WHERE e.id = $id";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
?>

<div class="modal-header">
    <h2>Enrollment Details <span style="font-size: 14px; color: #7f8c8d;">#<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></span></h2>
    <button onclick="closeModal('viewModal')" style="background: none; border: none; font-size: 20px; cursor: pointer;">×</button>
</div>

<div class="modal-body">
    <div class="detail-section">
        <h3><i class="fas fa-user"></i> Personal Information</h3>
        <table class="detail-table">
            <tr>
                <td><strong>Full Name:</strong></td>
                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
            </tr>
            <tr>
                <td><strong>Email:</strong></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
            </tr>
            <tr>
                <td><strong>Phone:</strong></td>
                <td><?php echo htmlspecialchars($row['phone']); ?></td>
            </tr>
            <tr>
                <td><strong>Address:</strong></td>
                <td><?php echo nl2br(htmlspecialchars($row['address'])); ?></td>
            </tr>
            <tr>
                <td><strong>Education:</strong></td>
                <td><?php echo htmlspecialchars($row['education']); ?></td>
            </tr>
        </table>
    </div>
    
    <div class="detail-section">
        <h3><i class="fas fa-book"></i> Course Information</h3>
        <table class="detail-table">
            <tr>
                <td><strong>Course:</strong></td>
                <td><?php echo htmlspecialchars($row['course_title']); ?></td>
            </tr>
            <tr>
                <td><strong>Status:</strong></td>
                <td><span class="status-badge status-<?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span></td>
            </tr>
            <tr>
                <td><strong>Applied On:</strong></td>
                <td><?php echo date('F j, Y h:i A', strtotime($row['enrollment_date'])); ?></td>
            </tr>
        </table>
    </div>
    
    <?php if(!empty($row['previous_experience'])): ?>
    <div class="detail-section">
        <h3><i class="fas fa-briefcase"></i> Previous Experience</h3>
        <p><?php echo nl2br(htmlspecialchars($row['previous_experience'])); ?></p>
    </div>
    <?php endif; ?>
    
    <?php if(!empty($row['message'])): ?>
    <div class="detail-section">
        <h3><i class="fas fa-comment"></i> Message</h3>
        <p><?php echo nl2br(htmlspecialchars($row['message'])); ?></p>
    </div>
    <?php endif; ?>
    
    <div class="detail-section">
        <h3><i class="fas fa-history"></i> Timeline</h3>
        <ul class="timeline">
            <li>
                <span class="timeline-date"><?php echo date('M j, Y', strtotime($row['enrollment_date'])); ?></span>
                <span class="timeline-event">Enrollment Submitted</span>
            </li>
            <?php if($row['status'] != 'pending'): ?>
            <li>
                <span class="timeline-date"><?php echo date('M j, Y'); ?></span>
                <span class="timeline-event">Status Changed to <?php echo ucfirst($row['status']); ?></span>
            </li>
            <?php endif; ?>
        </ul>
    </div>
</div>

<style>
.detail-section {
    margin-bottom: 25px;
    padding-bottom: 25px;
    border-bottom: 1px solid #eee;
}

.detail-section:last-child {
    border-bottom: none;
}

.detail-section h3 {
    color: #2c3e50;
    margin-bottom: 15px;
    font-size: 16px;
}

.detail-table {
    width: 100%;
    border-collapse: collapse;
}

.detail-table td {
    padding: 8px 0;
    vertical-align: top;
}

.detail-table td:first-child {
    width: 140px;
    color: #7f8c8d;
}

.timeline {
    list-style: none;
    padding: 0;
}

.timeline li {
    padding: 8px 0;
    border-left: 3px solid #3498db;
    padding-left: 15px;
    margin-left: 10px;
}

.timeline-date {
    display: block;
    font-size: 12px;
    color: #95a5a6;
}

.timeline-event {
    color: #2c3e50;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.modal-header h2 {
    margin: 0;
    font-size: 20px;
}
</style>