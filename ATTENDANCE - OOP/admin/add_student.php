<?php
session_start();
require_once '../classes/Admin.php';
require_once '../classes/Student.php';
require_once '../classes/Course.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$admin = new Admin();
$admin->findById($_SESSION['user_id']);

$message = '';
$message_type = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $full_name = trim($_POST['full_name']);
    $student_id = trim($_POST['student_id']);
    $course_id = trim($_POST['course_id']);
    $year_level = trim($_POST['year_level']);
    
    // Validation
    if(empty($username) || empty($email) || empty($password) || empty($full_name) || 
       empty($student_id) || empty($course_id) || empty($year_level)) {
        $message = 'Please fill in all fields';
        $message_type = 'error';
    } elseif(strlen($password) < 6) {
        $message = 'Password must be at least 6 characters long';
        $message_type = 'error';
    } else {
        $data = [
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'full_name' => $full_name,
            'student_id' => $student_id,
            'course_id' => $course_id,
            'year_level' => $year_level
        ];
        
        $student = new Student();
        $result = $student->register($data);
        
        if($result['success']) {
            header('Location: students.php?message=' . urlencode($result['message']) . '&type=success');
            exit;
        } else {
            $message = $result['message'];
            $message_type = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student - Attendance System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dashboard">
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Admin Panel</h2>
            <p>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
        </div>
        <ul class="sidebar-nav">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="students.php" class="active">Manage Students</a></li>
            <li><a href="courses.php">Manage Courses</a></li>
            <li><a href="attendance.php">View Attendance</a></li>
            <li><a href="../auth/logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Add New Student</h1>
            <div class="user-info">
                <span>Admin: <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="../auth/logout.php" class="btn btn-secondary btn-sm">Logout</a>
            </div>
        </div>

        <?php if($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h3>Student Information</h3>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" required 
                                   value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" required 
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="full_name">Full Name</label>
                            <input type="text" id="full_name" name="full_name" required 
                                   value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="student_id">Student ID</label>
                            <input type="text" id="student_id" name="student_id" required 
                                   value="<?php echo isset($_POST['student_id']) ? htmlspecialchars($_POST['student_id']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="course_id">Course</label>
                            <select id="course_id" name="course_id" required>
                                <option value="">Select Course</option>
                                <?php foreach($courses as $course_data): ?>
                                    <option value="<?php echo $course_data['id']; ?>" 
                                            <?php echo (isset($_POST['course_id']) && $_POST['course_id'] == $course_data['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($course_data['course_code'] . ' - ' . $course_data['course_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if(empty($courses)): ?>
                                <small style="color: #666;">No courses available. <a href="courses.php">Add courses first</a>.</small>
                            <?php endif; ?>
                        </div>
                        
                        <div class="form-group">
                            <label for="year_level">Year Level</label>
                            <input type="text" id="year_level" name="year_level" required 
                                   value="<?php echo isset($_POST['year_level']) ? htmlspecialchars($_POST['year_level']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    
                    <div class="form-actions">
                        <a href="students.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Add Student</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
