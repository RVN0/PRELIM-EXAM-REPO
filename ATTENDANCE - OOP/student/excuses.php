<?php
session_start();
require_once '../classes/Student.php';
require_once '../classes/Excuse.php';

// Check if user is logged in and is student
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../auth/login.php');
    exit;
}

$student = new Student();
$student->findById($_SESSION['user_id']);

// Ensure we have student's DB id in session (similar to student dashboard usage)
if (!isset($_SESSION['student_db_id'])) {
    $_SESSION['student_db_id'] = $student->getStudentDatabaseId();
}

$excuse = new Excuse();
$message = '';
$message_type = '';

// Handle submit excuse
if(isset($_POST['submit_excuse'])) {
    $subject = trim($_POST['subject']);
    $date_from = !empty($_POST['date_from']) ? $_POST['date_from'] : null;
    $date_to = !empty($_POST['date_to']) ? $_POST['date_to'] : null;

    if(empty($subject)) {
        $message = 'Subject is required.';
        $message_type = 'error';
    } else if(!isset($_FILES['pdf']) || $_FILES['pdf']['error'] !== UPLOAD_ERR_OK) {
        $message = 'PDF file is required.';
        $message_type = 'error';
    } else {
        $file = $_FILES['pdf'];
        $maxSize = 5 * 1024 * 1024; // 5MB
        $allowedExt = 'pdf';

        // Basic checks: size and extension
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if($ext !== $allowedExt) {
            $message = 'Only PDF files are allowed.';
            $message_type = 'error';
        } else if($file['size'] > $maxSize) {
            $message = 'File too large. Max 5MB.';
            $message_type = 'error';
        } else {
            // Validate MIME using finfo if available
            $mimeOk = true;
            if(function_exists('finfo_open')) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $file['tmp_name']);
                finfo_close($finfo);
                if($mime !== 'application/pdf') {
                    $mimeOk = false;
                }
            }

            if(!$mimeOk) {
                $message = 'Invalid file type.';
                $message_type = 'error';
            } else {
                // Ensure upload directory exists
                $uploadDir = realpath(__DIR__ . '/..');
                $relativeDir = '/uploads/excuses';
                $targetDir = $uploadDir . $relativeDir;
                if(!is_dir($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }

                // Create unique filename
                $unique = uniqid('excuse_', true);
                $safeSubject = preg_replace('/[^a-zA-Z0-9_-]/', '_', strtolower($subject));
                $filename = $unique . '_' . $safeSubject . '.pdf';
                $targetPath = $targetDir . '/' . $filename;

                if(move_uploaded_file($file['tmp_name'], $targetPath)) {
                    // Store relative path from web root
                    $filePathForDb = 'uploads/excuses/' . $filename;
                    $result = $excuse->create($_SESSION['student_db_id'], $subject, $filePathForDb, $date_from, $date_to);
                    $message = $result['message'];
                    $message_type = $result['success'] ? 'success' : 'error';
                    if($result['success']) {
                        header('Location: excuses.php?message=' . urlencode($message) . '&type=' . $message_type);
                        exit;
                    }
                } else {
                    $message = 'Failed to upload file.';
                    $message_type = 'error';
                }
            }
        }
    }
}

// Handle URL messages
if(isset($_GET['message'])) {
    $message = $_GET['message'];
    $message_type = $_GET['type'] ?? 'info';
}

$my_excuses = $excuse->getByStudent($_SESSION['student_db_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Excuse Letters - Attendance System</title>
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
            <li><a href="attendance.php">My Attendance</a></li>
            <li><a href="excuses.php" class="active">My Excuse Letters</a></li>
            <li><a href="../auth/logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>My Excuse Letters</h1>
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

        <div class="card">
            <div class="card-header">
                <h3>Submit New Excuse Letter</h3>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <input type="text" id="subject" name="subject" required placeholder="e.g., Medical Leave">
                        </div>
                        <div class="form-group">
                            <label for="date_from">Date From</label>
                            <input type="date" id="date_from" name="date_from">
                        </div>
                        <div class="form-group">
                            <label for="date_to">Date To</label>
                            <input type="date" id="date_to" name="date_to">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group" style="flex: 1 1 100%">
                            <label for="pdf">Upload PDF</label>
                            <input type="file" id="pdf" name="pdf" accept="application/pdf" required>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" name="submit_excuse" class="btn btn-primary">Submit Excuse</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>My Submissions</h3>
            </div>
            <div class="card-body">
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Submitted</th>
                                <th>Subject</th>
                                <th>Date Range</th>
                                <th>File</th>
                                <th>Status</th>
                                <th>Admin Comment</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($my_excuses)): ?>
                                <tr>
                                    <td colspan="5" class="text-center">No excuse letters submitted yet</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($my_excuses as $e): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y H:i', strtotime($e['created_at'])); ?></td>
                                        <td><?php echo htmlspecialchars($e['subject']); ?></td>
                                        <td>
                                            <?php 
                                                $from = $e['date_from'] ? date('M d, Y', strtotime($e['date_from'])) : '-';
                                                $to = $e['date_to'] ? date('M d, Y', strtotime($e['date_to'])) : '-';
                                                echo $from . ' to ' . $to;
                                            ?>
                                        </td>
                                        <td>
                                            <?php if(!empty($e['file_path'])): ?>
                                                <a href="../<?php echo htmlspecialchars($e['file_path']); ?>" target="_blank" class="btn btn-secondary btn-sm">View PDF</a>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="status-badge status-<?php echo $e['status']; ?>">
                                                <?php echo ucfirst($e['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($e['admin_comment'] ?? ''); ?></td>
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


