<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../admin-login.php");
    exit;
}
$admin_name = $_SESSION['admin_name'];
?><?php
include("includes/db.php");

// Status messages
$status = $_GET['status'] ?? '';
$alert = [
  'success' => ['alert-success', 'Customer added successfully!'],
  'updated' => ['alert-info', 'Customer updated successfully!'],
  'deleted' => ['alert-danger', 'Customer deleted successfully!'],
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
  <h3 class="mb-3">Manage Customers</h3>

  <?php if (isset($alert[$status])): ?>
    <div class="alert <?= $alert[$status][0] ?> alert-dismissible fade show" role="alert">
      <?= $alert[$status][1] ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <!-- Add Customer Button -->
  <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addCustomerModal">+ Add Customer</button>

  <!-- Customer Table -->
  <div class="table-responsive">
  <table class="table table-hover table-bordered align-middle shadow-sm rounded">
    <thead class="table-dark text-center align-middle">
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Email</th>
        <th>Address</th>
        <th>Work Phone</th>
        <th>Cell Phone</th>
        <th>DOB</th>
        <th>Category</th>
        <th>Remarks</th>
        <th>Created At</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody class="text-center">
      <?php
      $i = 1;
      $result = $conn->query("SELECT * FROM customers ORDER BY id DESC");
      while ($row = $result->fetch_assoc()):
      ?>
      <tr>
        <td><?= $i++ ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['address']) ?></td>
        <td><?= htmlspecialchars($row['work_phone']) ?></td>
        <td><?= htmlspecialchars($row['cell_phone']) ?></td>
        <td><?= $row['dob'] ?></td>
        <td><?= htmlspecialchars($row['category']) ?></td>
        <td><?= htmlspecialchars($row['remarks']) ?></td>
        <td><?= $row['created_at'] ?></td>
        <td>
          <div class="d-flex justify-content-center gap-2">
            <button class="btn btn-sm btn-warning editBtn"
              data-bs-toggle="modal"
              data-bs-target="#editCustomerModal"
              data-id="<?= $row['id'] ?>"
              data-name="<?= htmlspecialchars($row['name']) ?>"
              data-email="<?= htmlspecialchars($row['email']) ?>"
              data-address="<?= htmlspecialchars($row['address']) ?>"
              data-work="<?= htmlspecialchars($row['work_phone']) ?>"
              data-cell="<?= htmlspecialchars($row['cell_phone']) ?>"
              data-dob="<?= $row['dob'] ?>"
              data-category="<?= htmlspecialchars($row['category']) ?>"
              data-remarks="<?= htmlspecialchars($row['remarks']) ?>">
              <i class="bi bi-pencil-square"></i>
            </button>
            <a href="delete-customer.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this customer?')">
              <i class="bi bi-trash3"></i>
            </a>
          </div>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>


</div>

<!-- Add Customer Modal -->
<div class="modal fade" id="addCustomerModal" tabindex="-1" aria-labelledby="addCustomerModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form action="insert-customer.php" method="POST" class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="addCustomerModalLabel">Add New Customer</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body row g-3 px-4">
        <div class="col-md-6">
          <label class="form-label">Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">Work Phone</label>
          <input type="text" name="work_phone" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">Cell Phone</label>
          <input type="text" name="cell_phone" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">DOB</label>
          <input type="date" name="dob" class="form-control">
        </div>
        <div class="col-md-6">
  <label class="form-label">Category</label>
  <select name="category" class="form-select" required>
    <option value="" selected disabled>Select Category</option>
    <?php
    $cat_res = $conn->query("SELECT name FROM categories ORDER BY name ASC");
    while ($cat = $cat_res->fetch_assoc()):
    ?>
      <option value="<?= htmlspecialchars($cat['name']) ?>">
        <?= htmlspecialchars($cat['name']) ?>
      </option>
    <?php endwhile; ?>
  </select>
</div>

        <div class="col-md-12">
          <label class="form-label">Address</label>
          <textarea name="address" class="form-control" rows="2"></textarea>
        </div>
        <div class="col-md-12">
          <label class="form-label">Remarks</label>
          <textarea name="remarks" class="form-control" rows="2"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="add_customer" class="btn btn-success">Add Customer</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </form>
  </div>
</div>
<div class="modal fade" id="editCustomerModal" tabindex="-1" aria-labelledby="editCustomerModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form action="update-customer.php" method="POST" class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title">Edit Customer</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body row g-3 px-4">
        <input type="hidden" name="id" id="edit-id">
        <div class="col-md-6">
          <label class="form-label">Name</label>
          <input type="text" name="name" id="edit-name" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" name="email" id="edit-email" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">Work Phone</label>
          <input type="text" name="work_phone" id="edit-work" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">Cell Phone</label>
          <input type="text" name="cell_phone" id="edit-cell" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">DOB</label>
          <input type="date" name="dob" id="edit-dob" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">Category</label>
          <select name="category" id="edit-category" class="form-select" required>
            <option value="" disabled>Select Category</option>
            <?php
            $cat_res = $conn->query("SELECT name FROM categories ORDER BY name ASC");
            while ($cat = $cat_res->fetch_assoc()):
            ?>
              <option value="<?= htmlspecialchars($cat['name']) ?>"><?= htmlspecialchars($cat['name']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-12">
          <label class="form-label">Address</label>
          <textarea name="address" id="edit-address" class="form-control" rows="2"></textarea>
        </div>
        <div class="col-md-12">
          <label class="form-label">Remarks</label>
          <textarea name="remarks" id="edit-remarks" class="form-control" rows="2"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="update_customer" class="btn btn-warning">Update</button>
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
</script><script>
  const editButtons = document.querySelectorAll('.editBtn');
  editButtons.forEach(btn => {
    btn.addEventListener('click', function () {
      document.getElementById('edit-id').value = this.dataset.id;
      document.getElementById('edit-name').value = this.dataset.name;
      document.getElementById('edit-email').value = this.dataset.email;
      document.getElementById('edit-address').value = this.dataset.address;
      document.getElementById('edit-work').value = this.dataset.work;
      document.getElementById('edit-cell').value = this.dataset.cell;
      document.getElementById('edit-dob').value = this.dataset.dob;
      document.getElementById('edit-category').value = this.dataset.category;
      document.getElementById('edit-remarks').value = this.dataset.remarks;
    });
  });
</script>

</body>
</html>
