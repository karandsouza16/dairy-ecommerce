<?php
include 'includes/db.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dairy Products</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }

        body {
            background: #f7f7f7;
            padding: 40px;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .product-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            padding: 20px;
            transition: transform 0.2s ease-in-out;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .product-card h3 {
            font-size: 18px;
            color: #222;
        }

        .category {
            font-size: 14px;
            color: #888;
            margin: 5px 0;
        }

        .price {
            color: #28a745;
            font-weight: 600;
            font-size: 16px;
        }

        .stock {
            font-size: 13px;
            color: #666;
        }

        .description {
            font-size: 14px;
            margin-top: 10px;
            color: #444;
        }

        .add-cart-btn {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px;
            margin-top: 15px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .add-cart-btn:hover {
            background-color: #0056b3;
        }

        .top-bar {
            max-width: 1200px;
            margin: 0 auto 30px auto;
            text-align: right;
        }

        .top-bar a {
            text-decoration: none;
            background: #28a745;
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <div class="top-bar">
        <a href="cart.php">🛒 View Cart</a>
    </div>

    <h2>🧀 Explore Our Dairy Products</h2>

    <div class="product-grid">
        <?php
        $sql = "SELECT p.*, c.name AS category_name 
                FROM products p
                JOIN categories c ON p.category_id = c.id";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<div class='product-card'>";
                echo "<img src='images/" . htmlspecialchars($row['image']) . "' alt='" . htmlspecialchars($row['name']) . "'>";
                echo "<h3>" . htmlspecialchars($row['name']) . "</h3>";
                echo "<div class='category'>" . htmlspecialchars($row['category_name']) . "</div>";
                echo "<div class='price'>₹" . htmlspecialchars($row['price']) . "</div>";
                echo "<div class='stock'>In Stock: " . htmlspecialchars($row['stock']) . "</div>";
                echo "<div class='description'>" . htmlspecialchars($row['description']) . "</div>";
                echo "<a class='add-cart-btn' href='add_to_cart.php?id=" . $row['id'] . "'>➕ Add to Cart</a>";
                echo "</div>";
            }
        } else {
            echo "<p style='text-align:center;'>No products found.</p>";
        }

        $conn->close();
        ?>
    </div>
</body>
</html>
