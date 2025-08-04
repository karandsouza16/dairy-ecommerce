<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Products</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #0f1115;
            color: #fff;
            padding: 40px;
        }
        h2 {
            text-align: center;
            font-size: 30px;
            margin-bottom: 30px;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .top-bar a {
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            background-color: #4f46e5;
            color: #fff;
            font-weight: 600;
            transition: 0.3s;
        }
        .top-bar a:hover {
            background-color: #3730a3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 0 12px rgba(255, 255, 255, 0.03);
        }
        th, td {
            padding: 14px;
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
            background: #1f2129;
        }
        img {
            width: 60px;
            height: auto;
            border-radius: 5px;
        }
        .btn {
            padding: 8px 14px;
            text-decoration: none;
            background: #3b82f6;
            color: white;
            border-radius: 6px;
            font-size: 14px;
            display: inline-block;
            margin: 2px;
        }
        .btn:hover {
            background: #2563eb;
        }
        .btn-danger {
            background: #ef4444;
        }
        .btn-danger:hover {
            background: #dc2626;
        }
        .no-products {
            text-align: center;
            margin-top: 50px;
            font-size: 18px;
            color: #aaa;
        }
    </style>
</head>
<body>

<h2>Manage Products</h2>

<div class="top-bar">
    <a href="dashboard.php">← Back to Dashboard</a>
    <a href="add-product.php">➕ Add New Product</a>
</div>

<?php
$sql = "SELECT p.*, COALESCE(c.name, 'Uncategorized') AS category_name
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        ORDER BY p.id ASC";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price (₹)</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td>
                    <?php if (!empty($row['image']) && file_exists("../images/" . $row['image'])): ?>
                        <img src="../images/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                    <?php else: ?>
                        <span style="color:#aaa;">No Image</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['category_name']) ?></td>
                <td><?= number_format($row['price'], 2) ?></td>
                <td><?= $row['stock'] ?></td>
                <td>
                    <a href="edit-product.php?id=<?= $row['id'] ?>" class="btn">Edit</a>
                    <a href="delete-product.php?id=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p class="no-products">No products found.</p>
<?php endif; ?>

</body>
</html>
