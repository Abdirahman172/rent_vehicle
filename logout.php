<?php
// Start session
session_start();

// Destroy session
session_destroy();

// Redirect to the login page or home page
header("Location: login.php");
exit();
?>
