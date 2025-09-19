<?php
session_start();

// If the user is logged in, send them to their dashboard
if (isset($_SESSION['user_id'], $_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header('Location: admin/dashboard.php');
        exit;
    }

    header('Location: student/dashboard.php');
    exit;
}

// Otherwise, go straight to login
header('Location: auth/login.php');
exit;
