<?php
include("includes/db.php");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $conn->query("DELETE FROM customers WHERE id = $id");
    header("Location: customers.php?status=deleted");
    exit;
} else {
    header("Location: customers.php?status=error");
    exit;
}
?>
