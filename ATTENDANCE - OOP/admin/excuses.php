<?php
session_start();
require_once '../classes/Admin.php';
require_once '../classes/Excuse.php';
require_once '../classes/Course.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$admin = new Admin();
$admin->findById($_SESSION['user_id']);

$excuse = new Excuse();
$course = new Course();

$message = '';
$message_type = '';

// Handle status update
if(isset($_POST['update_status'])) {
    $id = (int)$_POST['id'];
    $status = $_POST['status'];
    $admin_comment = trim($_POST['admin_comment']);
    if(!in_array($status, ['approved', 'rejected', 'pending'])) {
        $message = 'Invalid status value';
        $message_type = 'error';
    } else {
        $result = $excuse->updateStatus($id, $status, $admin_comment);
        $message = $result['message'];
        $message_type = $result['success'] ? 'success' : 'error';
        header('Location: excuses.php?message=' . urlencode($message) . '&type=' . $message_type);
        exit;
    }
}

// Filters
$selected_course = isset($_GET['course_id']) && $_GET['course_id'] !== '' ? (int)$_GET['course_id'] : null;
$selected_status = isset($_GET['status']) && $_GET['status'] !== '' ? $_GET['status'] : null;

$courses = $course->getAll();
$excuses = $excuse->getAll($selected_course, $selected_status);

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
    <title>Excuse Letters - Admin</title>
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
            <li><a href="students.php">Manage Students</a></li>
            <li><a href="courses.php">Manage Courses</a></li>
            <li><a href="attendance.php">View Attendance</a></li>
            <li><a href="excuses.php" class="active">Excuse Letters</a></li>
            <li><a href="../auth/logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Excuse Letters</h1>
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
                <h3>Filters</h3>
            </div>
            <div class="card-body">
                <form method="GET" class="form-row">
                    <div class="form-group">
                        <label for="course_id">Program</label>
                        <select name="course_id" id="course_id">
                            <option value="">All Programs</option>
                            <?php foreach($courses as $c): ?>
                                <option value="<?php echo $c['id']; ?>" <?php echo ($selected_course === (int)$c['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($c['course_code'] . ' - ' . $c['course_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status">
                            <option value="">All</option>
                            <option value="pending" <?php echo $selected_status==='pending'?'selected':''; ?>>Pending</option>
                            <option value="approved" <?php echo $selected_status==='approved'?'selected':''; ?>>Approved</option>
                            <option value="rejected" <?php echo $selected_status==='rejected'?'selected':''; ?>>Rejected</option>
                        </select>
                    </div>
                    <div class="form-actions" style="align-self: flex-end;">
                        <button type="submit" class="btn btn-primary">Apply</button>
                        <a href="excuses.php" class="btn btn-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Submissions</h3>
            </div>
            <div class="card-body">
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Submitted</th>
                                <th>Student</th>
                                <th>Student ID</th>
                                <th>Program</th>
                                <th>Subject</th>
                                <th>File</th>
                                <th>Date Range</th>
                                <th>Status</th>
                                <th>Admin Comment</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($excuses)): ?>
                                <tr>
                                    <td colspan="9" class="text-center">No excuse letters found</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($excuses as $e): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y H:i', strtotime($e['created_at'])); ?></td>
                                        <td><?php echo htmlspecialchars($e['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($e['student_number']); ?></td>
                                        <td><?php echo htmlspecialchars($e['course_code']); ?></td>
                                        <td><?php echo htmlspecialchars($e['subject']); ?></td>
                                        <td>
                                            <?php if(!empty($e['file_path'])): ?>
                                                <a href="../<?php echo htmlspecialchars($e['file_path']); ?>" target="_blank" class="btn btn-secondary btn-sm">View PDF</a>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php 
                                                $from = $e['date_from'] ? date('M d, Y', strtotime($e['date_from'])) : '-';
                                                $to = $e['date_to'] ? date('M d, Y', strtotime($e['date_to'])) : '-';
                                                echo $from . ' to ' . $to;
                                            ?>
                                        </td>
                                        <td>
                                            <span class="status-badge status-<?php echo $e['status']; ?>">
                                                <?php echo ucfirst($e['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($e['admin_comment'] ?? ''); ?></td>
                                        <td>
                                            <form method="POST" class="form-inline">
                                                <input type="hidden" name="id" value="<?php echo (int)$e['id']; ?>">
                                                <select name="status">
                                                    <option value="pending" <?php echo $e['status']==='pending'?'selected':''; ?>>Pending</option>
                                                    <option value="approved" <?php echo $e['status']==='approved'?'selected':''; ?>>Approve</option>
                                                    <option value="rejected" <?php echo $e['status']==='rejected'?'selected':''; ?>>Reject</option>
                                                </select>
                                                <input type="text" name="admin_comment" placeholder="Comment" value="<?php echo htmlspecialchars($e['admin_comment'] ?? ''); ?>">
                                                <button type="submit" name="update_status" class="btn btn-success btn-sm">Save</button>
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


