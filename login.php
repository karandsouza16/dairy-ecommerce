<?php 
session_start();
include 'includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $name, $hashed_password);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_logged_in'] = true;
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $name;
            header("Location: index.php");
            exit;
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "No account found with that email.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login | Dairy Ecommerce</title>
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

        .error {
            color: #b12b2b;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .register-link {
            margin-top: 10px;
            text-align: center;
            font-size: 14px;
        }

        .register-link a {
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
                <h2>Login</h2>
                <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
                <form method="post">
                    <input type="email" name="email" placeholder="Email Address" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit">Login</button>
                </form>
                <div class="register-link">
                    Don't have an account? <a href="register.php">Register here</a>
                </div>
            </div>
        </div>
        <div class="illustration">
            <h1>WELCOME BACK</h1>
            <img src="images/logoadmin.png" alt="Dairy Illustration">
        </div>
    </div>
</body>
</html>
