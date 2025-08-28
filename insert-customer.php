<?php
include("includes/db.php");

if (isset($_POST['add_customer'])) {
    $name        = mysqli_real_escape_string($conn, $_POST['name']);
    $email       = mysqli_real_escape_string($conn, $_POST['email']);
    $address     = mysqli_real_escape_string($conn, $_POST['address']);
    $work_phone  = mysqli_real_escape_string($conn, $_POST['work_phone']);
    $cell_phone  = mysqli_real_escape_string($conn, $_POST['cell_phone']);
    $dob         = mysqli_real_escape_string($conn, $_POST['dob']);
    $category    = mysqli_real_escape_string($conn, $_POST['category']);
    $remarks     = mysqli_real_escape_string($conn, $_POST['remarks']);

    $query = "
        INSERT INTO customers 
        (name, email, address, work_phone, cell_phone, dob, category, remarks)
        VALUES
        ('$name', '$email', '$address', '$work_phone', '$cell_phone', '$dob', '$category', '$remarks')
    ";

    if ($conn->query($query)) {
        header("Location: customers.php?status=success");
        exit;
    } else {
        header("Location: customers.php?status=error");
        exit;
    }
} else {
    header("Location: customers.php");
    exit;
}
?>
