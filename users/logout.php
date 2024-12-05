<?php
session_start(); // Start the session if it's not already started

// Destroy the session
session_unset(); // Unset all session variables
session_destroy(); // Destroy the session

// Redirect to the homepage or login page
header("Location: /ITCS330_project/index.php");
exit;
?>
