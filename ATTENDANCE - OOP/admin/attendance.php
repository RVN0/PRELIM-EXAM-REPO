<?php
session_start();
require_once '../classes/Admin.php';
require_once '../classes/Attendance.php';
require_once '../classes/Course.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$admin = new Admin();
$admin->findById($_SESSION['user_id']);

$attendance = new Attendance();
$course = new Course();
$courses = $course->getAll();

// Handle course filtering
$selected_course_id = isset($_GET['course_id']) ? $_GET['course_id'] : null;

$attendance_records = $attendance->getAllAttendanceByCourse($selected_course_id);
$attendance_stats = $attendance->getOverallAttendanceStats();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Attendance - Attendance System</title>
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
            <li><a href="attendance.php" class="active">View Attendance</a></li>
            <li><a href="excuses.php">Excuse Letters</a></li>
            <li><a href="../auth/logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Attendance Records</h1>
            <div class="user-info">
                <span>Admin: <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="../auth/logout.php" class="btn btn-secondary btn-sm">Logout</a>
            </div>
        </div>

        <!-- Attendance Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon">📊</div>
                <div class="number"><?php echo $attendance_stats['total_records']; ?></div>
                <div class="label">Total Records</div>
            </div>
            <div class="stat-card">
                <div class="icon">✅</div>
                <div class="number"><?php echo $attendance_stats['total_present']; ?></div>
                <div class="label">Present</div>
            </div>
            <div class="stat-card">
                <div class="icon">❌</div>
                <div class="number"><?php echo $attendance_stats['total_absent']; ?></div>
                <div class="label">Absent</div>
            </div>
            <div class="stat-card">
                <div class="icon">⏰</div>
                <div class="number"><?php echo $attendance_stats['total_late']; ?></div>
                <div class="label">Late</div>
            </div>
        </div>

        <!-- Filter Form -->
        <div class="card">
            <div class="card-header">
                <h3>Filter Records by Course</h3>
            </div>
            <div class="card-body">
                <form method="GET" class="form-row">
                    <div class="form-group">
                        <label for="course_id">Course</label>
                        <select id="course_id" name="course_id">
                            <option value="">All Courses</option>
                            <?php foreach($courses as $course_data): ?>
                                <option value="<?php echo $course_data['id']; ?>" 
                                        <?php echo ($selected_course_id == $course_data['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($course_data['course_code'] . ' - ' . $course_data['course_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="attendance.php" class="btn btn-secondary">Show All</a>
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
                                <th>Student</th>
                                <th>Student ID</th>
                                <th>Course</th>
                                <th>Date</th>
                                <th>Time In</th>
                                <th>Time Out</th>
                                <th>Status</th>
                                <th>Notes</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($attendance_records)): ?>
                                <tr>
                                    <td colspan="9" class="text-center">No attendance records found</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($attendance_records as $record): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($record['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($record['student_number']); ?></td>
                                        <td><?php echo htmlspecialchars($record['course_code'] . ' - ' . $record['course_name']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($record['date'])); ?></td>
                                        <td><?php echo date('H:i', strtotime($record['time_in'])); ?></td>
                                        <td><?php echo $record['time_out'] ? date('H:i', strtotime($record['time_out'])) : '-'; ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $record['status']; ?>">
                                                <?php echo ucfirst($record['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($record['notes']); ?></td>
                                        <td>
                                            <button onclick="editAttendance(<?php echo $record['id']; ?>, '<?php echo $record['status']; ?>', '<?php echo htmlspecialchars($record['notes']); ?>')" 
                                                    class="btn btn-secondary btn-sm">Edit</button>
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

    <!-- Edit Attendance Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Attendance</h3>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <form id="editForm" method="POST" action="update_attendance.php">
                <input type="hidden" id="attendance_id" name="attendance_id">
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="present">Present</option>
                        <option value="absent">Absent</option>
                        <option value="late">Late</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes" rows="3"></textarea>
                </div>
                <div class="form-actions">
                    <button type="button" onclick="closeModal()" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function editAttendance(id, status, notes) {
            document.getElementById('attendance_id').value = id;
            document.getElementById('status').value = status;
            document.getElementById('notes').value = notes;
            document.getElementById('editModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>
