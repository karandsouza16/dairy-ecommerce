<?php
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];

    // Prevent status change if already Cancelled
    $check = $conn->prepare("SELECT status FROM orders WHERE id = ?");
    $check->bind_param("i", $order_id);
    $check->execute();
    $res = $check->get_result()->fetch_assoc();

    if ($res['status'] != 'Cancelled') {
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $order_id);
        $stmt->execute();
    }

    header("Location: orders.php");
}
?>
