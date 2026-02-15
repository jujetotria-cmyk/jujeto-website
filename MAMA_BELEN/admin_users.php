<?php
include 'auth.php';
redirect_if_not_logged_in();
include 'db.php';
include 'includes/header.php';
$users = $conn->query("SELECT * FROM users ORDER BY role, name");
?>
<section style="max-width: 1000px; margin: 30px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.05);">
  <h2 style="font-size: 2rem; color: #333; margin-bottom: 20px;">👥 All Users</h2>
  <table style="width: 100%; border-collapse: collapse;">
    <thead>
      <tr style="background: #ffe6e0;">
        <th style="padding: 10px; text-align: left;">ID</th>
        <th style="padding: 10px; text-align: left;">Name</th>
        <th style="padding: 10px; text-align: left;">Email</th>
        <th style="padding: 10px; text-align: left;">Role</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($u = $users->fetch_assoc()): ?>
        <tr style="border-bottom: 1px solid #eee;">
          <td style="padding: 10px;"><?= $u['id'] ?></td>
          <td style="padding: 10px;"><?= htmlspecialchars($u['name']) ?></td>
          <td style="padding: 10px;"><?= htmlspecialchars($u['email']) ?></td>
          <td style="padding: 10px; color: <?= $u['role'] == 'admin' ? '#ff704d' : ($u['role'] == 'delivery' ? '#0066cc' : '#333'); ?>; font-weight: bold;">
            <?= ucfirst($u['role']) ?>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</section>
<?php include 'includes/footer.php'; ?>