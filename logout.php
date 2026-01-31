<?php
/**
 * Logout Page
 * Handles user logout and session cleanup
 */
require_once 'includes/auth.php';

// Perform logout
logout();

// Redirect to home page
header("Location: index.php");
exit();
?>