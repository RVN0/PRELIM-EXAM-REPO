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

// Handle date filtering
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : null;
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : null;

$attendance_records = $attendance->getStudentAttendance($_SESSION['student_db_id']);
$attendance_stats = $attendance->getStudentAttendanceStats($_SESSION['student_db_id']);

// Filter records if dates are provided
if($date_from || $date_to) {
    $filtered_records = [];
    foreach($attendance_records as $record) {
        $record_date = $record['date'];
        if($date_from && $record_date < $date_from) continue;
        if($date_to && $record_date > $date_to) continue;
        $filtered_records[] = $record;
    }
    $attendance_records = $filtered_records;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Attendance - Attendance System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dashboard">
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Student Portal</h2>
            <p>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
        </div>
        <ul class="sidebar-nav">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="attendance.php" class="active">My Attendance</a></li>
            <li><a href="excuses.php">My Excuse Letters</a></li>
            <li><a href="../auth/logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>My Attendance Records</h1>
            <div class="user-info">
                <span>Student: <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="../auth/logout.php" class="btn btn-secondary btn-sm">Logout</a>
            </div>
        </div>

        <!-- Attendance Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon">📅</div>
                <div class="number"><?php echo $attendance_stats['total_days']; ?></div>
                <div class="label">Total Days</div>
            </div>
            <div class="stat-card">
                <div class="icon">✅</div>
                <div class="number"><?php echo $attendance_stats['present_days']; ?></div>
                <div class="label">Present</div>
            </div>
            <div class="stat-card">
                <div class="icon">❌</div>
                <div class="number"><?php echo $attendance_stats['absent_days']; ?></div>
                <div class="label">Absent</div>
            </div>
            <div class="stat-card">
                <div class="icon">⏰</div>
                <div class="number"><?php echo $attendance_stats['late_days']; ?></div>
                <div class="label">Late</div>
            </div>
        </div>

        <!-- Filter Form -->
        <div class="card">
            <div class="card-header">
                <h3>Filter Records</h3>
            </div>
            <div class="card-body">
                <form method="GET" class="form-row">
                    <div class="form-group">
                        <label for="date_from">From Date</label>
                        <input type="date" id="date_from" name="date_from" 
                               value="<?php echo $date_from; ?>">
                    </div>
                    <div class="form-group">
                        <label for="date_to">To Date</label>
                        <input type="date" id="date_to" name="date_to" 
                               value="<?php echo $date_to; ?>">
                    </div>
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="attendance.php" class="btn btn-secondary">Clear</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Attendance Records -->
        <div class="card">
            <div class="card-header">
                <h3>Attendance Records (<?php echo count($attendance_records); ?> records)</h3>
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
                            <?php if(empty($attendance_records)): ?>
                                <tr>
                                    <td colspan="5" class="text-center">No attendance records found</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($attendance_records as $record): ?>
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
            </div>
        </div>
    </div>
</body>
</html>
