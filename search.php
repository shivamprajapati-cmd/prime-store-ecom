<?php
include 'includes/db.php';

$query = "";
if (isset($_POST['query'])) {
    $q = mysqli_real_escape_string($conn, $_POST['query']);
    $query = "WHERE name LIKE '%$q%' OR description LIKE '%$q%'";
}

$sql = "SELECT * FROM products $query ORDER BY created_at DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        ?>
        <div class="col-md-4 mb-4 fade-in">
            <div class="prime-card h-100">
                <img src="/prime-store/assets/images/<?php echo $row['image']; ?>" class="card-img-top" alt="<?php echo $row['name']; ?>" style="height: 250px; object-fit: cover;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-2"><?php echo $row['name']; ?></h5>
                    <p class="text-muted small mb-3"><?php echo substr($row['description'], 0, 80); ?>...</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fs-4 fw-bold text-primary">$<?php echo number_format($row['price'], 2); ?></span>
                        <a href="product_details.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary btn-sm">View Details</a>
                    </div>
                    <button class="btn btn-prime w-100 mt-3 add-to-cart" data-id="<?php echo $row['id']; ?>">Add to Cart</button>
                </div>
            </div>
        </div>
        <?php
    }
} else {
    echo "<div class='col-12 text-center'><p class='text-muted'>No products found matching your search.</p></div>";
}
?>
