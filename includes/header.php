<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); } 
include_once __DIR__ . '/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRIME STORE | Hydration Reimagined</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/prime-store/assets/css/style.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bolder fs-3" href="/prime-store/index.php">
            PRIME<span class="text-primary">.</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="/prime-store/index.php">Shop</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="/prime-store/user/cart.php">
                        <i class="fas fa-shopping-cart"></i> <span id="cart-count" class="badge bg-primary">0</span>
                    </a></li>
                    <li class="nav-item"><a class="nav-link" href="/prime-store/user/profile.php">Profile</a></li>
                    <?php if($_SESSION['role'] == 'admin'): ?>
                        <li class="nav-item"><a class="nav-link btn btn-outline-primary ms-lg-2" href="/prime-store/admin/index.php">Admin</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link text-danger" href="/prime-store/logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="/prime-store/login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-prime ms-lg-3" href="/prime-store/register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="main-content">
