<?php
session_start();
include 'includes/db.php';

if (!isset($_POST['order_id']) || !isset($_SESSION['user_id'])) {
    header("Location: my-orders.php");
    exit();
}

$order_id = $_POST['order_id'];
$user_id = $_SESSION['user_id'];

// Check if order belongs to user and is pending
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ? AND status = 'Pending'");
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['toast'] = "❌ Invalid order or already processed.";
    header("Location: my-orders.php");
    exit();
}

// Restore stock
$item_q = $conn->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
$item_q->bind_param("i", $order_id);
$item_q->execute();
$item_r = $item_q->get_result();
while ($row = $item_r->fetch_assoc()) {
    $conn->query("UPDATE products SET stock = stock + {$row['quantity']} WHERE id = {$row['product_id']}");
}

// Update status
$conn->query("UPDATE orders SET status = 'Cancelled' WHERE id = $order_id");

$_SESSION['toast'] = "✅ Order #$order_id cancelled and stock restored.";
header("Location: my-orders.php");
exit();
 ?>