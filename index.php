<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>B.Tech Faculty Feedback System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">B.Tech Feedback System</div>
                <ul class="nav-links">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <?php if($_SESSION['user_type'] == 'admin'): ?>
                            <li><a href="admin/dashboard.php">Admin Dashboard</a></li>
                        <?php else: ?>
                            <li><a href="student/dashboard.php">Student Dashboard</a></li>
                        <?php endif; ?>
                        <li><a href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="student/login.php">Student Login</a></li>
                        <li><a href="admin/login.php">Admin Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h1 style="text-align: center; color: #667eea; margin-bottom: 30px;">
                Welcome to B.Tech Faculty Feedback System
            </h1>
            
            <div style="text-align: center; margin-bottom: 40px;">
                <p style="font-size: 18px; color: #666; line-height: 1.6;">
                    A comprehensive platform for students to provide valuable feedback on faculty performance, 
                    helping improve the quality of education and teaching methods.
                </p>
            </div>

            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-number">📚</div>
                    <div class="stat-label">Academic Excellence</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">👨‍🏫</div>
                    <div class="stat-label">Faculty Evaluation</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">💬</div>
                    <div class="stat-label">Student Feedback</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">📈</div>
                    <div class="stat-label">Continuous Improvement</div>
                </div>
            </div>

            <div style="text-align: center;">
                <?php if(!isset($_SESSION['user_id'])): ?>
                    <h3 style="margin-bottom: 20px;">Get Started</h3>
                    <a href="register.php" class="btn btn-primary" style="margin: 10px;">Register as Student</a>
                    <a href="student/login.php" class="btn btn-success" style="margin: 10px;">Student Login</a>
                    <a href="admin/login.php" class="btn" style="margin: 10px; background: #805ad5; color: white;">Admin Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
