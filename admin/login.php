<?php
session_start();

// Hardcoded credentials
$admin_username = "admin";
$admin_password = "admin123";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === $admin_username && $password === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
         $_SESSION['admin_id'] = 1;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = " Invalid credentials!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <style>
        body {
            background-color: #111;
            color: #f2f2f2;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
        }
        .login-container {
            max-width: 420px;
            margin: 90px auto;
            background-color: #1e1e1e;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.5);
            text-align: center;
        }
        .logo {
            max-width: 120px;
            margin-bottom: 20px;
        }
        h2 {
            margin-bottom: 30px;
            color: #fff;
        }
        form {
            text-align: left;
        }
        form label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
        }
        form input[type="text"],
        form input[type="password"] {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: none;
            background-color: #2a2a2a;
            color: #fff;
            margin-bottom: 20px;
        }
        form button {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            border: none;
            border-radius: 6px;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
        }
        form button:hover {
            background-color: #0069d9;
        }
        .error {
            color: #ff4d4d;
            margin-bottom: 15px;
            font-weight: bold;
        }
        
    </style>
</head>
<body>

<div class="login-container">
    <img src="../images/logoadmin.png" alt="Admin Logo" class="logo">
    <h2> Admin Login</h2>

    <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="post">
        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>

    
    </form>
</div>

</body>
</html>
