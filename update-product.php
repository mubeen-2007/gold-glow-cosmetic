<?php
include("includes/db.php");

if (isset($_POST['update_product'])) {
    $id = intval($_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);

    // Fetch old image name
    $old = $conn->query("SELECT image FROM products WHERE id = $id")->fetch_assoc();
    $oldImage = $old['image'];

    // Image update logic
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];
        $target = "uploads/" . basename($image);

        if (move_uploaded_file($tmp, $target)) {
            // Optionally delete old image:
            if (!empty($oldImage) && file_exists("uploads/$oldImage")) {
                unlink("uploads/$oldImage");
            }

            $conn->query("UPDATE products SET 
                name = '$name',
                description = '$description',
                price = $price,
                image = '$image',
                category_id = $category_id
                WHERE id = $id
            ");
        } else {
            header("Location: products.php?status=error");
            exit;
        }
    } else {
        // No new image
        $conn->query("UPDATE products SET 
            name = '$name',
            description = '$description',
            price = $price,
            category_id = $category_id
            WHERE id = $id
        ");
    }

    header("Location: products.php?status=updated");
    exit;
} else {
    header("Location: products.php?status=error");
    exit;
}
?>
