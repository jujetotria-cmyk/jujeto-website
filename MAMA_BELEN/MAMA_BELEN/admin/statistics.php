<?php include '../includes/auth.php'; ?>
<?php include '../includes/header1.php'; ?>
<?php include '../includes/db.php'; ?>

<main class="container-fluid p-4">
    <h1 class="mb-4">Statistics</h1>
    <div class="row">
        <div class="col-md-6">
            <h3>Sales Chart</h3>
            <canvas id="salesChart"></canvas>
        </div>
        <div class="col-md-6">
            <h3>Orders Chart</h3>
            <canvas id="ordersChart"></canvas>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Sales Chart
    const salesChart = new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Sales',
                data: [5000, 7000, 6000, 8000, 9000, 10000],
                borderColor: '#FF6B6B',
                fill: false
            }]
        }
    });

    // Orders Chart
    const ordersChart = new Chart(document.getElementById('ordersChart'), {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Orders',
                data: [50, 70, 60, 80, 90, 100],
                backgroundColor: '#4ECDC4'
            }]
        }
    });
</script>

<?php include '../includes/footer.php'; ?>