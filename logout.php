<?php

session_start();

// Clear session information
$_SESSION = [];

// Destroy the session
session_destroy();

// Redirect to login page
header("Location: login.php");

exit();

?>