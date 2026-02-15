<?php
include 'auth.php';
redirect_if_not_logged_in();
include 'db.php';
include 'includes/header.php';

$res = $conn->query("SELECT o.*, u.name FROM orders o JOIN users u ON o.user_id = u.id WHERE o.status != 'Delivered' ORDER BY o.created_at DESC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $conn->query("UPDATE orders SET status = '$status' WHERE id = $order_id");
    header("Location: delivery_dashboard.php");
    exit();
}
?>
<section style="max-width: 1000px; margin: 30px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.05);">
  <h2 style="font-size: 2rem; color: #333; margin-bottom: 20px;">🚚 Delivery Dashboard</h2>
  <table style="width: 100%; border-collapse: collapse;">
    <thead>
      <tr style="background: #ffe6e0;">
        <th style="padding: 12px;">Order ID</th>
        <th style="padding: 12px;">Customer</th>
        <th style="padding: 12px;">Address</th>
        <th style="padding: 12px;">Status</th>
        <th style="padding: 12px;">Total</th>
        <th style="padding: 12px;">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $res->fetch_assoc()): ?>
        <tr style="border-bottom: 1px solid #eee;">
          <td style="padding: 10px;">#<?= $row['id'] ?></td>
          <td style="padding: 10px;"><?= htmlspecialchars($row['name']) ?></td>
           <td style="padding: 10px;">#</td>
          <td style="padding: 10px; font-weight: bold; color: <?= $row['status'] === 'Pending' ? '#ff704d' : ($row['status'] === 'Preparing' ? '#ffc107' : '#007bff'); ?>;">
            <?= $row['status'] ?>
          </td>
          <td style="padding: 10px;">₱<?= number_format($row['total']+50, 2) ?></td>
          <td style="padding: 10px;">
            <form method="POST" style="display: flex; gap: 5px; align-items: center;">
              <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
              <select name="status" style="padding: 6px; border-radius: 6px; border: 1px solid #ccc;">
                <option value="Pending" <?= $row['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                <option value="Preparing" <?= $row['status'] == 'Preparing' ? 'selected' : '' ?>>Preparing</option>
                <option value="Out for Delivery" <?= $row['status'] == 'Out for Delivery' ? 'selected' : '' ?>>Out for Delivery</option>
                <option value="Delivered" <?= $row['status'] == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
              </select>
              <button type="submit" style="padding: 6px 10px; background: #28a745; color: white; border: none; border-radius: 6px;">Update</button>
            </form>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</section>
<?php include 'includes/footer.php'; ?>
