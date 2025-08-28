<?php
include("includes/db.php");

if (isset($_POST['add_order'])) {
  $customer_id = intval($_POST['customer_id']);

  $query = "INSERT INTO orders (customer_id) VALUES ($customer_id)";
  if ($conn->query($query)) {
    header("Location: order_manage.php?status=success");
  } else {
    header("Location: order_manage.php?status=error");
  }
  exit;
}
?>
