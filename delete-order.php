<?php
include("includes/db.php");

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $conn->query("DELETE FROM orders WHERE id = $id");
  header("Location: order_manage.php?status=deleted");
  exit;
} else {
  header("Location: order_manage.php?status=error");
  exit;
}
?>
