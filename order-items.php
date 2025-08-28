<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../admin-login.php");
    exit;
}
$admin_name = $_SESSION['admin_name'];
?><?php
include("includes/db.php");

$status = $_GET['status'] ?? '';
$alert = [
  'success' => ['alert-success', 'Item added successfully!'],
  'deleted' => ['alert-danger', 'Item deleted successfully!'],
  'error' => ['alert-danger', 'Something went wrong!']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin | Dashboard</title>
  <link rel="stylesheet" href=" Dashboard/dashboard_style.css">
  <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>


<div class="sidebar close">
  <div class="logo-details">
    <i class='bx bx-rocket'></i>
    <span class="logo_name">Admin Panel</span>
  </div>
  <ul class="nav-links">
  <li><a href="admin-dashboard.php"><i class='bx bx-home'></i><span class="link_name">Dashboard</span></a></li>
    <li><a href="categories.php"><i class='bx bx-category'></i><span class="link_name">categories</span></a></li>
    <li><a href="products.php"><i class='bx bx-box'></i><span class="link_name">Products</span></a></li>
    <li><a href="order_manage.php"><i class='bx bx-cart'></i><span class="link_name">Orders manage</span></a></li>
    <li><a href="customers.php"><i class='bx bx-user'></i><span class="link_name">customers</span></a></li>
    <li><a href="order-items.php"><i class='bx bx-list-check'></i><span class="link_name">order_items</span></a></li>
    <li><a href="logout.php"><i class='bx bx-log-out'></i><span class="link_name">logout</span></a></li>
  </ul>
</div>




<section class="home-section">
  <div class="home-content">
    <i class='bx bx-menu'></i>
    <span class="text">Welcome, <?php echo htmlspecialchars($admin_name); ?></span>
    <span class="text"></span>

  </div>


  <div class="container mt-4">
  <h3 class="mb-3">Manage Order Items</h3>

  <?php if (isset($alert[$status])): ?>
    <div class="alert <?= $alert[$status][0] ?> alert-dismissible fade show" role="alert">
      <?= $alert[$status][1] ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <!-- Add Order Item Button -->
  <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addItemModal">+ Add Order Item</button>

  <!-- Order Items Table -->
  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Order ID</th>
          <th>Product Name</th>
          <th>Quantity</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = 1;
        $query = "
          SELECT oi.id, oi.order_id, oi.quantity, p.name AS product_name
          FROM order_items oi
          JOIN products p ON oi.product_id = p.id
          ORDER BY oi.id DESC
        ";
        $result = $conn->query($query);
        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
          <td><?= $i++ ?></td>
          <td><?= $row['order_id'] ?></td>
          <td><?= htmlspecialchars($row['product_name']) ?></td>
          <td><?= $row['quantity'] ?></td>
          <td>
            <a href="delete-order-item.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this item?')">Delete</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Add Order Item Modal -->
<div class="modal fade" id="addItemModal" tabindex="-1" aria-labelledby="addItemModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="insert-order-item.php" method="POST" class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Add Order Item</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body px-4">
        <div class="mb-3">
          <label class="form-label">Select Order</label>
          <select name="order_id" class="form-select" required>
            <option disabled selected value="">Choose Order</option>
            <?php
            $orders = $conn->query("SELECT id FROM orders ORDER BY id DESC");
            while ($order = $orders->fetch_assoc()):
            ?>
              <option value="<?= $order['id'] ?>">Order #<?= $order['id'] ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Select Product</label>
          <select name="product_id" class="form-select" required>
            <option disabled selected value="">Choose Product</option>
            <?php
            $products = $conn->query("SELECT id, name FROM products ORDER BY name ASC");
            while ($product = $products->fetch_assoc()):
            ?>
              <option value="<?= $product['id'] ?>"><?= htmlspecialchars($product['name']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Quantity</label>
          <input type="number" name="quantity" class="form-control" min="1" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="add_item" class="btn btn-success">Add Item</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>
</div>

<script>
  let sidebar = document.querySelector(".sidebar");
  let sidebarBtn = document.querySelector(".bx-menu");
  sidebarBtn.addEventListener("click", () => {
    sidebar.classList.toggle("close");
  });
</script> 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const alertEl = document.querySelector('.alert');
  if (alertEl) {
    setTimeout(() => {
      bootstrap.Alert.getOrCreateInstance(alertEl).close();
    }, 3000);
  }
</script>
</body>
</html>
