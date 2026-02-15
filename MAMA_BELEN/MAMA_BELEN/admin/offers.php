<?php include '../includes/auth.php'; ?>
<?php include '../includes/header1.php'; ?>
<?php include '../includes/db.php'; ?>

<?php
// Add Offer
if (isset($_POST['add_offer'])) {
    $name = $_POST['name'];
    $discount = $_POST['discount'];

    $sql = "INSERT INTO offers (name, discount) VALUES ('$name', $discount)";
    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success text-center'>Offer added successfully!</div>";
    } else {
        echo "<div class='alert alert-danger text-center'>Error: " . $sql . "<br>" . $conn->error . "</div>";
    }
}

// Fetch Offers
$sql = "SELECT * FROM offers";
$result = $conn->query($sql);
$offers = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $offers[] = $row;
    }
}
?>

<main class="container-fluid p-4">
    <h1 class="mb-4">Offers</h1>
    <div class="row">
        <div class="col-md-6">
            <h3>Add Offer</h3>
            <form action="offers.php" method="POST">
                <div class="mb-3">
                    <label for="name" class="form-label">Offer Name</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="discount" class="form-label">Discount (%)</label>
                    <input type="number" class="form-control" id="discount" name="discount" required>
                </div>
                <button type="submit" name="add_offer" class="btn btn-primary w-100">Add Offer</button>
            </form>
        </div>
        <div class="col-md-6">
            <h3>Offers List</h3>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Discount</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($offers as $offer): ?>
                        <tr>
                            <td><?php echo $offer['name']; ?></td>
                            <td><?php echo $offer['discount']; ?>%</td>
                            <td>
                                <a href="#" class="btn btn-sm btn-warning">Edit</a>
                                <a href="#" class="btn btn-sm btn-danger">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>