<?php session_start(); ?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/db.php'; ?>

<?php
if (isset($_POST['place_order'])) {
    $user_name = $_POST['user_name'];
    $location = $_POST['location'];
    $product_ids = implode(',', $_SESSION['cart']);
    $total = $_POST['total'];

    $sql = "INSERT INTO orders (product_ids, total, user_name, location) VALUES ('$product_ids', $total, '$user_name', '$location')";
    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success text-center'>Order placed successfully!</div>";
        $_SESSION['cart'] = [];
    } else {
        echo "<div class='alert alert-danger text-center'>Error: " . $sql . "<br>" . $conn->error . "</div>";
    }
}

$cart_items = [];
$total = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $product_id) {
        $sql = "SELECT * FROM products WHERE id = $product_id";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $item = $result->fetch_assoc();
            $cart_items[] = $item;
            $total += $item['price'];
        }
    }
}
?>

<main class="container mt-5">
    <h1 class="text-center mb-4">Checkout</h1>
    <div class="row">
        <div class="col-md-6">
            <h3>Order Summary</h3>
            <ul class="list-group mb-4">
                <?php foreach ($cart_items as $item): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <?php echo $item['name']; ?>
                        <span>$<?php echo $item['price']; ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <h4>Total: $<?php echo $total; ?></h4>
        </div>
        <div class="col-md-6">
            <h3>Delivery Details</h3>
            <form action="checkout.php" method="POST">
                <div class="mb-3">
                    <label for="user_name" class="form-label">Your Name</label>
                    <input type="text" class="form-control" id="user_name" name="user_name" required>
                </div>
                <div class="mb-3">
                    <label for="location" class="form-label">Delivery Location</label>
                    <textarea class="form-control" id="location" name="location" rows="3" required></textarea>
                </div>
                <input type="hidden" name="total" value="<?php echo $total; ?>">
                <button type="submit" name="place_order" class="btn btn-success w-100">Place Order</button>
            </form>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>