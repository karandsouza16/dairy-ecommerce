<?php
session_start();

// Only unset user session variables
unset($_SESSION['user_logged_in']);
unset($_SESSION['user_id']);
unset($_SESSION['user_name']); // Optional if used

header("Location: login.php");
exit();
