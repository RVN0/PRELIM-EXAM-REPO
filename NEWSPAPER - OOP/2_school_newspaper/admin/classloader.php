<?php  
require_once __DIR__ . '/classes/Article.php';
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/User.php';
require_once __DIR__ . '/classes/Notification.php';
require_once __DIR__ . '/classes/EditRequest.php';
require_once __DIR__ . '/classes/Category.php';

$databaseObj= new Database();
$userObj = new User();
$articleObj = new Article();
$notificationObj = new Notification();
$editRequestObj = new EditRequest();
$categoryObj = new Category();

$userObj->startSession();
?>