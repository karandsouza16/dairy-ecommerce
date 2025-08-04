<?php
session_start();
$order = $_SESSION['order'] ?? null;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Success</title>
    <meta http-equiv="refresh" content="5;url=index.php">
    <style>
        body {
            font-family: Arial;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
        }
        .container {
            background-color: white;
            padding: 30px;
            max-width: 600px;
            width: 100%;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: green;
            margin-top: 0;
        }
        ul {
            padding-left: 20px;
        }
        .btn-back {
            display: inline-block;
            margin-top: 20px;
            background-color: #007bff;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn-back:hover {
            background-color: #0056b3;
        }
        .info {
            margin-bottom: 10px;
        }
        .note {
            color: gray;
            font-size: 14px;
            margin-top: 15px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2> Thank You for Your Order!</h2>

    <?php if ($order): ?>
        <p class="info"><strong>Order ID:</strong> <?= $order['id']; ?></p>
        <p class="info"><strong>Delivery Address:</strong> <?= nl2br(htmlspecialchars($order['address'])); ?></p>
        <p class="info"><strong>Payment Method:</strong> <?= htmlspecialchars($order['payment_method']); ?></p>
        <p class="info"><strong>Total Paid:</strong> ₹<?= number_format($order['total'], 2); ?></p>

        <h3>🛒 Ordered Items:</h3>
        <ul>
            <?php foreach ($order['items'] as $item): ?>
                <li><?= htmlspecialchars($item['name']); ?> x<?= $item['quantity']; ?> — ₹<?= number_format($item['price'] * $item['quantity'], 2); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>We couldn’t retrieve your order ID, but your order was placed successfully.</p>
    <?php endif; ?>

    <p class="note">You’ll be redirected to the homepage in 10 seconds...</p>
    <a href="index.php" class="btn-back">← Continue Shopping Now</a>
</div>
</body>
</html>
