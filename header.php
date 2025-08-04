<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'includes/db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dairy Shop</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<div style="padding: 10px; text-align: right;">
    <?php if (isset($_SESSION['user_name'])): ?>
        Welcome, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong> |
        <a href="my-orders.php">My Orders</a> |
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="login.php">Login</a> | <a href="register.php">Register</a>
    <?php endif; ?>
</div>
