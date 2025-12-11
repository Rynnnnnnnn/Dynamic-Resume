<?php
// Start the session
session_start();

// Check if the user is logged in and has admin role
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    // Redirect to login page if not authorized
    header("Location: login.php");
    exit;
}
?>
