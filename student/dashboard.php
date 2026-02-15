<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'student') {
    header('Location: login.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Get student information
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

// Get available subjects for feedback
$stmt = $db->prepare("SELECT s.*, f.name as faculty_name FROM subjects s 
                     LEFT JOIN faculty f ON s.faculty_id = f.id 
                     WHERE s.branch = ? AND s.semester = ?");
$stmt->execute([$student['branch'], $student['semester']]);
$subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get submitted feedback count
$stmt = $db->prepare("SELECT COUNT(*) as feedback_count FROM feedback WHERE student_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$feedback_count = $stmt->fetch(PDO::FETCH_ASSOC)['feedback_count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - B.Tech Feedback System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">B.Tech Feedback System</div>
                <ul class="nav-links">
                    <li><span>Welcome, <?php echo htmlspecialchars($student['full_name']); ?></span></li>
                    <li><a href="submit_feedback.php">Submit Feedback</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h1 style="color: #667eea; margin-bottom: 30px;">Student Dashboard</h1>
            
            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-number"><?php echo count($subjects); ?></div>
                    <div class="stat-label">Available Subjects</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $feedback_count; ?></div>
                    <div class="stat-label">Feedback Submitted</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $student['semester']; ?></div>
                    <div class="stat-label">Current Semester</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $student['branch']; ?></div>
                    <div class="stat-label">Branch</div>
                </div>
            </div>
            
            <div class="card">
                <h3 style="margin-bottom: 20px;">Your Subjects</h3>
                
                <?php if (count($subjects) > 0): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Subject Code</th>
                                <th>Subject Name</th>
                                <th>Faculty</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($subjects as $subject): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($subject['subject_code']); ?></td>
                                    <td><?php echo htmlspecialchars($subject['subject_name']); ?></td>
                                    <td><?php echo htmlspecialchars($subject['faculty_name'] ?? 'Not Assigned'); ?></td>
                                    <td>
                                        <?php if ($subject['faculty_id']): ?>
                                            <a href="submit_feedback.php?subject_id=<?php echo $subject['id']; ?>" class="btn btn-primary">Give Feedback</a>
                                        <?php else: ?>
                                            <span style="color: #999;">No Faculty Assigned</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; color: #666; padding: 40px;">No subjects found for your branch and semester. Please contact the administrator.</p>
                <?php endif; ?>
            </div>
            
            <div style="text-align: center; margin-top: 30px;">
                <a href="submit_feedback.php" class="btn btn-success" style="margin: 10px;">Submit New Feedback</a>
            </div>
        </div>
    </div>
</body>
</html>
