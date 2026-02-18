<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="prime-card p-4 fade-in">
                <h2 class="text-center fw-bold mb-4">WELCOME <span class="text-primary">BACK</span></h2>
                
                <?php if(isset($_GET['error'])): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error']); ?></div>
                <?php endif; ?>

                <form action="auth_process.php" method="POST">
                    <input type="hidden" name="action" value="login">
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control bg-dark border-secondary text-white" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control bg-dark border-secondary text-white" required>
                    </div>
                    <button type="submit" class="btn btn-prime w-100 mt-3">Login</button>
                    <p class="text-center mt-3 text-muted">New here? <a href="register.php" class="text-primary">Create an account</a></p>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
