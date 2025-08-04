<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_logged_in']) || !isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch stats
$productCount = 0;
$totalOrders = 0;
$cancelledOrders = 0;

$productResult = $conn->query("SELECT COUNT(*) AS total FROM products");
if ($productResult) {
    $productCount = $productResult->fetch_assoc()['total'];
}

$orderResult = $conn->query("SELECT COUNT(*) AS total FROM orders");
if ($orderResult) {
    $totalOrders = $orderResult->fetch_assoc()['total'];
}

$cancelResult = $conn->query("SELECT COUNT(*) AS total FROM orders WHERE status = 'Cancelled'");
if ($cancelResult) {
    $cancelledOrders = $cancelResult->fetch_assoc()['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0; padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #0f1115;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .dashboard {
            width: 90%;
            max-width: 1100px;
            background: rgba(255, 255, 255, 0.05);
            padding: 40px;
            border-radius: 16px;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        }

        .dashboard h2 {
            text-align: center;
            font-size: 28px;
            margin-bottom: 30px;
            color: #f5f5f5;
        }

        .stats {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: space-between;
            margin-bottom: 40px;
        }

        .stat-box {
            flex: 1;
            min-width: 220px;
            background: linear-gradient(135deg, #1e2024, #26282e);
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #2e3035;
            text-align: center;
            transition: transform 0.2s ease, box-shadow 0.3s;
        }

        .stat-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.1);
        }

        .stat-box h3 {
            font-size: 16px;
            color: #aaa;
            margin-bottom: 8px;
        }

        .stat-box p {
            font-size: 28px;
            font-weight: bold;
            color: #fff;
        }

        .buttons {
            display: flex;
            justify-content: center;
            gap: 40px;
        }

        .buttons a {
            padding: 14px 28px;
            background: #4f46e5;
            color: #fff;
            text-decoration: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 500;
            transition: background 0.3s ease;
        }

        .buttons a:hover {
            background: #3730a3;
        }

        .logout {
            margin-top: 50px;
            text-align: center;
        }

        .logout a {
            color: #f87171;
            font-weight: bold;
            text-decoration: none;
        }

        .logout a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .stats {
                flex-direction: column;
                align-items: center;
            }

            .buttons {
                flex-direction: column;
                gap: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <h2> Admin Dashboard</h2>

        <div class="stats">
            <div class="stat-box">
                <h3>Total Products</h3>
                <p><?= $productCount ?></p>
            </div>
            <div class="stat-box">
                <h3>Total Orders</h3>
                <p><?= $totalOrders ?></p>
            </div>
            <div class="stat-box">
                <h3>Cancelled Orders</h3>
                <p><?= $cancelledOrders ?></p>
            </div>
        </div>

        <div class="buttons">
            <a href="manage-products.php"> Manage Products</a>
            <a href="orders.php"> Manage Orders</a>
        </div>

        <div class="logout">
            <a href="logout.php"> Logout</a>
        </div>
    </div>
</body>
</html>
