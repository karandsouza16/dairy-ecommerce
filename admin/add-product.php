<?php 
session_start();
include '../includes/db.php';

$message = '';

// 🔹 Fetch categories for dropdown
$categories = [];
$result = $conn->query("SELECT id, name FROM categories");
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category']; // from dropdown
    $image = '';

    // Handle image upload
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "../images/";
        $imageName = basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $imageName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
            $image = $imageName;
        } else {
            $message = "❌ Failed to upload image.";
        }
    }

    if ($image !== '') {
        $sql = "INSERT INTO products (name, price, image, stock, category_id) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sdsii", $name, $price, $image, $stock, $category_id);
        if ($stmt->execute()) {
            $message = "✅ Product added successfully!";
        } else {
            $message = "❌ Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #111;
            color: #f2f2f2;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 480px;
            margin: 60px auto;
            background-color: #1e1e1e;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.6);
        }
        h2 {
            text-align: center;
            color: #fff;
            margin-top: 30px;
        }
        form label {
            display: block;
            margin-top: 15px;
            color: #ccc;
            font-weight: 500;
        }
        form input[type="text"],
        form input[type="number"],
        form input[type="file"],
        form select {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: none;
            background-color: #2a2a2a;
            color: #fff;
            margin-top: 5px;
        }
        form button {
            margin-top: 25px;
            padding: 12px;
            width: 100%;
            background-color: #28a745;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }
        form button:hover {
            background-color: #218838;
        }
        .message {
            text-align: center;
            font-weight: bold;
            color: #0f0;
            margin-top: 10px;
        }
        .back-link {
            display: inline-block;
            background-color: #6c757d;
            color: #fff;
            padding: 10px 16px;
            border-radius: 5px;
            text-decoration: none;
            margin-left: 30px;
            margin-top: 30px;
            font-size: 14px;
        }
        .back-link:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
    <h2>➕ Add Product</h2>
    <a href="manage-products.php" class="back-link">← Back to Manage Products</a>

    <div class="container">
        <?php if ($message): ?>
            <p class="message"><?= $message ?></p>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <label>Product Name:</label>
            <input type="text" name="name" required>

            <label>Price (₹):</label>
            <input type="number" step="0.01" name="price" required>

            <label>Stock:</label>
            <input type="number" name="stock" min="0" required>

            <label>Category:</label>
            <select name="category" required>
                <option value="">-- Select Category --</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>

            <label>Image:</label>
            <input type="file" name="image" accept="image/*" required>

            <button type="submit">Add Product</button>
        </form>
    </div>
</body>
</html>
