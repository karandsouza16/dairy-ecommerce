<?php 
session_start();
include 'includes/db.php';

// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Redirect if not logged in or cart is empty
if (!isset($_SESSION['user_id']) || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$cart = $_SESSION['cart'];

// Ensure address is provided
if (!isset($_POST['address']) || trim($_POST['address']) === '') {
    echo "Address is required.";
    exit();
}

$address = trim($_POST['address']);
$payment_method = $_POST['payment_method'] ?? 'cod';
$total = 0;
$ordered_items = [];

// 🔐 Step 1: Check stock before proceeding
foreach ($cart as $product_id => $item) {
    $quantity = isset($item['quantity']) ? (int)$item['quantity'] : 0;
    if ($quantity <= 0) continue;

    $stmt = $conn->prepare("SELECT stock, name FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$product || $product['stock'] < $quantity) {
        echo "Not enough stock for product: " . htmlspecialchars($product['name'] ?? "Unknown");
        exit();
    }
}

// 🧮 Step 2: Calculate total and prepare ordered_items array
foreach ($cart as $product_id => $item) {
    $quantity = isset($item['quantity']) ? (int)$item['quantity'] : 0;
    if ($quantity <= 0) continue;

    $result = $conn->query("SELECT name, price FROM products WHERE id = $product_id");
    $row = $result->fetch_assoc();
    if (!$row) continue;

    $price = (float)$row['price'];
    $total += $price * $quantity;

    $ordered_items[] = [
        'name' => $row['name'],
        'price' => $price,
        'quantity' => $quantity
    ];
}

// 🧾 Step 3: Insert into orders table
$insert_order = $conn->prepare("INSERT INTO orders (user_id, total, address, status, created_at) VALUES (?, ?, ?, 'Pending', NOW())");
$insert_order->bind_param("ids", $user_id, $total, $address);
$insert_order->execute();
$order_id = $conn->insert_id;

// 📦 Step 4: Insert into order_items table and update stock
$insert_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
$update_stock = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

foreach ($cart as $product_id => $item) {
    $quantity = isset($item['quantity']) ? (int)$item['quantity'] : 0;
    if ($quantity <= 0) continue;

    $result = $conn->query("SELECT price FROM products WHERE id = $product_id");
    $row = $result->fetch_assoc();
    if (!$row) continue;

    $price = (float)$row['price'];

    // Insert order item
    $insert_item->bind_param("iiid", $order_id, $product_id, $quantity, $price);
    $insert_item->execute();

    // Update stock
    $update_stock->bind_param("ii", $quantity, $product_id);
    $update_stock->execute();
}

// ✅ Step 5: Clear cart and redirect
unset($_SESSION['cart']);

$_SESSION['order'] = [
    'id' => $order_id,
    'address' => $address,
    'payment_method' => $payment_method,
    'total' => $total,
    'items' => $ordered_items
];

header("Location: order-success.php");
exit();
?>
