<?php
include("includes/db.php");

if (isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);

    // Image upload
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    $target = "uploads/" . basename($image);

    if (move_uploaded_file($tmp, $target)) {
        $sql = "INSERT INTO products (name, description, price, image, category_id)
                VALUES ('$name', '$desc', $price, '$image', $category_id)";

        if ($conn->query($sql) === TRUE) {
            // Optional: Update product count in category
            $conn->query("UPDATE categories SET product_count = product_count + 1 WHERE id = $category_id");

            header("Location: products.php?status=success");
        } else {
            header("Location: products.php?status=error");
        }
    } else {
        header("Location: products.php?status=error");
    }
}
?>
