<?php
session_start();
require_once '../classes/Student.php';
require_once '../classes/Attendance.php';

// Check if user is logged in and is student
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../auth/login.php');
    exit;
}

$student = new Student();
$student->findById($_SESSION['user_id']);

$attendance = new Attendance();
$dashboard_data = $student->getDashboardData();

$message = '';
$message_type = '';

// Handle mark attendance
if(isset($_POST['mark_attendance'])) {
    $status = $_POST['status'];
    $notes = trim($_POST['notes']);
    
    $result = $attendance->markAttendance($_SESSION['student_db_id'], $status, $notes);
    
    if($result['success']) {
        $message = $result['message'];
        $message_type = 'success';
        // Refresh the page to show updated data
        header('Location: dashboard.php?message=' . urlencode($message) . '&type=' . $message_type);
        exit;
    } else {
        $message = $result['message'];
        $message_type = 'error';
    }
}

// Handle mark time out
if(isset($_POST['mark_timeout'])) {
    $result = $attendance->markTimeOut($_SESSION['student_db_id']);
    
    if($result['success']) {
        $message = $result['message'];
        $message_type = 'success';
        // Refresh the page to show updated data
        header('Location: dashboard.php?message=' . urlencode($message) . '&type=' . $message_type);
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

// Check if attendance is already marked today
$attendance_marked_today = $attendance->isAttendanceMarked($_SESSION['student_db_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Attendance System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dashboard">
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Student Portal</h2>
            <p>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
        </div>
        <ul class="sidebar-nav">
            <li><a href="dashboard.php" class="active">Dashboard</a></li>
            <li><a href="attendance.php">My Attendance</a></li>
            <li><a href="excuses.php">My Excuse Letters</a></li>
            <li><a href="../auth/logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Student Dashboard</h1>
            <div class="user-info">
                <span>Student: <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="../auth/logout.php" class="btn btn-secondary btn-sm">Logout</a>
            </div>
        </div>

        <?php if($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <!-- Student Info -->
        <div class="card">
            <div class="card-header">
                <h3>Student Information</h3>
            </div>
            <div class="card-body">
                <div class="form-row">
                    <div class="form-group">
                        <label>Student ID:</label>
                        <p><?php echo htmlspecialchars($dashboard_data['student_info']['student_id']); ?></p>
                    </div>
                    <div class="form-group">
                        <label>Full Name:</label>
                        <p><?php echo htmlspecialchars($dashboard_data['student_info']['full_name']); ?></p>
                    </div>
                    <div class="form-group">
                        <label>Course:</label>
                        <p><?php echo htmlspecialchars($dashboard_data['student_info']['course_code'] . ' - ' . $dashboard_data['student_info']['course_name']); ?></p>
                    </div>
                    <div class="form-group">
                        <label>Year Level:</label>
                        <p><?php echo htmlspecialchars($dashboard_data['student_info']['year_level']); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon">📅</div>
                <div class="number"><?php echo $dashboard_data['attendance_stats']['total_days']; ?></div>
                <div class="label">Total Days</div>
            </div>
            <div class="stat-card">
                <div class="icon">✅</div>
                <div class="number"><?php echo $dashboard_data['attendance_stats']['present_days']; ?></div>
                <div class="label">Present</div>
            </div>
            <div class="stat-card">
                <div class="icon">❌</div>
                <div class="number"><?php echo $dashboard_data['attendance_stats']['absent_days']; ?></div>
                <div class="label">Absent</div>
            </div>
            <div class="stat-card">
                <div class="icon">⏰</div>
                <div class="number"><?php echo $dashboard_data['attendance_stats']['late_days']; ?></div>
                <div class="label">Late</div>
            </div>
        </div>

        <!-- Mark Attendance -->
        <?php if(!$attendance_marked_today): ?>
        <div class="card">
            <div class="card-header">
                <h3>Mark Today's Attendance</h3>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status" required>
                                <option value="present">Present</option>
                                <option value="late">Late</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="notes">Notes (Optional)</label>
                            <input type="text" id="notes" name="notes" placeholder="Any additional notes...">
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" name="mark_attendance" class="btn btn-primary">Mark Attendance</button>
                    </div>
                </form>
            </div>
        </div>
        <?php else: ?>
        <div class="card">
            <div class="card-header">
                <h3>Today's Attendance</h3>
            </div>
            <div class="card-body">
                <div class="alert alert-success">
                    <strong>Attendance already marked for today!</strong>
                </div>
                <form method="POST" style="display: inline;">
                    <button type="submit" name="mark_timeout" class="btn btn-secondary">Mark Time Out</button>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <!-- Recent Attendance -->
        <div class="card">
            <div class="card-header">
                <h3>Recent Attendance Records</h3>
            </div>
            <div class="card-body">
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Time In</th>
                                <th>Time Out</th>
                                <th>Status</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($dashboard_data['attendance_records'])): ?>
                                <tr>
                                    <td colspan="5" class="text-center">No attendance records found</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach(array_slice($dashboard_data['attendance_records'], 0, 10) as $record): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y', strtotime($record['date'])); ?></td>
                                        <td><?php echo date('H:i', strtotime($record['time_in'])); ?></td>
                                        <td><?php echo $record['time_out'] ? date('H:i', strtotime($record['time_out'])) : '-'; ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $record['status']; ?>">
                                                <?php echo ucfirst($record['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($record['notes']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-center mt-2">
                    <a href="attendance.php" class="btn btn-primary">View All Records</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
