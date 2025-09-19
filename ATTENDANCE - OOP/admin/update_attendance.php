<?php
session_start();
require_once '../classes/Admin.php';
require_once '../classes/Attendance.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $attendance_id = $_POST['attendance_id'];
    $status = $_POST['status'];
    $notes = $_POST['notes'];
    
    $attendance = new Attendance();
    $result = $attendance->updateAttendance($attendance_id, $status, $notes);
    
    if($result['success']) {
        header('Location: attendance.php?message=' . urlencode($result['message']) . '&type=success');
    } else {
        header('Location: attendance.php?message=' . urlencode($result['message']) . '&type=error');
    }
    exit;
}

header('Location: attendance.php');
exit;
?>
