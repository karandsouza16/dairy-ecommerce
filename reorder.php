<?php
session_start();
include 'includes/db.php';

if (!isset($_POST['order_id']) || !isset($_SESSION['user_id'])) {
    header("Location: my-orders.php");
    exit();
}

$order_id = $_POST['order_id'];
$user_id = $_SESSION['user_id'];

// Get original items
$item_q = $conn->prepare("
    SELECT oi.product_id, oi.quantity, oi.price, p.stock
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    JOIN orders o ON o.id = oi.order_id
    WHERE oi.order_id = ? AND o.user_id = ?
");
$item_q->bind_param("ii", $order_id, $user_id);
$item_q->execute();
$items = $item_q->get_result();

$can_reorder = true;
$total = 0;
$new_items = [];

while ($item = $items->fetch_assoc()) {
    if ($item['stock'] < $item['quantity']) {
        $can_reorder = false;
        break;
    }
    $subtotal = $item['quantity'] * $item['price'];
    $total += $subtotal;
    $new_items[] = $item;
}

if (!$can_reorder) {
    $_SESSION['toast'] = "⚠️ Reorder failed: One or more items are out of stock.";
    header("Location: my-orders.php");
    exit();
}

// Create new order
$conn->query("INSERT INTO orders (user_id, total, status, created_at) VALUES ($user_id, $total, 'Pending', NOW())");
$new_order_id = $conn->insert_id;

// Insert items & reduce stock
foreach ($new_items as $i) {
    $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ($new_order_id, {$i['product_id']}, {$i['quantity']}, {$i['price']})");
    $conn->query("UPDATE products SET stock = stock - {$i['quantity']} WHERE id = {$i['product_id']}");
}

$_SESSION['toast'] = "✅ Reorder successful! New Order ID: $new_order_id";
header("Location: my-orders.php");
exit();
?>
    