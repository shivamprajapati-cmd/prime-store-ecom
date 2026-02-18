<?php
include '../includes/db.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];
$sql = "SELECT * FROM products WHERE id = $id";
$product = $conn->query($sql)->fetch_assoc();

include '../includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="prime-card p-4 fade-in">
                <h3 class="fw-bold mb-4">Edit <span class="text-primary">Product</span></h3>
                <form action="process.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control bg-dark border-secondary text-white" value="<?php echo $product['name']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control bg-dark border-secondary text-white" rows="3"><?php echo $product['description']; ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Price ($)</label>
                            <input type="number" step="0.01" name="price" class="form-control bg-dark border-secondary text-white" value="<?php echo $product['price']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stock</label>
                            <input type="number" name="inventory" class="form-control bg-dark border-secondary text-white" value="<?php echo $product['inventory']; ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Product Image (Leave blank to keep current)</label>
                        <input type="file" name="image" class="form-control bg-dark border-secondary text-white">
                        <small class="text-muted">Current: <?php echo $product['image']; ?></small>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-prime w-100">Update Product</button>
                        <a href="index.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
