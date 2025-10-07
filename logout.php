<?php
require_once 'includes/auth.php';

logoutUser();

$_SESSION['success'] = 'You have been logged out successfully.';
header('Location: login.php');
exit;
?>
