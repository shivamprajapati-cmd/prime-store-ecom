<?php
include '../includes/header.php';
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    $conn->query("UPDATE users SET name='$name', email='$email' WHERE id=$user_id");
    $_SESSION['user_name'] = $name;
    $success = "Profile updated successfully!";
}

$user = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();
?>

<div class="container py-5">
    <div class="row">
        <div class="col-md-4">
            <div class="prime-card p-4 text-center mb-4">
                <div class="mb-3">
                    <img src="../assets/images/default.png" class="rounded-circle border border-primary p-1" style="width: 120px; height: 120px; object-fit: cover;">
                </div>
                <h4 class="fw-bold mb-1"><?php echo $user['name']; ?></h4>
                <p class="text-muted small"><?php echo ucfirst($user['role']); ?></p>
                <hr class="border-secondary">
                <p class="text-muted small text-start"><i class="fas fa-envelope me-2"></i> <?php echo $user['email']; ?></p>
                <p class="text-muted small text-start"><i class="fas fa-calendar me-2"></i> Joined <?php echo date('M Y', strtotime($user['created_at'])); ?></p>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="prime-card p-4">
                <h3 class="fw-bold mb-4">Account <span class="text-primary">Settings</span></h3>
                
                <?php if(isset($success)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control bg-dark border-secondary text-white" value="<?php echo $user['name']; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control bg-dark border-secondary text-white" value="<?php echo $user['email']; ?>" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">New Password (Leave blank to keep current)</label>
                        <input type="password" name="password" class="form-control bg-dark border-secondary text-white" placeholder="********">
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-prime">Update Profile</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
