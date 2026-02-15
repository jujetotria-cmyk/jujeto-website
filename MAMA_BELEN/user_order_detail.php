<?php
include 'auth.php';
redirect_if_not_logged_in();
include 'db.php';
include 'includes/header.php';

$order_id = $_GET['id'];
$user_id = $_SESSION['user_id'];
$order = $conn->query("SELECT * FROM orders WHERE id = '$order_id' AND user_id = '$user_id'")->fetch_assoc();
$res = $conn->query("SELECT oi.quantity, p.name, p.price FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = '$order_id'");
?>
<section style="max-width: 800px; margin: 30px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.05);">
  <h2 style="font-size: 1.8rem; margin-bottom: 10px; color: #333;">📄 Order #<?= $order['id'] ?></h2>
  <p><strong>Status:</strong> <?= ucfirst($order['status']) ?></p>
  <p><strong>Total:</strong> ₱<?= $order['total']+50 ?></p>
  <p><strong>Date:</strong> <?= date('F j, Y h:i A', strtotime($order['created_at'])) ?></p>
  <h3 style="margin-top: 20px; color: #444;">📝 Items:</h3>
  <ul style="list-style: none; padding-left: 0;">
    <?php while ($item = $res->fetch_assoc()): ?>
      <li style="padding: 8px 0; border-bottom: 1px solid #eee;">
        <?= $item['quantity'] ?> × <?= $item['name'] ?> <span style="color: #999;">(₱<?= $item['price'] ?> each)</span>
      </li>
    <?php endwhile; ?>
  </ul>
</section>
<?php include 'includes/footer.php'; ?>