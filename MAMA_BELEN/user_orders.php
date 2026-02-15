<?php
include 'auth.php';
redirect_if_not_logged_in();
include 'db.php';
include 'includes/header.php';
$user_id = $_SESSION['user_id'];
$res = $conn->query("SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY created_at DESC");
?>
<section style="max-width: 1000px; margin: 30px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.05);">
  <h2 style="font-size: 2rem; color: #333; margin-bottom: 20px;">📦 My Orders</h2>
  <table style="width: 100%; border-collapse: collapse;">
    <tr style="background: #ffe6e0;">
      <th style="padding: 10px;">Order ID</th>
      <th style="padding: 10px;">Status</th>
      <th style="padding: 10px;">Total</th>
      <th style="padding: 10px;">Date</th>
      <th style="padding: 10px;">Details</th>
    </tr>
    <?php while ($row = $res->fetch_assoc()): ?>
        
    <tr style="border-bottom: 1px solid #eee;">
      <td style="padding: 10px;">#<?= $row['id'] ?></td>
      <td style="padding: 10px; color: <?= $row['status'] == 'pending' ? '#ff704d' : '#28a745'; ?>; font-weight: bold;">
        <?= ucfirst($row['status']) ?>
      </td>
      <td style="padding: 10px;">₱<?= $row['total']+50 ?></td>
      <td style="padding: 10px;"><?= date('F j, Y', strtotime($row['created_at'])) ?></td>
      <td style="padding: 10px;"><a href="user_order_detail.php?id=<?= $row['id'] ?>" style="color: #ff704d; font-weight: bold; text-decoration: none;">View</a></td>
    </tr>
    <?php endwhile; ?>
  </table>
</section>
<?php include 'includes/footer.php'; ?>
