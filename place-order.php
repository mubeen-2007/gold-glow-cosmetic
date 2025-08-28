<?php
session_start();
include("includes/db.php");

// Check if cart and form data exist
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SESSION['cart'])) {
    $cart = $_SESSION['cart'];

    // 1. Get customer form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $work_phone = $_POST['work_phone'];
    $cell_phone = $_POST['cell_phone'];
    $dob = $_POST['dob'];
    $category = $_POST['category'];
    $remarks = $_POST['remarks'];

    // 2. Insert customer
    $stmt = $conn->prepare("INSERT INTO customers (name, email, address, work_phone, cell_phone, dob, category, remarks) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $name, $email, $address, $work_phone, $cell_phone, $dob, $category, $remarks);
    $stmt->execute();
    $customer_id = $stmt->insert_id;
    $stmt->close();

    // 3. Create new order
    $stmt = $conn->prepare("INSERT INTO orders (customer_id) VALUES (?)");
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $order_id = $stmt->insert_id;
    $stmt->close();

    // 4. Insert order items
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)");

    foreach ($cart as $item) {
        $product_id = $item['id'];
        $quantity = $item['quantity'];
        $stmt->bind_param("iii", $order_id, $product_id, $quantity);
        $stmt->execute();
    }
    $stmt->close();

    // 5. Clear cart
    unset($_SESSION['cart']);

    // 6. Show confirmation message
    echo "<div style='text-align:center; padding:40px; font-family:Arial;'>
            <h2>🎉 Thank you, $name!</h2>
            <p>Your order has been placed successfully.</p>
            <a href='index.php' class='btn btn-primary mt-3'>Back to Home</a>
          </div>";
} else {
    echo "<div class='alert alert-danger text-center'>Invalid access or empty cart.</div>";
}
?>
