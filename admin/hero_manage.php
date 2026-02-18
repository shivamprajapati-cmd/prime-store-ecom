<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

include '../includes/header.php';

$sql = "SELECT * FROM hero_section WHERE id = 1";
$hero = $conn->query($sql)->fetch_assoc();
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="prime-card p-4 fade-in">
                <h3 class="fw-bold mb-4">Manage <span class="text-primary">Hero Section</span></h3>
                <form action="process.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update_hero">
                    
                    <div class="mb-3">
                        <label class="form-label">Hero Title</label>
                        <input type="text" name="title" class="form-control" value="<?php echo $hero['title']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Hero Subtitle</label>
                        <textarea name="subtitle" class="form-control" rows="2"><?php echo $hero['subtitle']; ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Hero Background Image</label>
                        <input type="file" name="image" class="form-control mb-2">
                        <div class="p-2 border rounded bg-light">
                            <small class="text-muted d-block mb-1">Current Image:</small>
                            <img src="../assets/images/<?php echo $hero['image']; ?>" style="max-height: 150px; border-radius: 10px;">
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-prime w-100">Update Hero Section</button>
                        <a href="index.php" class="btn btn-outline-secondary w-100 mt-2">Back to Dashboard</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
