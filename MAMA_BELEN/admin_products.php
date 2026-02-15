<?php
include 'auth.php';
redirect_if_not_logged_in();
include 'db.php';
include 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_POST['image'];
    $conn->query("INSERT INTO products (name, price, image) VALUES ('$name', '$price', '$image')");
}

$products = $conn->query("SELECT * FROM products");
?>
<section style="max-width: 1000px; margin: 30px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.05);">
  <h2 style="font-size: 2rem; color: #333; margin-bottom: 20px;">🛒 Manage Products</h2>
  <form method="POST" style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 30px;">
    <input type="text" name="name" placeholder="Product Name" required style="flex: 2; padding: 10px; border-radius: 6px; border: 1px solid #ccc;">
    <input type="number" step="0.01" name="price" placeholder="Price" required style="flex: 1; padding: 10px; border-radius: 6px; border: 1px solid #ccc;">
    <input type="text" name="image" placeholder="Image URL or path" required style="flex: 2; padding: 10px; border-radius: 6px; border: 1px solid #ccc;">
    <button type="submit" style="padding: 10px 15px; background: #ff704d; color: white; border: none; border-radius: 6px;">Add Product</button>
  </form>
  <table style="width: 100%; border-collapse: collapse;">
    <thead>
      <tr style="background: #ffe6e0;">
        <th style="padding: 12px; text-align: left;">Image</th>
        <th style="padding: 12px; text-align: left;">Name</th>
        <th style="padding: 12px; text-align: left;">Price</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($p = $products->fetch_assoc()): ?>
        <tr style="border-bottom: 1px solid #eee;">
          <td style="padding: 10px;"><img src="<?= $p['image'] ?>" width="50" style="border-radius: 4px;"></td>
          <td style="padding: 10px;"><?= htmlspecialchars($p['name']) ?></td>
          <td style="padding: 10px;">₱<?= number_format($p['price'], 2) ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</section>
<?php include 'includes/footer.php'; ?>