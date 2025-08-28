<?php
include("includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $work_phone = $_POST['work_phone'];
    $cell_phone = $_POST['cell_phone'];
    $dob = $_POST['dob'];
    $address = $_POST['address'];
    $category = $_POST['category'];
    $remarks = $_POST['remarks'];

    $stmt = $conn->prepare("INSERT INTO customers (name, email, address, work_phone, cell_phone, dob, category, remarks)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $name, $email, $address, $work_phone, $cell_phone, $dob, $category, $remarks);
    
    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Customer record saved successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
    }

    $stmt->close();
}
?>
    