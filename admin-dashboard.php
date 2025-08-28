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

// Count queries
$productCount = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];
$categoryCount = $conn->query("SELECT COUNT(*) AS total FROM categories")->fetch_assoc()['total'];
$customerCount = $conn->query("SELECT COUNT(*) AS total FROM customers")->fetch_assoc()['total'];
$orderCount = $conn->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc()['total'];
$orderItemCount = $conn->query("SELECT COUNT(*) AS total FROM order_items")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin | Dashboard</title>
  <link rel="stylesheet" href=" Dashboard/dashboard_style.css">
  <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
  <style>
    .card-box {
      border-left: 5px solid #0d6efd;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      transition: 0.3s;
      margin: auto;
    }
    .card-box:hover {
      transform: translateY(-2px);
    }
    .card-title {
      font-size: 1rem;
      color: #888;
    }
    .card-value {
      font-size: 2rem;
      font-weight: bold;
    }
  </style>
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
  <div class="home-content justify-content-space-between">
    <i class='bx bx-menu'></i>
    <span class="text mt-2">Welcome, <?php echo htmlspecialchars($admin_name); ?></span>
    <span class="text"></span>
    <form method="POST" class="mr-3" action="report_export.php">
        <button type="submit" name="export_products" class="btn btn-warning  me-3 mt-2">Export Top 10 Best Selling Products</button>
        <button type="submit" name="export_clients" class="btn btn-warning mt-2 ">Export Top 10 Clients/Users</button>
    </form>
  </div>

  <div class="container mt-4">

  <div class="container mt-5">
  <h2 class="mb-4">Dashboard Summary</h2>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card card-box p-3">
        <div class="card-title">Total Products</div>
        <div class="card-value"><?= $productCount ?></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card card-box p-3">
        <div class="card-title">Total Categories</div>
        <div class="card-value"><?= $categoryCount ?></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card card-box p-3">
        <div class="card-title">Total Customers</div>
        <div class="card-value"><?= $customerCount ?></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card card-box p-3">
        <div class="card-title">Total Orders</div>
        <div class="card-value"><?= $orderCount ?></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card card-box p-3">
        <div class="card-title">Order Items</div>
        <div class="card-value"><?= $orderItemCount ?></div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </div> 
</section>

<script>
  let sidebar = document.querySelector(".sidebar");
  let sidebarBtn = document.querySelector(".bx-menu");
  sidebarBtn.addEventListener("click", () => {
    sidebar.classList.toggle("close");
  });
</script>

</body>
</html>
  






