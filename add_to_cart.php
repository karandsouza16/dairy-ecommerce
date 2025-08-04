<?php
session_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $name = $_POST['name'];
    $price = (float)$_POST['price'];
    $image = $_POST['image'];
    $quantity = (int)$_POST['quantity'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += $quantity;
    } else {
        _SESSION['cart'][$product_id] = [
    'name' => $row['name'],
    'price' => $row['price'],
    'quantity' => 1,
    'image' => $row['image'] 
        ];
    }

    // ✅ Set success message to show as toast after redirect
    $_SESSION['success'] = "✅ '{$name}' added to your cart.";

    // ✅ Redirect back to referring page or fallback to products.php
    $redirectUrl = $_SERVER['HTTP_REFERER'] ?? 'products.php';
    header("Location: $redirectUrl");
    exit();
}
?>
