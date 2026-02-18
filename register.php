<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="prime-card p-4 fade-in">
                <h2 class="text-center fw-bold mb-4">JOIN THE <span class="text-primary">SQUAD</span></h2>
                <form id="register-form" action="auth_process.php" method="POST">
                    <input type="hidden" name="action" value="register">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control bg-dark border-secondary text-white" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control bg-dark border-secondary text-white" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control bg-dark border-secondary text-white" required minlength="6">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control bg-dark border-secondary text-white" required>
                    </div>
                    <button type="submit" class="btn btn-prime w-100 mt-3">Register</button>
                    <p class="text-center mt-3 text-muted">Already have an account? <a href="login.php" class="text-primary">Login</a></p>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('register-form').addEventListener('submit', function(e) {
    let pass = this.password.value;
    let confirm = this.confirm_password.value;
    if(pass !== confirm) {
        e.preventDefault();
        alert("Passwords do not match!");
    }
});
</script>

<?php include 'includes/footer.php'; ?>
