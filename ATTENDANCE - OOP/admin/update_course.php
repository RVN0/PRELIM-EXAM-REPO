<?php
session_start();
require_once '../classes/Admin.php';
require_once '../classes/Course.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $course_id = $_POST['course_id'];
    $course_code = trim($_POST['course_code']);
    $course_name = trim($_POST['course_name']);
    
    if(empty($course_code) || empty($course_name)) {
        header('Location: courses.php?message=' . urlencode('Course code and name are required') . '&type=error');
        exit;
    }
    
    $course = new Course();
    $result = $course->update($course_id, $course_code, $course_name);
    
    if($result['success']) {
        header('Location: courses.php?message=' . urlencode($result['message']) . '&type=success');
    } else {
        header('Location: courses.php?message=' . urlencode($result['message']) . '&type=error');
    }
    exit;
}

header('Location: courses.php');
exit;
?>
