<?php include 'auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mama Belen Kinalasan</title>
    <link rel="stylesheet" href="css/style.css">
<style>
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

.section-fade {
  animation: fadeIn 1s ease-in-out both;
  opacity: 0;
  transform: translateY(20px);
  animation-fill-mode: forwards;
}

.section-fade:nth-of-type(1) { animation-delay: 0.2s; }
.section-fade:nth-of-type(2) { animation-delay: 0.4s; }
.section-fade:nth-of-type(3) { animation-delay: 0.6s; }
.section-fade:nth-of-type(4) { animation-delay: 0.8s; }
.section-fade:nth-of-type(5) { animation-delay: 1s; }
</style>
<body style="background: linear-gradient(rgba(255,255,255,0.94), rgba(255,255,255,0.94)), url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1740&q=80') no-repeat center top fixed; background-size: cover; animation: fadeIn 1.5s ease-in;">
<header>
    <div style="background: #ff704d; display: flex; justify-content: flex-end; align-items: center; padding: 10px 20px; color: white; font-size: 14px; gap: 20px; flex-wrap: wrap;">
        <div style="display: flex; flex-direction: column; text-align: right;">
            <span>📞 0912-345-6789</span>
            <span>✉️ mamabelen@email.com</span>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="#" style="color: white; text-decoration: none;">Facebook</a>
            <a href="#" style="color: white; text-decoration: none;">Instagram</a>
            <a href="#" style="color: white; text-decoration: none;">TikTok</a>
        </div>
    </div>
    <div class="navbar" style="display: flex; justify-content: flex-end; flex-wrap: wrap; gap: 12px; padding: 10px 20px; background-color: #fffaf0; font-family: sans-serif; font-size: 15px;">
        <a href="index.php" style="padding: 8px 12px; text-decoration: none; color: #333; background: #ffe6e0; border-radius: 6px;">Home</a>
        <?php if (is_logged_in()): ?>
            <?php if ($_SESSION['role'] == 'user'): ?>
                <a href="user_dashboard.php" style="padding: 8px 12px; text-decoration: none; color: #333; background: #ffe6e0; border-radius: 6px;">Dashboard</a>
                <a href="view_cart.php" style="padding: 8px 12px; text-decoration: none; color: #333; background: #ffe6e0; border-radius: 6px;">Cart</a>
                <a href="user_orders.php" style="padding: 8px 12px; text-decoration: none; color: #333; background: #ffe6e0; border-radius: 6px;">My Orders</a>
            <?php elseif ($_SESSION['role'] == 'admin'): ?>
                <a href="admin_dashboard.php" style="padding: 8px 12px; text-decoration: none; color: #333; background: #ffe6e0; border-radius: 6px;">Admin</a>
                <a href="admin_orders.php" style="padding: 8px 12px; text-decoration: none; color: #333; background: #ffe6e0; border-radius: 6px;">Orders</a>
                <a href="admin_products.php" style="padding: 8px 12px; text-decoration: none; color: #333; background: #ffe6e0; border-radius: 6px;">Products</a>
                <a href="admin_users.php" style="padding: 8px 12px; text-decoration: none; color: #333; background: #ffe6e0; border-radius: 6px;">Users</a>
            <?php elseif ($_SESSION['role'] == 'delivery'): ?>
                <a href="delivery_dashboard.php" style="padding: 8px 12px; text-decoration: none; color: #333; background: #ffe6e0; border-radius: 6px;">Delivery</a>
            <?php endif; ?>
            <a href="logout.php" style="padding: 8px 12px; text-decoration: none; color: white; background: #ff704d; border-radius: 6px;">Logout</a>
        <?php else: ?>
            <a href="login.php" style="padding: 8px 12px; text-decoration: none; color: #333; background: #ffe6e0; border-radius: 6px;">Login</a>
            <a href="signup.php" style="padding: 8px 12px; text-decoration: none; color: white; background: #ff704d; border-radius: 6px;">Signup</a>
        <?php endif; ?>
    </div>
</header>
<main>