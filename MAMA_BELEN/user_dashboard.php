<?php 
include 'auth.php'; 
redirect_if_not_logged_in(); 
include 'db.php'; 
include 'includes/header.php'; 
?>

<section style="max-width: 1100px; margin: 30px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.05);">
  <h2 style="font-size: 2rem; margin-bottom: 10px; color: #333;">
    👋 Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
  </h2>
  <p style="margin-bottom: 30px; color: #666;">
    Explore the menu, manage your cart, and track your orders—all in one place.
  </p>

  <h3 style="margin-top: 30px; color: #444;">🍽 Our Menu</h3>
  <p>
    <a href="view_cart.php" style="text-decoration: none; color: #ff704d; font-weight: bold;">
      🛒 View Cart
    </a>
  </p>

  <div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;">
    <?php 
    $res = $conn->query("SELECT * FROM products");
    while ($row = $res->fetch_assoc()): ?>
      <div style="background: #fffaf0; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); width: 280px; text-align: center;">
        <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>" style="width:100%; border-radius: 10px;">
        <h4 style="margin: 10px 0 5px; color: #333;">🍛 <?php echo $row['name']; ?></h4>
        <p style="color: #888;">₱<?php echo $row['price']; ?></p>
        <form method="POST" action="add_to_cart.php" style="margin-top: 10px;">
          <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
          <input type="number" name="quantity" value="1" min="1" style="width: 60px; padding: 4px; margin-right: 10px;">
          <button type="submit" style="padding: 6px 12px; background: #ff704d; color: white; border: none; border-radius: 6px;">Add</button>
        </form>
      </div>
    <?php endwhile; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
