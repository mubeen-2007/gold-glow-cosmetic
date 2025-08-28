<?php
include("includes/db.php");

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $conn->query("DELETE FROM admins WHERE id = $id");
  header("Location: admin-manage.php?status=deleted");
  exit;
}
?>
