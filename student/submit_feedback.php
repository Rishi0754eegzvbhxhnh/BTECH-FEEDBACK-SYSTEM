<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'student') {
    header('Location: login.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();

$error = '';
$success = '';
$selected_subject = null;

// Get student information
$stmt = $db->prepare("SELECT branch, semester FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

// Get available subjects
$stmt = $db->prepare("SELECT s.*, f.name as faculty_name, f.id as faculty_id FROM subjects s 
                     LEFT JOIN faculty f ON s.faculty_id = f.id 
                     WHERE s.branch = ? AND s.semester = ? AND f.id IS NOT NULL");
$stmt->execute([$student['branch'], $student['semester']]);
$subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

// If subject_id is provided in URL, get specific subject
if (isset($_GET['subject_id'])) {
    $subject_id = $_GET['subject_id'];
    foreach ($subjects as $subject) {
        if ($subject['id'] == $subject_id) {
            $selected_subject = $subject;
            break;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subject_id = $_POST['subject_id'];
    $faculty_id = $_POST['faculty_id'];
    $teaching_quality = $_POST['teaching_quality'];
    $communication_skills = $_POST['communication_skills'];
    $subject_knowledge = $_POST['subject_knowledge'];
    $punctuality = $_POST['punctuality'];
    $availability = $_POST['availability'];
    $overall_rating = $_POST['overall_rating'];
    $comments = trim($_POST['comments']);
    $is_anonymous = isset($_POST['is_anonymous']) ? 1 : 0;
    
    if (empty($subject_id) || empty($faculty_id)) {
        $error = 'Please select a subject and faculty!';
    } else {
        try {
            // Check if feedback already exists
            $stmt = $db->prepare("SELECT id FROM feedback WHERE student_id = ? AND faculty_id = ? AND subject_id = ?");
            $stmt->execute([$_SESSION['user_id'], $faculty_id, $subject_id]);
            
            if ($stmt->rowCount() > 0) {
                $error = 'You have already submitted feedback for this faculty and subject!';
            } else {
                // Insert feedback
                $stmt = $db->prepare("INSERT INTO feedback (student_id, faculty_id, subject_id, teaching_quality, 
                                    communication_skills, subject_knowledge, punctuality, availability, 
                                    overall_rating, comments, is_anonymous) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                
                if ($stmt->execute([$_SESSION['user_id'], $faculty_id, $subject_id, $teaching_quality, 
                                  $communication_skills, $subject_knowledge, $punctuality, $availability, 
                                  $overall_rating, $comments, $is_anonymous])) {
                    $success = 'Feedback submitted successfully!';
                } else {
                    $error = 'Failed to submit feedback. Please try again.';
                }
            }
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Feedback - B.Tech Feedback System</title>
    <link rel="stylesheet" href="../css/style.css">
    <script>
        function updateFaculty() {
            const subjectSelect = document.getElementById('subject_id');
            const facultyInput = document.getElementById('faculty_id');
            const facultyName = document.getElementById('faculty_name');
            
            const selectedOption = subjectSelect.options[subjectSelect.selectedIndex];
            if (selectedOption.value) {
                facultyInput.value = selectedOption.dataset.facultyId;
                facultyName.textContent = selectedOption.dataset.facultyName;
            } else {
                facultyInput.value = '';
                facultyName.textContent = '';
            }
        }
    </script>
</head>
<body>
    <div class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">B.Tech Feedback System</div>
                <ul class="nav-links">
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h2 style="color: #667eea; margin-bottom: 30px;">Submit Faculty Feedback</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (count($subjects) == 0): ?>
                <div class="alert" style="background: #fff3cd; color: #856404; border: 1px solid #ffeaa7;">
                    <p>No subjects with assigned faculty found for your branch and semester. Please contact the administrator.</p>
                    <p><a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a></p>
                </div>
            <?php else: ?>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="subject_id">Select Subject</label>
                        <select id="subject_id" name="subject_id" class="form-control" onchange="updateFaculty()" required>
                            <option value="">Choose a subject...</option>
                            <?php foreach ($subjects as $subject): ?>
                                <option value="<?php echo $subject['id']; ?>" 
                                        data-faculty-id="<?php echo $subject['faculty_id']; ?>"
                                        data-faculty-name="<?php echo htmlspecialchars($subject['faculty_name']); ?>"
                                        <?php echo ($selected_subject && $selected_subject['id'] == $subject['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($subject['subject_code'] . ' - ' . $subject['subject_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Faculty: <span id="faculty_name" style="font-weight: bold; color: #667eea;"><?php echo $selected_subject ? htmlspecialchars($selected_subject['faculty_name']) : ''; ?></span></label>
                        <input type="hidden" id="faculty_id" name="faculty_id" value="<?php echo $selected_subject ? $selected_subject['faculty_id'] : ''; ?>">
                    </div>
                    
                    <h4 style="margin: 30px 0 20px 0; color: #333;">Rate the Faculty (1 = Poor, 5 = Excellent)</h4>
                    
                    <div class="rating-group">
                        <label>Teaching Quality:</label>
                        <div class="rating-stars">
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <input type="radio" id="tq<?php echo $i; ?>" name="teaching_quality" value="<?php echo $i; ?>" required>
                                <label for="tq<?php echo $i; ?>">★</label>
                            <?php endfor; ?>
                        </div>
                    </div>
                    
                    <div class="rating-group">
                        <label>Communication Skills:</label>
                        <div class="rating-stars">
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <input type="radio" id="cs<?php echo $i; ?>" name="communication_skills" value="<?php echo $i; ?>" required>
                                <label for="cs<?php echo $i; ?>">★</label>
                            <?php endfor; ?>
                        </div>
                    </div>
                    
                    <div class="rating-group">
                        <label>Subject Knowledge:</label>
                        <div class="rating-stars">
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <input type="radio" id="sk<?php echo $i; ?>" name="subject_knowledge" value="<?php echo $i; ?>" required>
                                <label for="sk<?php echo $i; ?>">★</label>
                            <?php endfor; ?>
                        </div>
                    </div>
                    
                    <div class="rating-group">
                        <label>Punctuality:</label>
                        <div class="rating-stars">
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <input type="radio" id="p<?php echo $i; ?>" name="punctuality" value="<?php echo $i; ?>" required>
                                <label for="p<?php echo $i; ?>">★</label>
                            <?php endfor; ?>
                        </div>
                    </div>
                    
                    <div class="rating-group">
                        <label>Availability for Help:</label>
                        <div class="rating-stars">
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <input type="radio" id="a<?php echo $i; ?>" name="availability" value="<?php echo $i; ?>" required>
                                <label for="a<?php echo $i; ?>">★</label>
                            <?php endfor; ?>
                        </div>
                    </div>
                    
                    <div class="rating-group">
                        <label>Overall Rating:</label>
                        <div class="rating-stars">
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <input type="radio" id="or<?php echo $i; ?>" name="overall_rating" value="<?php echo $i; ?>" required>
                                <label for="or<?php echo $i; ?>">★</label>
                            <?php endfor; ?>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="comments">Additional Comments (Optional)</label>
                        <textarea id="comments" name="comments" class="form-control" rows="4" placeholder="Share your thoughts about the faculty..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label style="display: flex; align-items: center; gap: 10px;">
                            <input type="checkbox" name="is_anonymous" value="1" checked>
                            Submit as Anonymous Feedback
                        </label>
                        <small style="color: #666;">When checked, your identity will not be revealed to the faculty or administrators.</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Submit Feedback</button>
                </form>
            <?php endif; ?>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="dashboard.php" class="btn" style="background: #6c757d; color: white;">Back to Dashboard</a>
            </div>
        </div>
    </div>

    <script>
        // Initialize faculty display if subject is pre-selected
        document.addEventListener('DOMContentLoaded', function() {
            updateFaculty();
        });
        
        // Add visual feedback for star ratings
        document.querySelectorAll('.rating-stars').forEach(group => {
            const inputs = group.querySelectorAll('input[type="radio"]');
            const labels = group.querySelectorAll('label');
            
            labels.forEach((label, index) => {
                label.addEventListener('mouseenter', function() {
                    for (let i = 0; i <= index; i++) {
                        labels[i].style.color = '#ffd700';
                    }
                    for (let i = index + 1; i < labels.length; i++) {
                        labels[i].style.color = '#ddd';
                    }
                });
                
                label.addEventListener('mouseleave', function() {
                    // Reset based on checked state
                    let checkedIndex = -1;
                    inputs.forEach((input, idx) => {
                        if (input.checked) checkedIndex = idx;
                    });
                    
                    labels.forEach((lbl, idx) => {
                        lbl.style.color = idx <= checkedIndex ? '#ffd700' : '#ddd';
                    });
                });
                
                label.addEventListener('click', function() {
                    // Update visual state after click
                    setTimeout(() => {
                        let checkedIndex = -1;
                        inputs.forEach((input, idx) => {
                            if (input.checked) checkedIndex = idx;
                        });
                        
                        labels.forEach((lbl, idx) => {
                            lbl.style.color = idx <= checkedIndex ? '#ffd700' : '#ddd';
                        });
                    }, 50);
                });
            });
        });
    </script>
</body>
</html>
