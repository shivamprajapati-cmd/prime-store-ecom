<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please login first']);
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action == 'add') {
        $product_id = $_POST['product_id'];
        $qty = isset($_POST['qty']) ? $_POST['qty'] : 1;

        // Check if item already in cart
        $check = $conn->query("SELECT * FROM cart WHERE user_id = $user_id AND product_id = $product_id");
        if ($check->num_rows > 0) {
            $conn->query("UPDATE cart SET quantity = quantity + $qty WHERE user_id = $user_id AND product_id = $product_id");
        } else {
            $conn->query("INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, $qty)");
        }
        echo json_encode(['status' => 'success', 'message' => 'Added to cart']);
    }

    elseif ($action == 'remove') {
        $cart_id = $_POST['cart_id'];
        $conn->query("DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id");
        echo json_encode(['status' => 'success']);
    }

    elseif ($action == 'get_count') {
        $res = $conn->query("SELECT SUM(quantity) as total FROM cart WHERE user_id = $user_id");
        $row = $res->fetch_assoc();
        echo json_encode(['count' => $row['total'] ?? 0]);
    }
}
?>
