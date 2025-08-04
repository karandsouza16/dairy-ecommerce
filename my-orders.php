<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_logged_in']) || !isset($_SESSION['user_id'])) {
    $_SESSION['toast'] = " Please log in to view your orders.";
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Toast message logic
$toast = '';
if (isset($_SESSION['toast'])) {
    $toast = $_SESSION['toast'];
    unset($_SESSION['toast']);
}

$orders = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
$orders->bind_param("i", $user_id);
$orders->execute();
$orders_result = $orders->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <style>
        
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 40px;
            color: #333;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .order-box {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            padding: 20px 25px;
            margin-bottom: 25px;
            transition: 0.3s;
        }

        .order-box:hover {
            box-shadow: 0 6px 16px rgba(0,0,0,0.08);
        }

        ul {
            padding-left: 20px;
        }

        .order-box h3 {
            margin-top: 0;
            color: #444;
        }

        .btn {
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            margin-top: 10px;
        }

        .btn-cancel {
            background-color: #dc3545;
            color: #fff;
        }

        .btn-reorder {
            background-color: #007bff;
            color: white;
            margin-left: 10px;
        }

        button[disabled] {
            background: #ccc !important;
            cursor: not-allowed;
        }

        .out-of-stock {
            color: red;
            font-weight: bold;
        }

        .toast {
            background: #28a745;
            color: white;
            padding: 12px 20px;
            border-radius: 6px;
            margin-bottom: 25px;
            text-align: center;
            font-weight: 500;
            animation: fadein 0.5s ease-in;
        }

        a {
            color: #007bff;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }

        @keyframes fadein {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
<div class="container">
    <div style="margin-bottom: 20px;">
        <a href="index.php" style="color: #007bff; text-decoration: none; font-weight: 500;">← Back to Products</a>
    </div>

    <?php if ($toast): ?>
        <div class="toast"><?= htmlspecialchars($toast) ?></div>
    <?php endif; ?>

    <h2> My Orders</h2>

    <?php while ($order = $orders_result->fetch_assoc()): ?>
        <div class="order-box">
            <h3>Order #<?= $order['id'] ?> | Status: <?= $order['status'] ?></h3>
            <p><strong>Total:</strong> ₹<?= number_format($order['total'], 2) ?></p>

            <ul>
                <?php
                $items = $conn->prepare("
                    SELECT oi.*, p.name, p.stock 
                    FROM order_items oi
                    JOIN products p ON oi.product_id = p.id
                    WHERE oi.order_id = ?
                ");
                $items->bind_param("i", $order['id']);
                $items->execute();
                $items_result = $items->get_result();

                $can_reorder = true;
                while ($item = $items_result->fetch_assoc()):
                    $is_out = $item['stock'] < $item['quantity'];
                    if ($is_out) $can_reorder = false;
                ?>
                    <li>
                        <?= htmlspecialchars($item['name']) ?> (Qty: <?= $item['quantity'] ?>)
                        – ₹<?= number_format($item['price'], 2) ?>
                        <?php if ($is_out): ?>
                            <span class="out-of-stock"> – Out of Stock</span>
                        <?php endif; ?>
                    </li>
                <?php endwhile; ?>
            </ul>

            <?php if ($order['status'] === 'Pending'): ?>
                <form action="cancel-order.php" method="POST" style="display:inline;">
                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                    <button type="submit" class="btn btn-cancel" onclick="return confirm('Are you sure you want to cancel this order?')">Cancel</button>
                </form>
            <?php endif; ?>

            <form action="reorder.php" method="POST" style="display:inline;">
                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                <button type="submit" class="btn btn-reorder" <?= !$can_reorder ? 'disabled title="Some items are out of stock"' : '' ?>>Reorder</button>
            </form>
        </div>
    <?php endwhile; ?>
</div>
</body>
</html>
