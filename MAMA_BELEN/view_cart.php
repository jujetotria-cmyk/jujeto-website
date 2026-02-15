<?php 
include 'auth.php'; 
redirect_if_not_logged_in(); 
include 'db.php'; 
include 'includes/header.php'; 
?>

<section style="max-width: 1000px; margin: 30px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.05);">
  <h2 style="font-size: 2rem; color: #333; margin-bottom: 20px;">🛒 Your Cart</h2>
  <?php
  $user_id = $_SESSION['user_id'];
  $res = $conn->query("SELECT c.id, p.name, p.price, c.quantity FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = '$user_id'");
  $total = 0;
  ?>
  <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
    <tr style="background: #ffe6e0;">
      <th style="padding: 10px;">Product</th>
      <th style="padding: 10px;">Price</th>
      <th style="padding: 10px;">shipping</th>
      <th style="padding: 10px;">Qty</th>
      <th style="padding: 10px;">Subtotal</th>
      <th style="padding: 10px;">Action</th>
    </tr>
    <?php while ($row = $res->fetch_assoc()): 
      $subtotal = ($row['price'] * $row['quantity'])+50;
      $total += $subtotal;
    ?>
    <tr>
      <td style="padding: 10px; border-bottom: 1px solid #eee;"><?= $row['name'] ?></td>
      <td style="padding: 10px; border-bottom: 1px solid #eee;">₱<?= $row['price'] ?></td>
      <td style="padding: 10px; border-bottom: 1px solid #eee;">₱50</td>
      <td style="padding: 10px; border-bottom: 1px solid #eee;">
        <form method="POST" action="update_cart.php" style="display:inline;">
          <input type="hidden" name="cart_id" value="<?= $row['id'] ?>">
          <input type="number" name="quantity" value="<?= $row['quantity'] ?>" min="1" style="width: 60px;">
          <button type="submit" style="padding: 4px 8px;">Update</button>
        </form>
      </td>
      <td style="padding: 10px; border-bottom: 1px solid #eee;">₱<?= $subtotal ?></td>
      <td style="padding: 10px; border-bottom: 1px solid #eee;">
        <form method="POST" action="delete_cart_item.php" style="display:inline;">
          <input type="hidden" name="cart_id" value="<?= $row['id'] ?>">
          <button type="submit" style="padding: 4px 8px; background: #ff704d; color: white; border: none; border-radius: 6px;">Delete</button>
        </form>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
  <h3 style="margin-top: 20px; color: #444;">Total: ₱<?= $total ?></h3>

  <form method="POST" action="place_order.php" style="margin-top: 30px;">
    <textarea name="address" placeholder="Delivery Address" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #ccc;"></textarea>
    <button type="submit" style="margin-top: 10px; padding: 10px 20px; background: #ff704d; color: white; border: none; border-radius: 6px;">Place Order</button>
  </form>
</section>

<?php include 'includes/footer.php'; ?>
