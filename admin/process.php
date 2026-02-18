<?php
include '../includes/db.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    exit("Unauthorized");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];

    if ($action == 'add' || $action == 'edit') {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        $price = mysqli_real_escape_string($conn, $_POST['price']);
        $inventory = mysqli_real_escape_string($conn, $_POST['inventory']);

        if ($action == 'add') {
            // Handle Image Upload
            $image_name = $_FILES['image']['name'];
            $target_dir = "../assets/images/";
            $target_file = $target_dir . basename($image_name);
            move_uploaded_file($_FILES['image']['tmp_name'], $target_file);

            $sql = "INSERT INTO products (name, description, price, image, inventory) VALUES ('$name', '$description', '$price', '$image_name', '$inventory')";
        } else {
            $id = $_POST['id'];
            if (!empty($_FILES['image']['name'])) {
                $image_name = $_FILES['image']['name'];
                $target_dir = "../assets/images/";
                $target_file = $target_dir . basename($image_name);
                move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
                $sql = "UPDATE products SET name='$name', description='$description', price='$price', image='$image_name', inventory='$inventory' WHERE id=$id";
            } else {
                $sql = "UPDATE products SET name='$name', description='$description', price='$price', inventory='$inventory' WHERE id=$id";
            }
        }

        if ($conn->query($sql) === TRUE) {
            header("Location: index.php?msg=Success");
        } else {
            echo "Error: " . $conn->error;
        }
    } elseif ($action == 'update_hero') {
        $title = mysqli_real_escape_string($conn, $_POST['title']);
        $subtitle = mysqli_real_escape_string($conn, $_POST['subtitle']);

        if (!empty($_FILES['image']['name'])) {
            $image_name = $_FILES['image']['name'];
            $target_dir = "../assets/images/";
            $target_file = $target_dir . basename($image_name);
            move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
            $sql = "UPDATE hero_section SET title='$title', subtitle='$subtitle', image='$image_name' WHERE id=1";
        } else {
            $sql = "UPDATE hero_section SET title='$title', subtitle='$subtitle' WHERE id=1";
        }

        if ($conn->query($sql) === TRUE) {
            header("Location: hero_manage.php?msg=Updated");
        } else {
            echo "Error: " . $conn->error;
        }
    }
}

if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $sql = "DELETE FROM products WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php?msg=Deleted");
    }
}
?>
