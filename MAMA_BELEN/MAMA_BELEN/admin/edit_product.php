<?php include '../includes/auth.php'; ?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/db.php'; ?>

<?php
if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$product_id = $_GET['id'];

// Fetch Product Details
$sql = "SELECT * FROM products WHERE id = $product_id";
$result = $conn->query($sql);
if ($result->num_rows === 0) {
    header("Location: products.php");
    exit();
}
$product = $result->fetch_assoc();

// Update Product
if (isset($_POST['update_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $image = $_POST['image'];

    $sql = "UPDATE products SET name = '$name', price = $price, description = '$description', image = '$image' WHERE id = $product_id";
    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success text-center'>Product updated successfully!</div>";
    } else {
        echo "<div class='alert alert-danger text-center'>Error: " . $sql . "<br>" . $conn->error . "</div>";
    }
}
?>

<main class="container mt-5">
    <h1 class="text-center mb-4">Edit Product</h1>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <form action="edit_product.php?id=<?php echo $product_id; ?>" method="POST">
                <div class="mb-3">
                    <label for="name" class="form-label">Product Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?php echo $product['name']; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="price" class="form-label">Price</label>
                    <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?php echo $product['price']; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3" required><?php echo $product['description']; ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">Image URL</label>
                    <input type="text" class="form-control" id="image" name="image" value="<?php echo $product['image']; ?>" required>
                </div>
                <button type="submit" name="update_product" class="btn btn-primary w-100">Update Product</button>
            </form>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>