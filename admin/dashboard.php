<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header('Location: login.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Get statistics
$stmt = $db->query("SELECT COUNT(*) as total_students FROM users WHERE user_type = 'student'");
$total_students = $stmt->fetch(PDO::FETCH_ASSOC)['total_students'];

$stmt = $db->query("SELECT COUNT(*) as total_faculty FROM faculty");
$total_faculty = $stmt->fetch(PDO::FETCH_ASSOC)['total_faculty'];

$stmt = $db->query("SELECT COUNT(*) as total_subjects FROM subjects");
$total_subjects = $stmt->fetch(PDO::FETCH_ASSOC)['total_subjects'];

$stmt = $db->query("SELECT COUNT(*) as total_feedback FROM feedback");
$total_feedback = $stmt->fetch(PDO::FETCH_ASSOC)['total_feedback'];

// Get recent feedback
$stmt = $db->query("SELECT f.*, u.full_name as student_name, u.roll_number, fa.name as faculty_name, s.subject_name 
                   FROM feedback f 
                   LEFT JOIN users u ON f.student_id = u.id 
                   LEFT JOIN faculty fa ON f.faculty_id = fa.id 
                   LEFT JOIN subjects s ON f.subject_id = s.id 
                   ORDER BY f.feedback_date DESC LIMIT 10");
$recent_feedback = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - B.Tech Feedback System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">B.Tech Feedback System - Admin</div>
                <ul class="nav-links">
                    <li><a href="manage_faculty.php">Manage Faculty</a></li>
                    <li><a href="manage_subjects.php">Manage Subjects</a></li>
                    <li><a href="view_feedback.php">View Feedback</a></li>
                    <li><span>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></span></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h1 style="color: #667eea; margin-bottom: 30px;">Admin Dashboard</h1>
            
            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_students; ?></div>
                    <div class="stat-label">Total Students</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_faculty; ?></div>
                    <div class="stat-label">Total Faculty</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_subjects; ?></div>
                    <div class="stat-label">Total Subjects</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_feedback; ?></div>
                    <div class="stat-label">Total Feedback</div>
                </div>
            </div>
            
            <div class="card">
                <h3 style="margin-bottom: 20px;">Quick Actions</h3>
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <a href="manage_faculty.php" class="btn btn-primary">Manage Faculty</a>
                    <a href="manage_subjects.php" class="btn btn-success">Manage Subjects</a>
                    <a href="view_feedback.php" class="btn" style="background: #805ad5; color: white;">View All Feedback</a>
                </div>
            </div>
            
            <div class="card">
                <h3 style="margin-bottom: 20px;">Recent Feedback Submissions</h3>
                
                <?php if (count($recent_feedback) > 0): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Student</th>
                                <th>Faculty</th>
                                <th>Subject</th>
                                <th>Overall Rating</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_feedback as $feedback): ?>
                                <tr>
                                    <td><?php echo date('M d, Y', strtotime($feedback['feedback_date'])); ?></td>
                                    <td>
                                        <?php if ($feedback['is_anonymous']): ?>
                                            <em>Anonymous</em>
                                        <?php else: ?>
                                            <?php echo htmlspecialchars($feedback['student_name']); ?><br>
                                            <small><?php echo htmlspecialchars($feedback['roll_number']); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($feedback['faculty_name']); ?></td>
                                    <td><?php echo htmlspecialchars($feedback['subject_name']); ?></td>
                                    <td>
                                        <span style="color: #ffd700;">
                                            <?php for($i = 1; $i <= 5; $i++): ?>
                                                <?php echo ($i <= $feedback['overall_rating']) ? '★' : '☆'; ?>
                                            <?php endfor; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="view_feedback.php?id=<?php echo $feedback['id']; ?>" class="btn" style="background: #667eea; color: white; padding: 5px 10px; font-size: 12px;">View Details</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <div style="text-align: center; margin-top: 20px;">
                        <a href="view_feedback.php" class="btn btn-primary">View All Feedback</a>
                    </div>
                <?php else: ?>
                    <p style="text-align: center; color: #666; padding: 40px;">No feedback submissions yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
