<?php
include 'auth.php';
redirect_if_not_logged_in();
include 'db.php';
include 'includes/header.php';

$total_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'")->fetch_assoc()['count'];
$total_delivery = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'delivery'")->fetch_assoc()['count'];
$total_income = $conn->query("SELECT SUM(total) as income FROM orders")->fetch_assoc()['income'];
$top_sale = $conn->query("SELECT p.name, SUM(oi.quantity) as qty FROM order_items oi JOIN products p ON oi.product_id = p.id GROUP BY product_id ORDER BY qty DESC LIMIT 1")->fetch_assoc();
?>
<section style="max-width: 1000px; margin: 30px auto; background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.05);">
  <h2 style="font-size: 2rem; color: #333; margin-bottom: 30px;">📊 Admin Dashboard</h2>
  <div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: space-between;">
    <div style="flex: 1; min-width: 200px; background: #fff5f0; padding: 20px; border-radius: 12px; text-align: center;">
      <h3>Total Users</h3>
      <p style="font-size: 1.8rem; font-weight: bold; color: #ff704d;">👤 <?= $total_users ?></p>
    </div>
    <div style="flex: 1; min-width: 200px; background: #f0fff5; padding: 20px; border-radius: 12px; text-align: center;">
      <h3>Total Delivery</h3>
      <p style="font-size: 1.8rem; font-weight: bold; color: #28a745;">🚚 <?= $total_delivery ?></p>
    </div>
    <div style="flex: 1; min-width: 200px; background: #f0f5ff; padding: 20px; border-radius: 12px; text-align: center;">
      <h3>Total Income</h3>
      <p style="font-size: 1.8rem; font-weight: bold; color: #3366cc;">₱<?= number_format($total_income, 2) ?></p>
    </div>
    <div style="flex: 1 100%; background: #fffbe6; padding: 20px; border-radius: 12px; text-align: center; margin-top: 20px;">
      <h3>Top Selling Item</h3>
      <p style="font-size: 1.6rem; font-weight: bold; color: #d48806;">
        🍽 <?= $top_sale ? $top_sale['name'] . " (" . $top_sale['qty'] . ")" : 'N/A' ?>
      </p>
    </div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>