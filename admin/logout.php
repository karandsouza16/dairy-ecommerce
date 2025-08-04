<?php
session_start();

// Only remove admin-related session data
unset($_SESSION['admin_logged_in']);
unset($_SESSION['admin_id']); // If set in the future
header("Location: login.php");
exit();
