<?php include 'includes/header.php'; ?>

<?php 
$hero_sql = "SELECT * FROM hero_section WHERE id = 1";
$hero = $conn->query($hero_sql)->fetch_assoc();
?>

<header class="hero-section py-5 mb-5" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('/prime-store/assets/images/<?php echo $hero['image']; ?>'); background-size: cover; background-position: center;">
    <div class="container py-5 text-center fade-in">
        <h1 class="display-1 fw-bolder mb-3"><?php echo str_replace(' ', '<br>', $hero['title']); ?></h1>
        <p class="lead mb-4"><?php echo $hero['subtitle']; ?></p>
        <a href="#shop" class="btn btn-prime btn-lg">Shop Now</a>
    </div>
</header>

<div class="container" id="shop">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold">Featured Products</h2>
        </div>
        <div class="col-md-6">
            <div class="input-group">
                <input type="text" id="search-input" class="form-control bg-dark border-secondary text-white" placeholder="Search flavors...">
                <button class="btn btn-prime" type="button" id="search-button">SEARCH</button>
            </div>
        </div>
    </div>

    <div class="row" id="product-list">
        <!-- Products will be loaded here via AJAX -->
    </div>
</div>


<?php include 'includes/footer.php'; ?>
