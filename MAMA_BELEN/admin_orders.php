<?php
include 'auth.php';
redirect_if_not_logged_in();
include 'db.php';
include 'includes/header.php';
$res = $conn->query("SELECT o.*, u.name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
?>
<section style="max-width: 1000px; margin: 30px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.05);">
  <h2 style="font-size: 2rem; color: #333; margin-bottom: 20px;">📦 All Orders</h2>
  <table style="width: 100%; border-collapse: collapse;">
    <thead>
      <tr style="background: #ffe6e0;">
        <th style="padding: 12px;">Order ID</th>
        <th style="padding: 12px;">Customer</th>
        <th style="padding: 12px;">Status</th>
        <th style="padding: 12px;">Total</th>
        <th style="padding: 12px;">Date</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $res->fetch_assoc()): ?>
        <tr style="border-bottom: 1px solid #eee;">
          <td style="padding: 10px;">#<?= $row['id'] ?></td>
          <td style="padding: 10px;"><?= htmlspecialchars($row['name']) ?></td>
          <td style="padding: 10px; color: <?= $row['status'] == 'pending' ? '#ff704d' : '#28a745'; ?>; font-weight: bold;">
            <?= ucfirst($row['status']) ?>
          </td>
          <td style="padding: 10px;">₱<?= number_format($row['total']+50, 2) ?></td>
          <td style="padding: 10px;"><?= date('F j, Y', strtotime($row['created_at'])) ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</section>
<?php include 'includes/footer.php'; ?>