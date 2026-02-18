<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Admin access check
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

include '../includes/header.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Admin <span class="text-primary">Dashboard</span></h2>
        <div>
            <a href="hero_manage.php" class="btn btn-outline-primary me-2">Manage Hero</a>
            <a href="product_add.php" class="btn btn-prime">Add New Product</a>
        </div>
    </div>

    <div class="prime-card p-4">
        <h4 class="mb-4">Inventory Management</h4>
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM products ORDER BY created_at DESC";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                <td><img src='../assets/images/{$row['image']}' alt='{$row['name']}' style='width: 50px; border-radius: 5px;'></td>
                                <td>{$row['name']}</td>
                                <td>$" . number_format($row['price'], 2) . "</td>
                                <td>{$row['inventory']}</td>
                                <td>
                                    <a href='product_edit.php?id={$row['id']}' class='btn btn-sm btn-outline-info me-2'><i class='fas fa-edit'></i></a>
                                    <a href='process.php?delete_id={$row['id']}' class='btn btn-sm btn-outline-danger' onclick='return confirm(\"Are you sure?\")'><i class='fas fa-trash'></i></a>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center text-muted'>No products found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
