<?php
include("includes/db.php");

if (isset($_POST['update_customer'])) {
    $id         = intval($_POST['id']);
    $name       = mysqli_real_escape_string($conn, $_POST['name']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $address    = mysqli_real_escape_string($conn, $_POST['address']);
    $work_phone = mysqli_real_escape_string($conn, $_POST['work_phone']);
    $cell_phone = mysqli_real_escape_string($conn, $_POST['cell_phone']);
    $dob        = mysqli_real_escape_string($conn, $_POST['dob']);
    $category   = mysqli_real_escape_string($conn, $_POST['category']);
    $remarks    = mysqli_real_escape_string($conn, $_POST['remarks']);

    $conn->query("UPDATE customers SET 
        name = '$name',
        email = '$email',
        address = '$address',
        work_phone = '$work_phone',
        cell_phone = '$cell_phone',
        dob = '$dob',
        category = '$category',
        remarks = '$remarks'
        WHERE id = $id
    ");

    header("Location: customers.php?status=updated");
    exit;
} else {
    header("Location: customers.php?status=error");
    exit;
}
?>
