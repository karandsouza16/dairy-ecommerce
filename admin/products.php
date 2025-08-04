<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';
$product_query = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Products</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background-color: #f9f9f9;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        .actions {
            margin-bottom: 15px;
            text-align: center;
        }

        .btn {
            padding: 8px 12px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin: 0 5px;
            display: inline-block;
        }

        .btn-green {
            background-color: #28a745;
        }

        .btn-danger {
            background-color: #dc3545;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #f0f0f0;
        }

        img.preview {
            width: 50px;
            height: auto;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<h2>📦 All Products</h2>

<div class="actions">
    <a class="btn btn-green" href="add-product.php">➕ Add Product</a>
    <a class="btn" href="dashboard.php">← Back to Dashboard</a>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Price (₹)</th>
        <th>Image</th>
        <th>Actions</th>
    </tr>

    <?php while ($product = $product_query->fetch_assoc()): ?>
        <tr>
            <td><?= $product['id'] ?></td>
            <td><?= htmlspecialchars($product['name']) ?></td>
            <td><?= number_format($product['price'], 2) ?></td>
            <td>
                <?php if (!empty($product['image']) && file_exists("../images/" . $product['image'])): ?>
                    <img class="preview" src="../images/<?= htmlspecialchars($product['image']) ?>" alt="Product Image">
                <?php else: ?>
                    <span style="color:gray;">No Image</span>
                <?php endif; ?>
            </td>
            <td>
                <a class="btn" href="edit-product.php?id=<?= $product['id'] ?>">✏️ Edit</a>
                <a class="btn btn-danger" href="delete-product.php?id=<?= $product['id'] ?>" onclick="return confirm('Are you sure?')">🗑️ Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>

</table>

</body>
</html>
