<?php
session_start();
require_once '../classes/Admin.php';
require_once '../classes/Student.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$admin = new Admin();
$admin->findById($_SESSION['user_id']);

$student = new Student();
$students = $student->getAllStudents();

$message = '';
$message_type = '';

// Handle delete student
if(isset($_POST['delete_student'])) {
    $student_id = $_POST['student_id'];
    $result = $admin->deleteStudent($student_id);
    
    if($result['success']) {
        $message = $result['message'];
        $message_type = 'success';
        // Refresh the page to show updated list
        header('Location: students.php?message=' . urlencode($message) . '&type=' . $message_type);
        exit;
    } else {
        $message = $result['message'];
        $message_type = 'error';
    }
}

// Handle URL messages
if(isset($_GET['message'])) {
    $message = $_GET['message'];
    $message_type = $_GET['type'] ?? 'info';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students - Attendance System</title>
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
            <li><a href="excuses.php">Excuse Letters</a></li>
            <li><a href="../auth/logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Manage Students</h1>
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

        <!-- Add Student Button -->
        <div class="card">
            <div class="card-body">
                <a href="add_student.php" class="btn btn-primary">Add New Student</a>
            </div>
        </div>

        <!-- Students List -->
        <div class="card">
            <div class="card-header">
                <h3>Students List (<?php echo count($students); ?> students)</h3>
            </div>
            <div class="card-body">
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Full Name</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Course</th>
                                <th>Year Level</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($students)): ?>
                                <tr>
                                    <td colspan="7" class="text-center">No students found</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($students as $student_data): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($student_data['student_id']); ?></td>
                                        <td><?php echo htmlspecialchars($student_data['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($student_data['username']); ?></td>
                                        <td><?php echo htmlspecialchars($student_data['email']); ?></td>
                                        <td><?php echo htmlspecialchars($student_data['course_code'] . ' - ' . $student_data['course_name']); ?></td>
                                        <td><?php echo htmlspecialchars($student_data['year_level']); ?></td>
                                        <td>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this student? This action cannot be undone.');">
                                                <input type="hidden" name="student_id" value="<?php echo $student_data['id']; ?>">
                                                <button type="submit" name="delete_student" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
