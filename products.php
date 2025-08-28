<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../admin-login.php");
    exit;
}
$admin_name = $_SESSION['admin_name'];
?><?php
include("includes/db.php");

// Alert status messages
$status = $_GET['status'] ?? '';
$alert = [
  'success' => ['alert-success', 'Product added successfully!'],
  'updated' => ['alert-info', 'Product updated successfully!'],
  'deleted' => ['alert-danger', 'Product deleted successfully!'],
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
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
  <h3 class="mb-3">Manage Products</h3>

  <?php if (isset($alert[$status])): ?>
    <div class="alert <?= $alert[$status][0] ?> alert-dismissible fade show" role="alert">
      <?= $alert[$status][1] ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <!-- Add Product Button -->
  <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addProductModal">+ Add Product</button>
  <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <form action="insert-product.php" method="POST" enctype="multipart/form-data">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title" id="addProductLabel">Add New Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body row g-3 px-4">
          <div class="col-md-6">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Price (Rs.)</label>
            <input type="number" name="price" class="form-control" required>
          </div>
          <div class="col-md-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3" required></textarea>
          </div>
          <div class="col-md-6">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select" required>
              <option value="" disabled selected>Select Category</option>
              <?php
              $cat_result = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
              while ($cat = $cat_result->fetch_assoc()):
              ?>
              <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">Image</label>
            <input type="file" name="image" class="form-control" accept="image/*" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="add_product" class="btn btn-success">Add Product</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

  <!-- Product Table -->
  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-dark">
        <tr>
          <th>#</th><th>Name</th><th>Price</th><th>Category</th><th>Image</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = 1;
        $result = $conn->query("
          SELECT p.*, c.name AS category_name
          FROM products p
          LEFT JOIN categories c ON p.category_id = c.id
          ORDER BY p.id DESC
        ");
        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
          <td><?= $i++ ?></td>
          <td><?= htmlspecialchars($row['name']) ?></td>
          <td>Rs. <?= number_format($row['price'], 2) ?></td>
          <td><?= htmlspecialchars($row['category_name'] ?? 'N/A') ?></td>
          <td>
            <?php if ($row['image']): ?>
              <img src="uploads/<?= $row['image'] ?>" width="50">
            <?php else: ?>
              <span class="text-muted">No image</span>
            <?php endif; ?>
          </td>
          <td>
            <a href="#" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editProductModal<?= $row['id'] ?>">Edit</a>
            <a href="delete-product.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')">Delete</a>
          </td>
        </tr>

        <!-- Edit Modal -->
        <div class="modal fade" id="editProductModal<?= $row['id'] ?>" tabindex="-1" aria-labelledby="editProductModalLabel<?= $row['id'] ?>" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
              <form action="update-product.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <div class="modal-header bg-warning text-white">
                  <h5 class="modal-title" id="editProductModalLabel<?= $row['id'] ?>">Edit Product</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row g-3 px-4">
                  <div class="col-md-6">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($row['name']) ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Price</label>
                    <input type="number" step="0.01" name="price" class="form-control" value="<?= $row['price'] ?>" required>
                  </div>
                  <div class="col-md-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($row['description']) ?></textarea>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select" required>
                      <?php
                      $cat_q = $conn->query("SELECT * FROM categories ORDER BY name ASC");
                      while ($cat = $cat_q->fetch_assoc()):
                      ?>
                      <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $row['category_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                      </option>
                      <?php endwhile; ?>
                    </select>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Replace Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <small class="text-muted">Current: <?= $row['image'] ?></small>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" name="update_product" class="btn btn-warning">Update</button>
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
</section>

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
