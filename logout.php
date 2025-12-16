<?php
require_once 'config.php';
require_once 'includes/functions.php';
require_once 'includes/Database.php';
require_once 'includes/User.php';

$userModel = new User();
$userModel->logout();

// Redirect ke homepage
header('Location: ' . BASE_URL . '/index.php');
exit();

redirect('index.php');
