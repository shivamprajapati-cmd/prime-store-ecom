<?php
include '../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<div class="container py-5">
    <h2 class="fw-bold mb-4">Your <span class="text-primary">Cart</span></h2>
    
    <div class="row">
        <div class="col-md-8">
            <div class="prime-card p-4">
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="cart-items">
                            <?php
                            $sql = "SELECT cart.*, products.name, products.price, products.image FROM cart JOIN products ON cart.product_id = products.id WHERE cart.user_id = $user_id";
                            $result = $conn->query($sql);
                            $total = 0;

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $subtotal = $row['price'] * $row['quantity'];
                                    $total += $subtotal;
                                    echo "<tr id='cart-row-{$row['id']}'>
                                        <td>
                                            <div class='d-flex align-items-center gap-3'>
                                                <img src='../assets/images/{$row['image']}' style='width: 50px;'>
                                                <span>{$row['name']}</span>
                                            </div>
                                        </td>
                                        <td>$" . number_format($row['price'], 2) . "</td>
                                        <td>{$row['quantity']}</td>
                                        <td>$" . number_format($subtotal, 2) . "</td>
                                        <td>
                                            <button class='btn btn-sm btn-outline-danger remove-item' data-id='{$row['id']}'><i class='fas fa-trash'></i></button>
                                        </td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center text-muted'>Your cart is empty.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="prime-card p-4">
                <h4 class="fw-bold mb-4">Order Summary</h4>
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal</span>
                    <span id="cart-total">$<?php echo number_format($total, 2); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-4">
                    <span>Shipping</span>
                    <span class="text-success">FREE</span>
                </div>
                <hr class="border-secondary">
                <div class="d-flex justify-content-between mb-4 fs-4 fw-bold">
                    <span>Total</span>
                    <span class="text-primary" id="final-total">$<?php echo number_format($total, 2); ?></span>
                </div>
                <button class="btn btn-prime w-100 py-3 mb-3 fw-bold" onclick="alert('Checkout integration placeholder')">CHECKOUT</button>
                <a href="../index.php" class="btn btn-outline-secondary w-100">Continue Shopping</a>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('.remove-item').on('click', function() {
        let id = $(this).data('id');
        if(confirm('Remove this item?')) {
            $.ajax({
                url: '../cart_process.php',
                method: 'POST',
                data: {action: 'remove', cart_id: id},
                success: function() {
                    location.reload();
                }
            });
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>
