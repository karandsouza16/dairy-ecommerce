<?php include 'header.php'; ?>

<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: #f2f7ffff;
        margin: 0;
        padding: 0;
        color: #333;
    }

    h1 {
        text-align: center;
        color: #2c3e50;
        margin-top: 20px;
    }

    .view-cart-button {
        float: right;
        margin: 20px;
        padding: 10px 20px;
        background: #6c63ff;
        color: white;
        border-radius: 25px;
        text-decoration: none;
        font-weight: bold;
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
        transition: 0.3s;
    }

    .view-cart-button:hover {
        background: #5848e4;
    }

    .category-filter {
        text-align: center;
        margin: 30px 0;
    }

    .category-filter select {
        padding: 10px 15px;
        border-radius: 20px;
        border: 1px solid #ccc;
        font-size: 16px;
    }

    .product-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
        padding: 0 20px 40px;
    }

    .product-card {
        background: white;
        border-radius: 16px;
        padding: 15px;
        width: 250px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.08);
        text-align: center;
        transition: 0.3s;
    }

    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 12px rgba(0,0,0,0.1);
    }

    .product-card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-radius: 12px;
    }

    .product-card h3 {
        margin: 10px 0 5px;
        color: #34495e;
    }

    .product-card p {
        margin: 5px 0;
    }

    .product-card input[type='number'] {
        width: 60px;
        padding: 5px;
        border-radius: 10px;
        border: 1px solid #ccc;
        margin-right: 8px;
    }

    .product-card button {
        padding: 8px 16px;
        background: #6c63ff;
        color: white;
        border: none;
        border-radius: 20px;
        cursor: pointer;
        font-weight: bold;
        transition: 0.3s;
    }

    .product-image {
    width: 100%;
    max-width: 200px;
    height: auto;
    border-radius: 10px;
    object-fit: cover;
    box-shadow: 0 0 8px rgba(0,0,0,0.1);
    }

    .product-card button:hover {
        background: #5848e4;
    }

    .stock {
        font-weight: 600;
        margin: 8px 0;
    }
</style>

<h1>Dairy Products</h1>
<a href="view-cart.php" class="view-cart-button">View Cart</a>

<!-- Category Filter -->
<div class="category-filter">
    <form method="get" action="">
        <label for="category">Filter by Category:</label>
        <select name="category_id" id="category" onchange="this.form.submit()">
            <option value="">All Categories</option>
            <?php
            $catResult = $conn->query("SELECT * FROM categories");
            while ($cat = $catResult->fetch_assoc()):
            ?>
                <option value="<?php echo $cat['id']; ?>" <?php if (isset($_GET['category_id']) && $_GET['category_id'] == $cat['id']) echo 'selected'; ?>>
                    <?php echo $cat['name']; ?>
                </option>
            <?php endwhile; ?>
        </select>
    </form>
</div>

<!-- Product Grid -->
<div class="product-grid">
    <?php
    $categoryFilter = "";
    if (isset($_GET['category_id']) && !empty($_GET['category_id'])) {
        $categoryId = intval($_GET['category_id']);
        $categoryFilter = "WHERE category_id = $categoryId";
    }

    $sql = "SELECT * FROM products $categoryFilter";
    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()):
    ?>
        <div class="product-card">
            <img src="images/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="product-image">

            <h3><?php echo $row['name']; ?></h3>
            <p>₹<?php echo $row['price']; ?></p>
            <p><?php echo $row['description']; ?></p>

            <?php if ($row['stock'] > 0): ?>
                <p class="stock" style="color:green;">In Stock: <?php echo $row['stock']; ?> items</p>
                <form action="cart.php" method="post">
                    <input type="hidden" name="add_to_cart" value="1">
                    <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                    <input type="hidden" name="name" value="<?php echo $row['name']; ?>">
                    <input type="hidden" name="price" value="<?php echo $row['price']; ?>">
                    <input type="hidden" name="image" value="<?php echo $row['image']; ?>">
                    <input type="number" name="quantity" min="1" max="<?php echo $row['stock']; ?>" value="1" required>
                    <button type="submit">Add to Cart 🛒</button>
                </form>
            <?php else: ?>
                <p class="stock" style="color:red;">❌ Out of Stock</p>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
</div>
