<?php
require_once '../includes/config.php';

// Destroy all session data
session_destroy();

// Redirect to login page
setSuccessMessage('You have been logged out successfully.');
header('Location: ../index.php');
exit();
?>
