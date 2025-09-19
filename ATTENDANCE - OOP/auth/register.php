<?php
session_start();
require_once '../classes/Student.php';
require_once '../classes/Admin.php';
require_once '../classes/Course.php';

$success_message = '';
$error_message = '';

$course = new Course();
try {
    $courses = $course->getAll();
} catch(Exception $e) {
    $courses = [];
    $error_message = 'Database not set up. Please import the database schema first.';
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if database is set up
    if(empty($courses) && strpos($error_message, 'Database not set up') !== false) {
        $error_message = 'Database not set up. Please import the database schema first.';
    } else {
        $role = $_POST['role'];
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);
        $confirm_password = trim($_POST['confirm_password']);
        $full_name = trim($_POST['full_name']);
    
    // Validation
    if(empty($username) || empty($email) || empty($password) || empty($full_name)) {
        $error_message = 'Please fill in all required fields';
    } elseif($password !== $confirm_password) {
        $error_message = 'Passwords do not match';
    } elseif(strlen($password) < 6) {
        $error_message = 'Password must be at least 6 characters long';
    } else {
        $data = [
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'full_name' => $full_name
        ];
        
        if($role === 'student') {
            $data['student_id'] = trim($_POST['student_id']);
            $data['course_id'] = trim($_POST['course_id']);
            $data['year_level'] = trim($_POST['year_level']);
            
            if(empty($data['student_id']) || empty($data['course_id']) || empty($data['year_level'])) {
                $error_message = 'Please fill in all student fields';
            } else {
                $student = new Student();
                $result = $student->register($data);
                
                if($result['success']) {
                    $success_message = $result['message'];
                } else {
                    $error_message = $result['message'];
                }
            }
        } else {
            $data['admin_id'] = trim($_POST['admin_id']);
            
            if(empty($data['admin_id'])) {
                $error_message = 'Please fill in admin ID';
            } else {
                $admin = new Admin();
                $result = $admin->register($data);
                
                if($result['success']) {
                    $success_message = $result['message'];
                } else {
                    $error_message = $result['message'];
                }
            }
        }
    }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Attendance System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="register-page">
    <div class="register-container">
        <div class="register-box">
            <div class="register-header">
                <h1>Create Account</h1>
                <p>Join the attendance system</p>
            </div>
            
            <?php if($success_message): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success_message); ?>
                    <p><a href="login.php">Click here to login</a></p>
                </div>
            <?php endif; ?>
            
            <?php if($error_message): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error_message); ?>
                    <?php if(strpos($error_message, 'Database not set up') !== false): ?>
                        <p><strong>To fix this:</strong></p>
                        <ol style="text-align: left; margin: 10px 0;">
                            <li>Open phpMyAdmin (http://localhost/phpmyadmin)</li>
                            <li>Create a database named 'attendance_system'</li>
                            <li>Import the database/schema.sql file</li>
                            <li>Refresh this page</li>
                        </ol>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="register-form">
                <div class="form-group">
                    <label for="role">Account Type</label>
                    <select id="role" name="role" required onchange="toggleFields()">
                        <option value="">Select Role</option>
                        <option value="student" <?php echo (isset($_POST['role']) && $_POST['role'] === 'student') ? 'selected' : ''; ?>>Student</option>
                        <option value="admin" <?php echo (isset($_POST['role']) && $_POST['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>
                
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
                
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" required 
                           value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>">
                </div>
                
                <!-- Student fields -->
                <div id="student-fields" style="display: none;">
                    <div class="form-group">
                        <label for="student_id">Student ID</label>
                        <input type="text" id="student_id" name="student_id" 
                               value="<?php echo isset($_POST['student_id']) ? htmlspecialchars($_POST['student_id']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="course_id">Course</label>
                        <select id="course_id" name="course_id">
                            <option value="">Select Course</option>
                            <?php foreach($courses as $course_data): ?>
                                <option value="<?php echo $course_data['id']; ?>" 
                                        <?php echo (isset($_POST['course_id']) && $_POST['course_id'] == $course_data['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($course_data['course_code'] . ' - ' . $course_data['course_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if(empty($courses)): ?>
                            <?php if(strpos($error_message, 'Database not set up') !== false): ?>
                                <small style="color: #dc3545;">Database not set up. Please import the database schema first.</small>
                            <?php else: ?>
                                <small style="color: #666;">No courses available. Please contact admin to add courses.</small>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="year_level">Year Level</label>
                        <input type="text" id="year_level" name="year_level" 
                               value="<?php echo isset($_POST['year_level']) ? htmlspecialchars($_POST['year_level']) : ''; ?>">
                    </div>
                </div>
                
                <!-- Admin fields -->
                <div id="admin-fields" style="display: none;">
                    <div class="form-group">
                        <label for="admin_id">Admin ID</label>
                        <input type="text" id="admin_id" name="admin_id" 
                               value="<?php echo isset($_POST['admin_id']) ? htmlspecialchars($_POST['admin_id']) : ''; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <button type="submit" class="btn btn-primary btn-full" <?php echo (strpos($error_message, 'Database not set up') !== false) ? 'disabled' : ''; ?>>Create Account</button>
            </form>
            
            <div class="register-footer">
                <p>Already have an account? <a href="login.php">Sign in here</a></p>
            </div>
        </div>
    </div>
    
    <script>
        function toggleFields() {
            const role = document.getElementById('role').value;
            const studentFields = document.getElementById('student-fields');
            const adminFields = document.getElementById('admin-fields');
            
            studentFields.style.display = role === 'student' ? 'block' : 'none';
            adminFields.style.display = role === 'admin' ? 'block' : 'none';
            
            // Set required attributes for all form elements
            const studentInputs = studentFields.querySelectorAll('input, select, textarea');
            const adminInputs = adminFields.querySelectorAll('input, select, textarea');
            
            studentInputs.forEach(input => {
                input.required = role === 'student';
            });
            
            adminInputs.forEach(input => {
                input.required = role === 'admin';
            });
        }
        
        // Form validation
        function validateForm() {
            const role = document.getElementById('role').value;
            const studentFields = document.getElementById('student-fields');
            const adminFields = document.getElementById('admin-fields');
            
            if (role === 'student') {
                const courseSelect = document.getElementById('course_id');
                if (!courseSelect.value) {
                    alert('Please select a course.');
                    courseSelect.focus();
                    return false;
                }
            } else if (role === 'admin') {
                const adminIdInput = document.getElementById('admin_id');
                if (!adminIdInput.value.trim()) {
                    alert('Please enter admin ID.');
                    adminIdInput.focus();
                    return false;
                }
            } else {
                alert('Please select an account type.');
                document.getElementById('role').focus();
                return false;
            }
            
            return true;
        }
        
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            toggleFields();
            
            // Add form validation on submit
            const form = document.querySelector('.register-form');
            form.addEventListener('submit', function(e) {
                if (!validateForm()) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>
