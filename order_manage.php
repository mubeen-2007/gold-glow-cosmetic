<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../admin-login.php");
    exit;
}
$admin_name = $_SESSION['admin_name'];
?>
<?php
include("includes/db.php");

$status = $_GET['status'] ?? '';
$alert = [
  'success' => ['alert-success', 'Order added successfully!'],
  'deleted' => ['alert-danger', 'Order deleted successfully!'],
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
  <h3 class="mb-3">Manage Orders</h3>

  <?php if (isset($alert[$status])): ?>
    <div class="alert <?= $alert[$status][0] ?> alert-dismissible fade show" role="alert">
      <?= $alert[$status][1] ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <!-- Add Order Button -->
  <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addOrderModal">+ Add Order</button>

  <!-- Orders Table -->
  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Customer Name</th>
          <th>Order Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = 1;
        $query = "
          SELECT o.id, o.order_date, c.name AS customer_name 
          FROM orders o 
          JOIN customers c ON o.customer_id = c.id 
          ORDER BY o.id DESC
        ";
        $result = $conn->query($query);
        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
          <td><?= $i++ ?></td>
          <td><?= htmlspecialchars($row['customer_name']) ?></td>
          <td><?= $row['order_date'] ?></td>
          <td>
            <a href="delete-order.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this order?')">Delete</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Add Order Modal -->
<div class="modal fade" id="addOrderModal" tabindex="-1" aria-labelledby="addOrderModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="insert-order.php" method="POST" class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Add New Order</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body px-4">
        <div class="mb-3">
          <label class="form-label">Select Customer</label>
          <select name="customer_id" class="form-select" required>
            <option value="" disabled selected>Select Customer</option>
            <?php
            $cust_result = $conn->query("SELECT id, name FROM customers ORDER BY name ASC");
            while ($cust = $cust_result->fetch_assoc()):
            ?>
              <option value="<?= $cust['id'] ?>"><?= htmlspecialchars($cust['name']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="add_order" class="btn btn-success">Add Order</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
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
