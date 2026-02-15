<?php
include 'auth.php';
redirect_if_not_logged_in();
include 'db.php';

$user_id = $_SESSION['user_id'];
$address = $_POST['address'];

// Create order entry
$conn->query("INSERT INTO orders (user_id, status, total, created_at) VALUES ('$user_id', 'Pending', 0, NOW())");
$order_id = $conn->insert_id;

// Fetch cart items
$res = $conn->query("SELECT * FROM cart WHERE user_id = '$user_id'");
$total = 0;
while ($item = $res->fetch_assoc()) {
    $product_id = $item['product_id'];
    $quantity = $item['quantity'];
    $product = $conn->query("SELECT price FROM products WHERE id = '$product_id'")->fetch_assoc();
    $subtotal = $product['price'] * $quantity;
    $total += $subtotal;
    $conn->query("INSERT INTO order_items (order_id, product_id, quantity) VALUES ('$order_id', '$product_id', '$quantity')");
}

// Update total
$conn->query("UPDATE orders SET total = '$total' WHERE id = '$order_id'");

// Clear cart
$conn->query("DELETE FROM cart WHERE user_id = '$user_id'");

header("Location: user_dashboard.php");
?>