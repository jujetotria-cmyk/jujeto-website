<?php include '../includes/auth.php'; ?>
<?php include '../includes/header1.php'; ?>
<?php include '../includes/db.php'; ?>

<?php
// Add Stock
if (isset($_POST['add_stock'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    $sql = "INSERT INTO stock (product_id, quantity) VALUES ($product_id, $quantity)";
    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success text-center'>Stock added successfully!</div>";
    } else {
        echo "<div class='alert alert-danger text-center'>Error: " . $sql . "<br>" . $conn->error . "</div>";
    }
}

// Fetch Stock
$sql = "SELECT stock.*, products.name FROM stock JOIN products ON stock.product_id = products.id";
$result = $conn->query($sql);
$stock = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $stock[] = $row;
    }
}
?>

<main class="container-fluid p-4">
    <h1 class="mb-4">Stock Management</h1>
    <div class="row">
        <div class="col-md-6">
            <h3>Add Stock</h3>
            <form action="stock.php" method="POST">
                <div class="mb-3">
                    <label for="product_id" class="form-label">Product</label>
                    <select class="form-select" id="product_id" name="product_id" required>
                        <?php
                        $sql_products = "SELECT * FROM products";
                        $result_products = $conn->query($sql_products);
                        while ($product = $result_products->fetch_assoc()):
                        ?>
                            <option value="<?php echo $product['id']; ?>"><?php echo $product['name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="quantity" class="form-label">Quantity</label>
                    <input type="number" class="form-control" id="quantity" name="quantity" required>
                </div>
                <button type="submit" name="add_stock" class="btn btn-primary w-100">Add Stock</button>
            </form>
        </div>
        <div class="col-md-6">
            <h3>Stock List</h3>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stock as $item): ?>
                        <tr>
                            <td><?php echo $item['name']; ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td>
                                <a href="#" class="btn btn-sm btn-warning">Edit</a>
                                <a href="#" class="btn btn-sm btn-danger">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>