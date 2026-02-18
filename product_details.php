<?php
include 'includes/header.php';
include 'includes/db.php';

$id = $_GET['id'];
$sql = "SELECT * FROM products WHERE id = $id";
$product = $conn->query($sql)->fetch_assoc();
?>

<div class="container py-5">
    <div class="row align-items-center">
        <div class="col-md-6 fade-in">
            <div class="prime-card p-2">
                <img src="/prime-store/assets/images/<?php echo $product['image']; ?>" class="img-fluid rounded" alt="<?php echo $product['name']; ?>">
            </div>
        </div>
        <div class="col-md-6">
            <span class="badge bg-primary mb-2">NEW ARRIVAL</span>
            <h1 class="display-4 fw-bold mb-3"><?php echo $product['name']; ?></h1>
            <h2 class="text-primary mb-4">$<?php echo number_format($product['price'], 2); ?></h2>
            <p class="lead text-muted mb-5"><?php echo $product['description']; ?></p>
            
            <div class="d-flex gap-3 align-items-center">
                <input type="number" id="qty" value="1" class="form-control bg-dark border-secondary text-white" style="width: 80px;">
                <button class="btn btn-prime btn-lg w-100 add-to-cart" data-id="<?php echo $product['id']; ?>">ADD TO CART</button>
            </div>
            
            <div class="mt-5 p-4 bg-dark rounded border border-secondary">
                <h5 class="fw-bold"><i class="fas fa-shipping-fast text-primary me-2"></i> Fast Shipping</h5>
                <p class="text-muted mb-0 small">Get your Prime fix in 2-3 business days.</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
