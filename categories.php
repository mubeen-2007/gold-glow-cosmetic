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

// Delete functionality
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $conn->query("DELETE FROM categories WHERE id = $id");
  header("Location: categories.php?status=deleted");
  exit;
}

// Alert Message
$statusMessage = "";
if (isset($_GET['status'])) {
  $msg = [
    'success' => ['alert-success', 'Category operation successful!'],
    'deleted' => ['alert-danger', 'Category deleted!'],
    'error'   => ['alert-danger', 'Something went wrong!']
  ];
  if (isset($msg[$_GET['status']])) {
    [$class, $text] = $msg[$_GET['status']];
    $statusMessage = "<div class='alert $class alert-dismissible fade show' role='alert'>
      $text
      <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
    </div>";
  }
}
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
  <h3 class="mb-3">Manage Categories</h3>

  <?= $statusMessage ?>

  <!-- Add Category Button -->
  <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addCategoryModal">+ Add Category</button>

  <!-- Categories Table -->
  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr><th>#</th><th>Category Name</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php
        $i = 1;
        $result = $conn->query("SELECT * FROM categories ORDER BY id DESC");
        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
          <td><?= $i++ ?></td>
          <td><?= htmlspecialchars($row['name']) ?></td>
          <td>
            <a href="#" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">Edit</a>
            <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
          </td>
        </tr>

        <!-- Edit Category Modal -->
        <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $row['id'] ?>" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <form method="POST" action="update-category.php">
                <div class="modal-header bg-warning text-white">
                  <h5 class="modal-title" id="editModalLabel<?= $row['id'] ?>">Edit Category</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <input type="hidden" name="id" value="<?= $row['id'] ?>">
                  <div class="mb-3">
                    <label class="form-label">Category Name</label>
                    <input type="text" name="category_name" value="<?= htmlspecialchars($row['name']) ?>" class="form-control" required>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" name="update_category" class="btn btn-success">Update</button>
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

  <!-- Add Category Modal -->
  <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form action="insert-category.php" method="POST">
          <div class="modal-header bg-success text-white">
            <h5 class="modal-title" id="addCategoryModalLabel">Add New Category</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label for="category_name" class="form-label">Category Name</label>
              <input type="text" id="category_name" name="category_name" class="form-control" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" name="add_category" class="btn btn-success">Add Category</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          </div>
        </form>
      </div>
    </div>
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
  // Auto-dismiss alerts after 3 seconds
  const alertEl = document.querySelector('.alert');
  if (alertEl) {
    setTimeout(() => {
      const alert = bootstrap.Alert.getOrCreateInstance(alertEl);
      alert.close();
    }, 3000);
  }
</script>
</body>
</html>
