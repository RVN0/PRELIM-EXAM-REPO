<?php
session_start();
require_once '../classes/Admin.php';
require_once '../classes/Attendance.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$admin = new Admin();
$admin->findById($_SESSION['user_id']);

$attendance = new Attendance();
$dashboard_data = $admin->getDashboardData();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Attendance System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dashboard">
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Admin Panel</h2>
            <p>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
        </div>
        <ul class="sidebar-nav">
            <li><a href="dashboard.php" class="active">Dashboard</a></li>
            <li><a href="students.php">Manage Students</a></li>
            <li><a href="courses.php">Manage Courses</a></li>
            <li><a href="attendance.php">View Attendance</a></li>
            <li><a href="excuses.php">Excuse Letters</a></li>
            <li><a href="../auth/logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Dashboard Overview</h1>
            <div class="user-info">
                <span>Admin: <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="../auth/logout.php" class="btn btn-secondary btn-sm">Logout</a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon">👥</div>
                <div class="number"><?php echo $dashboard_data['total_students']; ?></div>
                <div class="label">Total Students</div>
            </div>
            <div class="stat-card">
                <div class="icon">📅</div>
                <div class="number"><?php echo $dashboard_data['total_attendance_today']; ?></div>
                <div class="label">Today's Attendance</div>
            </div>
            <div class="stat-card">
                <div class="icon">✅</div>
                <div class="number"><?php echo $dashboard_data['attendance_stats']['total_present']; ?></div>
                <div class="label">Total Present</div>
            </div>
            <div class="stat-card">
                <div class="icon">❌</div>
                <div class="number"><?php echo $dashboard_data['attendance_stats']['total_absent']; ?></div>
                <div class="label">Total Absent</div>
            </div>
        </div>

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
                                <th>Student</th>
                                <th>Student ID</th>
                                <th>Date</th>
                                <th>Time In</th>
                                <th>Time Out</th>
                                <th>Status</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($dashboard_data['recent_attendance'])): ?>
                                <tr>
                                    <td colspan="7" class="text-center">No attendance records found</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($dashboard_data['recent_attendance'] as $record): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($record['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($record['student_number']); ?></td>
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
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">
                <h3>Quick Actions</h3>
            </div>
            <div class="card-body">
                <div class="form-actions">
                    <a href="students.php" class="btn btn-primary">Manage Students</a>
                    <a href="courses.php" class="btn btn-secondary">Manage Courses</a>
                    <a href="attendance.php" class="btn btn-success">View All Attendance</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
