<?php
include("includes/db.php");

if (isset($_POST['update_category'])) {
    $id = intval($_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['category_name']);

    $sql = "UPDATE categories SET name = '$name' WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        header("Location: categories.php?status=success");
    } else {
        header("Location: categories.php?status=error");
    }
}
?>
