<?php include '../includes/auth.php'; ?>
<?php include '../includes/header1.php'; ?>
<?php include '../includes/db.php'; ?>

<?php
// Fetch Total Orders
$sql_total_orders = "SELECT COUNT(*) as total_orders FROM orders";
$result_total_orders = $conn->query($sql_total_orders);
$total_orders = $result_total_orders->fetch_assoc()['total_orders'];

// Fetch Pending Orders
$sql_pending_orders = "SELECT COUNT(*) as pending_orders FROM orders WHERE status = 'Pending'";
$result_pending_orders = $conn->query($sql_pending_orders);
$pending_orders = $result_pending_orders->fetch_assoc()['pending_orders'];

// Fetch Total Revenue
$sql_total_revenue = "SELECT SUM(total) as total_revenue FROM orders";
$result_total_revenue = $conn->query($sql_total_revenue);
$total_revenue = $result_total_revenue->fetch_assoc()['total_revenue'];
?>

<main class="container-fluid p-4">
    <h1 class="mb-4">Dashboard</h1>
    <div class="row">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Orders</h5>
                    <p class="card-text"><?php echo $total_orders; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Revenue</h5>
                    <p class="card-text">$<?php echo number_format($total_revenue, 2); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Pending Orders</h5>
                    <p class="card-text"><?php echo $pending_orders; ?></p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>