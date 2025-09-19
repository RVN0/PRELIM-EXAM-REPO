<?php
session_start();
require_once '../classes/Admin.php';
require_once '../classes/Course.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$admin = new Admin();
$admin->findById($_SESSION['user_id']);

$course = new Course();
$courses = $course->getAll();

$message = '';
$message_type = '';

// Handle add course
if(isset($_POST['add_course'])) {
    $course_code = trim($_POST['course_code']);
    $course_name = trim($_POST['course_name']);
    
    if(empty($course_code) || empty($course_name)) {
        $message = 'Course code and name are required';
        $message_type = 'error';
    } else {
        $result = $course->create($course_code, $course_name);
        $message = $result['message'];
        $message_type = $result['success'] ? 'success' : 'error';
        
        if($result['success']) {
            // Refresh the page to show updated list
            header('Location: courses.php?message=' . urlencode($message) . '&type=' . $message_type);
            exit;
        }
    }
}

// Handle delete course
if(isset($_POST['delete_course'])) {
    $course_id = $_POST['course_id'];
    $result = $course->delete($course_id);
    
    $message = $result['message'];
    $message_type = $result['success'] ? 'success' : 'error';
    
    if($result['success']) {
        header('Location: courses.php?message=' . urlencode($message) . '&type=' . $message_type);
        exit;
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
    <title>Manage Courses - Attendance System</title>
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
            <li><a href="courses.php" class="active">Manage Courses</a></li>
            <li><a href="attendance.php">View Attendance</a></li>
            <li><a href="excuses.php">Excuse Letters</a></li>
            <li><a href="../auth/logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Manage Courses</h1>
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

        <!-- Add Course Form -->
        <div class="card">
            <div class="card-header">
                <h3>Add New Course</h3>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="course_code">Course Code</label>
                            <input type="text" id="course_code" name="course_code" required 
                                   placeholder="e.g., CS101" maxlength="20"
                                   value="<?php echo isset($_POST['course_code']) ? htmlspecialchars($_POST['course_code']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="course_name">Course Name</label>
                            <input type="text" id="course_name" name="course_name" required 
                                   placeholder="e.g., Computer Science"
                                   value="<?php echo isset($_POST['course_name']) ? htmlspecialchars($_POST['course_name']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" name="add_course" class="btn btn-primary">Add Course</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Courses List -->
        <div class="card">
            <div class="card-header">
                <h3>Available Courses (<?php echo count($courses); ?> courses)</h3>
            </div>
            <div class="card-body">
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Course Code</th>
                                <th>Course Name</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($courses)): ?>
                                <tr>
                                    <td colspan="4" class="text-center">No courses found. Add your first course above.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($courses as $course_data): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($course_data['course_code']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($course_data['course_name']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($course_data['created_at'])); ?></td>
                                        <td>
                                            <button onclick="editCourse(<?php echo $course_data['id']; ?>, '<?php echo htmlspecialchars($course_data['course_code']); ?>', '<?php echo htmlspecialchars($course_data['course_name']); ?>')" 
                                                    class="btn btn-secondary btn-sm">Edit</button>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this course? This action cannot be undone if students are enrolled.');">
                                                <input type="hidden" name="course_id" value="<?php echo $course_data['id']; ?>">
                                                <button type="submit" name="delete_course" class="btn btn-danger btn-sm">Delete</button>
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

    <!-- Edit Course Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Course</h3>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <form id="editForm" method="POST" action="update_course.php">
                <input type="hidden" id="course_id" name="course_id">
                <div class="form-group">
                    <label for="edit_course_code">Course Code</label>
                    <input type="text" id="edit_course_code" name="course_code" required maxlength="20">
                </div>
                <div class="form-group">
                    <label for="edit_course_name">Course Name</label>
                    <input type="text" id="edit_course_name" name="course_name" required>
                </div>
                <div class="form-actions">
                    <button type="button" onclick="closeModal()" class="btn btn-secondary">Cancel</button>
                    <button type="submit" name="update_course" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function editCourse(id, courseCode, courseName) {
            document.getElementById('course_id').value = id;
            document.getElementById('edit_course_code').value = courseCode;
            document.getElementById('edit_course_name').value = courseName;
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
