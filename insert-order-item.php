<?php
include("includes/db.php");

if (isset($_POST['add_item'])) {
  $order_id = intval($_POST['order_id']);
  $product_id = intval($_POST['product_id']);
  $qty = intval($_POST['quantity']);

  $query = "INSERT INTO order_items (order_id, product_id, quantity) VALUES ($order_id, $product_id, $qty)";
  if ($conn->query($query)) {
    header("Location: order-items.php?status=success");
  } else {
    header("Location: order-items.php?status=error");
  }
  exit;
}
?>
