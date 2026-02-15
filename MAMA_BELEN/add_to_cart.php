<?php
include 'auth.php';
redirect_if_not_logged_in();
include 'db.php';

$product_id = $_POST['product_id'];
$quantity = $_POST['quantity'];
$user_id = $_SESSION['user_id'];

$conn->query("INSERT INTO cart (user_id, product_id, quantity) VALUES ('$user_id', '$product_id', '$quantity')");
header("Location: view_cart.php");
?>