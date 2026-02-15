<?php include 'db.php'; session_start(); if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $res = $conn->query("SELECT * FROM users WHERE email='$email'");
    $user = $res->fetch_assoc();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        if ($user['role'] == 'user') header("Location: user_dashboard.php");
        elseif ($user['role'] == 'admin') header("Location: admin_dashboard.php");
        else header("Location: delivery_dashboard.php");
    } else {
        $error = 'Invalid credentials';
    }
} ?>
<?php include 'includes/header.php'; ?>
<form method="POST">
    <h2>Login</h2>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
</form>
<?php include 'includes/footer.php'; ?>