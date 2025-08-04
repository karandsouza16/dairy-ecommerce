<?php
session_start();

// Handle quantity update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['update_quantity'])) {
        $product_id = $_POST['product_id'];
        $quantity = (int)$_POST['quantity'];
        if ($quantity > 0 && isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] = $quantity;
        }
    }

    if (isset($_POST['remove_product'])) {
        $product_id = $_POST['product_id'];
        unset($_SESSION['cart'][$product_id]);
    }

    header("Location: view-cart.php");
    exit();
}

if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $key => $item) {
        if (!is_array($item)) {
            unset($_SESSION['cart'][$key]);
        }
    }
} else {
    $_SESSION['cart'] = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>🛒 Your Cart</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background:  #f2f7ffff;
            color: #333;
            padding: 40px;
        }

        h2 {
            text-align: center;
            color: #000000ff;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background-color: #729ef6ff;
            color: #444;
            font-weight: 600;
            padding: 14px;
            text-align: center;
        }

        td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #f0eaea;
        }

        img {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            object-fit: cover;
        }

        input[type="number"] {
            width: 60px;
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 6px;
            text-align: center;
        }

        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        .update-btn {
            background-color: #3173dfff;
            color: #fff;
        }

        .remove-btn {
            background-color: #db2e2eff;
            color: white;
        }

        .total {
            font-size: 18px;
            font-weight: bold;
            text-align: right;
            margin-top: 20px;
        }

        .actions {
            margin-top: 30px;
            text-align: right;
        }

        .back-btn {
            background-color: #1c2132ff;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            margin-right: 10px;
        }

        .checkout-btn {
            background-color: #77dd63ff;
            color: #333;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
        }

        .empty-cart {
            text-align: center;
            font-size: 16px;
            margin-top: 50px;
        }

        a {
            color: #5d5dff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

    </style>
</head>
<body>

<h2>🛒 Your Cart</h2>

<?php if (empty($_SESSION['cart'])): ?>
    <div class="empty-cart">
        <p>Your cart is empty.</p>
        <a href="index.php">← Go back to shopping</a>
    </div>
<?php else: ?>
    <table>
        <tr>
            <th>Image</th>
            <th>Product</th>
            <th>Price (₹)</th>
            <th>Quantity</th>
            <th>Total (₹)</th>
            <th>Action</th>
        </tr>

        <?php
        $grand_total = 0;
        foreach ($_SESSION['cart'] as $item):
            $subtotal = $item['price'] * $item['quantity'];
            $grand_total += $subtotal;
        ?>
        <tr>
            <td><img src="images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>"></td>
            <td><?php echo htmlspecialchars($item['name']); ?></td>
            <td>₹<?php echo number_format($item['price'], 2); ?></td>
            <td>
                <form method="post" style="display: flex; justify-content: center; align-items: center; gap: 5px;">
                    <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                    <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" required>
                    <button type="submit" name="update_quantity" class="btn update-btn">Update</button>
                </form>
            </td>
            <td>₹<?php echo number_format($subtotal, 2); ?></td>
            <td>
                <form method="post">
                    <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                    <button type="submit" name="remove_product" class="btn remove-btn">Remove</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="total">Grand Total: ₹<?php echo number_format($grand_total, 2); ?></div>

    <div class="actions">
        <a href="index.php" class="back-btn">← Continue Shopping</a>
        <a href="checkout.php" class="checkout-btn">✔ Proceed to Checkout</a>
    </div>
<?php endif; ?>

</body>
</html>
