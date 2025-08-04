<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once '../includes/db.php';

$message = "";

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $orderId = intval($_POST['order_id']);
    $status = $_POST['status'];

    // If status is being set to Cancelled, restore product stock
    if ($status === 'Cancelled') {
        $itemsQuery = $conn->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
        $itemsQuery->bind_param("i", $orderId);
        $itemsQuery->execute();
        $itemsResult = $itemsQuery->get_result();

        while ($item = $itemsResult->fetch_assoc()) {
            $updateStock = $conn->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");
            $updateStock->bind_param("ii", $item['quantity'], $item['product_id']);
            $updateStock->execute();
            $updateStock->close();
        }

        $itemsQuery->close();
    }
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $orderId);
    if ($stmt->execute()) {
        $message = "Order status updated successfully.";
    } else {
        $message = "Failed to update order status.";
    }
    $stmt->close();
}

// Fetch orders and user names
$sql = "SELECT o.id, o.user_id, o.address, o.total, o.status, o.created_at, u.name AS user_name
        FROM orders o
        JOIN users u ON o.user_id = u.id
        ORDER BY o.id DESC";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders</title>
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
            padding: 40px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 28px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .top-bar a {
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 500;
            color: #fff;
            background: #4f46e5;
            transition: 0.3s ease;
        }

        .top-bar a:hover {
            background: #3730a3;
        }

        .message {
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
            color: #4caf50;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.05);
        }

        th, td {
            padding: 16px;
            text-align: center;
            border-bottom: 1px solid #2a2d33;
        }

        th {
            background: #1c1e24;
            color: #bbb;
            font-weight: 600;
        }

        td {
            background: #17191f;
        }

        tr:hover td {
            background: #1e2027;
        }

        .cancelled {
            background-color: #4b1e1e !important;
            color: #ff6b6b;
        }

        select, button {
            padding: 8px 12px;
            border-radius: 6px;
            border: none;
            font-size: 14px;
        }

        select {
            background-color: #222;
            color: #fff;
        }

        button {
            background-color: #ffc107;
            color: #000;
            cursor: pointer;
        }

        button:hover {
            background-color: #ffca2c;
        }

        .no-action {
            color: #aaa;
            font-style: italic;
        }

        @media (max-width: 768px) {
            table {
                font-size: 14px;
            }

            .top-bar {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

<h2>Manage Orders</h2>

<div class="top-bar">
    <a href="dashboard.php">← Back to Dashboard</a>
</div>

<?php if ($message): ?>
    <div class="message"><?= $message ?></div>
<?php endif; ?>

<table>
    <tr>
        <th>Order ID</th>
        <th>User</th>
        <th>Address</th>
        <th>Total</th>
        <th>Status</th>
        <th>Placed On</th>
        <th>Action</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
        <tr class="<?= $row['status'] === 'Cancelled' ? 'cancelled' : '' ?>">
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['user_name']) ?></td>
            <td><?= htmlspecialchars($row['address']) ?></td>
            <td>₹<?= number_format($row['total'], 2) ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
            <td><?= date('d M Y, h:i A', strtotime($row['created_at'])) ?></td>
            <td>
                <?php if ($row['status'] === 'Cancelled'): ?>
                    <span class="no-action">No Action</span>
                <?php else: ?>
                    <form method="post" style="display:inline-block;">
                        <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                        <select name="status" required>
    <option value="">--Change--</option>
    <option value="Pending" <?= $row['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
    <option value="Shipped" <?= $row['status'] === 'Shipped' ? 'selected' : '' ?>>Shipped</option>
    <option value="Delivered" <?= $row['status'] === 'Delivered' ? 'selected' : '' ?>>Delivered</option>
    <option value="Cancelled" <?= $row['status'] === 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
</select>
                        <button type="submit">Update</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
