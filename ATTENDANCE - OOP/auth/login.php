<?php
session_start();
require_once '../classes/Student.php';
require_once '../classes/Admin.php';

$error_message = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    if(empty($username) || empty($password)) {
        $error_message = 'Please fill in all fields';
    } else {
       
        $admin = new Admin();
        if($admin->login($username, $password)) {
            $_SESSION['user_id'] = $admin->getId();
            $_SESSION['username'] = $admin->getUsername();
            $_SESSION['role'] = 'admin';
            $_SESSION['full_name'] = $admin->getFullName();
            header('Location: ../admin/dashboard.php');
            exit;
        }
        
      
        $student = new Student();
        if($student->login($username, $password)) {
            $_SESSION['user_id'] = $student->getId();
            $_SESSION['username'] = $student->getUsername();
            $_SESSION['role'] = 'student';
            $_SESSION['student_id'] = $student->getStudentId();
            $_SESSION['student_db_id'] = $student->getStudentDatabaseId();
            $_SESSION['full_name'] = $student->getFullName();
            header('Location: ../student/dashboard.php');
            exit;
        }
        
        $error_message = 'Invalid username or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Attendance System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <h1>Attendance System</h1>
                <p>Please sign in to your account</p>
            </div>
            
            <?php if($error_message): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="login-form">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required 
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary btn-full">Sign In</button>
            </form>
            
            <div class="login-footer">
                <p>No default accounts - please register first</p>
                <p><a href="register.php">Create an account here</a></p>
            </div>
        </div>
    </div>
</body>
</html>
