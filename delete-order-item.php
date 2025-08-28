<?php
include("includes/db.php");

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $conn->query("DELETE FROM order_items WHERE id = $id");
  header("Location: order-items.php?status=deleted");
  exit;
} else {
  header("Location: order-items.php?status=error");
  exit;
}
?>
