<?php 
session_start();

if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f4f7fc;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 40px;
        }

        .checkout-container {
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 700px;
        }

        h2 {
            margin-top: 0;
            font-size: 24px;
            color: #333;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
            text-align: center;
        }

        th {
            background-color: #f0f4ff;
            color: #444;
        }

        input[type=text],
        textarea,
        select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            margin-top: 8px;
            margin-bottom: 16px;
            box-sizing: border-box;
        }

        button {
            background-color: #007bff;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
        }

        .back-btn button {
            background-color: #6c757d;
        }

        .back-btn button:hover {
            background-color: #5a6268;
        }

        .total {
            font-size: 18px;
            font-weight: 600;
            text-align: right;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="checkout-container">
        <h2>🧾 Checkout</h2>
        
        <table>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
            <?php
            $grand_total = 0;
            foreach ($_SESSION['cart'] as $item):
                $subtotal = $item['price'] * $item['quantity'];
                $grand_total += $subtotal;
            ?>
            <tr>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td>₹<?php echo number_format($item['price'], 2); ?></td>
                <td><?php echo $item['quantity']; ?></td>
                <td>₹<?php echo number_format($subtotal, 2); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <div class="total">
            Grand Total: ₹<?php echo number_format($grand_total, 2); ?>
        </div>

        <form method="post" action="place-order.php">
            <label for="address">Delivery Address:</label>
            <textarea name="address" id="address" rows="4" required></textarea>

            <label for="payment_method">Payment Method:</label>
            <select name="payment_method" id="payment_method" required>
                <option value="cod">Cash on Delivery</option>
                <option value="upi">UPI</option>
            </select>

            <button type="submit">Place Order</button>
        </form>

        <a class="back-btn" href="view-cart.php">
            <button type="button">← Back to Cart</button>
        </a>
    </div>
</body>
</html>
