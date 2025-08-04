<?php 
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

$id = $_GET['id'] ?? null;
if (!$id || !is_numeric($id)) {
    die("Invalid Product ID.");
}

// Fetch product details
$product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();
if (!$product) {
    die("Product not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $image = $product['image']; // Default image

    // Update image only if a new one is uploaded
    if (!empty($_FILES['image']['name'])) {
        $image = basename($_FILES['image']['name']);
        $targetPath = "../images/" . $image;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            echo "Error uploading image.";
            exit();
        }
    }

    // Update query with stock
    $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, stock = ?, image = ? WHERE id = ?");
    $stmt->bind_param("sdisi", $name, $price, $stock, $image, $id);
    $stmt->execute();
    $stmt->close();

    // Redirect after update
    header("Location: manage-products.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        form { max-width: 500px; margin: auto; }
        input, label { display: block; width: 100%; margin-bottom: 10px; }
        button { padding: 10px; background: green; color: white; border: none; cursor: pointer; }
        img.preview { width: 120px; margin-bottom: 10px; border-radius: 5px; }
    </style>
</head>
<body>

<h2>✏️ Edit Product</h2>
<p>
    <a href="manage-products.php" style="padding: 8px 12px; background: #007bff; color: white; text-decoration: none; border-radius: 4px;">← Back to Manage Products</a>
</p>

<form action="edit-product.php?id=<?= $product['id'] ?>" method="POST" enctype="multipart/form-data">

    <label>Name:</label>
    <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>

    <label>Price (₹):</label>
    <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($product['price']) ?>" required>

    <label>Stock:</label>
    <input type="number" name="stock" value="<?= htmlspecialchars($product['stock']) ?>" min="0" required>

    <label>Current Image:</label><br>
    <img src="../images/<?= htmlspecialchars($product['image']) ?>" alt="Current Image" class="preview"><br>

    <label>Change Image (optional):</label>
    <input type="file" name="image">

    <button type="submit">Update Product</button>
</form>

</body>
</html>
