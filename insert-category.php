<?php
include("includes/db.php");

if (isset($_POST['add_category'])) {
    $name = mysqli_real_escape_string($conn, $_POST['category_name']);

    // Default product_count = 0
    $sql = "INSERT INTO categories (name, product_count) VALUES ('$name', 0)";
    
    if ($conn->query($sql) === TRUE) {
        // Success: redirect to categories.php
        header("Location: categories.php?status=success");
        exit;
    } else {
        // Error: redirect with error message
        header("Location: categories.php?status=error");
        exit;
    }
}
?>
