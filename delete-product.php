<?php
include("includes/db.php");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Get category_id for count decrement
    $get = $conn->query("SELECT category_id FROM products WHERE id = $id");
    $cat_id = ($get && $get->num_rows) ? $get->fetch_assoc()['category_id'] : null;

    // Delete product image
    $img_q = $conn->query("SELECT image FROM products WHERE id = $id");
    if ($img_q && $img_row = $img_q->fetch_assoc()) {
        $img_path = "uploads/" . $img_row['image'];
        if (file_exists($img_path)) unlink($img_path);
    }

    // Delete from DB
    if ($conn->query("DELETE FROM products WHERE id = $id") === TRUE) {
        if ($cat_id) {
            $conn->query("UPDATE categories SET product_count = product_count - 1 WHERE id = $cat_id");
        }
        header("Location: products.php?status=deleted");
    } else {
        header("Location: products.php?status=error");
    }
}
?>
