<?php include 'auth.php'; redirect_if_not_logged_in(); if ($_SESSION['role'] !== 'admin') die('Access Denied'); include 'db.php'; include 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_POST['image'];
    $conn->query("INSERT INTO products (name, price, image) VALUES ('$name', '$price', '$image')");
}
?>
<h2>Edit Menu</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Product Name" required>
    <input type="number" name="price" placeholder="Price" required>
    <input type="text" name="image" placeholder="Image URL" required>
    <button type="submit">Add Product</button>
</form>

<h3>Current Products</h3>
<ul>
<?php
$res = $conn->query("SELECT * FROM products");
while ($row = $res->fetch_assoc()) {
    echo "<li>{$row['name']} - ₱{$row['price']}</li>";
}
?>
</ul>
<?php include 'includes/footer.php'; ?>
