<?php
session_start();
include 'includes/db.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $message = "Email is already registered.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $password);
        if ($stmt->execute()) {
            $message = "Registration successful. You can now <a href='login.php'>login</a>.";
        } else {
            $message = "Something went wrong. Please try again.";
        }
        $stmt->close();
    }
    $check->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register | Dairy Ecommerce</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            height: 100vh;
        }

        .container {
            display: flex;
            width: 100%;
        }

        .form-section {
            flex: 1;
            background: #fdf1dc;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px;
        }

        .form-box {
            background: #ffeec7;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 40px;
            max-width: 400px;
            width: 100%;
            margin-left: auto;
        }

        .form-box h2 {
            margin-bottom: 20px;
            font-size: 28px;
            color: #333;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: none;
            border-radius: 8px;
            background: #cde7d8;
            font-size: 16px;
        }

        button {
            background-color: #0b6b49;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 16px;
            width: 100%;
            cursor: pointer;
        }

        button:hover {
            background-color: #095c3f;
        }

        .message {
            color: #b12b2b;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .login-link {
            margin-top: 10px;
            text-align: center;
            font-size: 14px;
        }

        .login-link a {
            color: #333;
            text-decoration: underline;
        }

        .illustration {
            flex: 1;
            background: #fff2d6;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .illustration h1 {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #2d2d2d;
        }

        .illustration img {
            max-width: 500px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-section">
            <div class="form-box">
                <h2>Register</h2>
                <?php if (!empty($message)) echo "<p class='message'>$message</p>"; ?>
                <form method="POST" action="">
                    <input type="text" name="name" placeholder="Full Name" required>
                    <input type="email" name="email" placeholder="Email Address" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit">Register</button>
                </form>
                <div class="login-link">
                    Already have an account? <a href="login.php">Log in</a>
                </div>
            </div>
        </div>
        <div class="illustration">
            <h1>WELCOME<br>TO</h1>
            <img src="images/logoadmin.png" alt="Dairy Illustration">
        </div>
    </div>
</body>
</html>
