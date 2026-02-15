<?php session_start(); ?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/db.php'; ?>

<?php
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $_SESSION['cart'][] = $product_id;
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
    <h1 class="text-center mb-4">Your Cart</h1>
    <div class="row">
        <?php if (!empty($cart_items)): ?>
            <div class="col-md-8">
                <?php foreach ($cart_items as $item): ?>
                    <div class="card mb-3">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="../assets/images/<?php echo $item['image']; ?>" class="img-fluid rounded-start" alt="<?php echo $item['name']; ?>">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo $item['name']; ?></h5>
                                    <p class="card-text">$<?php echo $item['price']; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Order Summary</h5>
                        <p class="card-text">Total: $<?php echo $total; ?></p>
                        <a href="checkout.php" class="btn btn-success w-100">Checkout</a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <p class="text-center">Your cart is empty.</p>
        <?php endif; ?>
    </div>
</main>

<?php include '../includes/footer.php'; ?>