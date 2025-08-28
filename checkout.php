<?php
session_start();
include("includes/db.php");

$cart = $_SESSION['cart'] ?? [];
$total = 0;

if (count($cart) == 0) {
    echo "<div class='alert alert-warning text-center mt-5'>Your cart is empty! Please add items before checkout.</div>";
    exit;
}

//  Get first product's category from cart
$first_product = reset($cart);
$product_id = $first_product['id'] ?? 0;

$category_name = '';

//  Fetch category name using product_id
if ($product_id) {
    $stmt = $conn->prepare("
        SELECT c.name AS category_name
        FROM products p
        JOIN categories c ON p.category_id = c.id
        WHERE p.id = ?
    ");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $category_name = $row['category_name'];
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <meta name="description" content="" >
    <link rel="icon" type="image/x-icon" href="./assets/images/favicon.ico">
    <link rel="stylesheet" href="./assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <link rel="stylesheet" href="./assets/plugin/nice-select/nice-select.css">
    <link rel="stylesheet" href="./assets/plugin/OwlCarousel2-2.3.4/dist/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="./assets/plugin/OwlCarousel2-2.3.4/dist/assets/owl.theme.default.min.css">
    <link rel="stylesheet" href="./assets/plugin/nouislider/nouislider.min.css">
    <link rel="stylesheet" href="./assets/plugin/slick/slick.css">
    <link rel="stylesheet" href="./assets/css/style.css">
</head>
<body>
<?php
include("includes/header.php");

?>
     <!-- Menu Section -->
    
  <!-- /Menu Section End -->
    <!-- breadcrumbs -->
      <nav class="container mt-4 mt-sm-4 mt-md-4 mt-lg-3 d-flex flex-wrap align-items-center gap-2 px-3">
        <div class="d-flex align-items-center gap-2">
          <a href="index.php">
            <svg class="text-primary" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 576 512" height="20px" width="20px" xmlns="http://www.w3.org/2000/svg">
              <path d="M280.37 148.26L96 300.11V464a16 16 0 0 0 16 16l112.06-.29a16 16 0 0 0 15.92-16V368a16 16 0 0 1 16-16h64a16 16 0 0 1 16 16v95.64a16 16 0 0 0 16 16.05L464 480a16 16 0 0 0 16-16V300L295.67 148.26a12.19 12.19 0 0 0-15.3 0zM571.6 251.47L488 182.56V44.05a12 12 0 0 0-12-12h-56a12 12 0 0 0-12 12v72.61L318.47 43a48 48 0 0 0-61 0L4.34 251.47a12 12 0 0 0-1.6 16.9l25.5 31A12 12 0 0 0 45.15 301l235.22-193.74a12.19 12.19 0 0 1 15.3 0L530.9 301a12 12 0 0 0 16.9-1.6l25.5-31a12 12 0 0 0-1.7-16.93z"></path>
            </svg>
          </a>
          <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" class="text-muted ml-2" height="18px" width="18px" xmlns="http://www.w3.org/2000/svg">
            <polyline points="9 18 15 12 9 6"></polyline>
          </svg>
        </div>
        <div class="d-flex align-items-center gap-2 ml-1">
          <a class="text-muted text-decoration-none pointer-events-none" href="#">Checkout</a>
        </div>
      </nav>
    <!-- end breadcrumbs -->
   
  


    
<div class="container py-5">
  <h2>Checkout</h2>

  <form method="POST" action="place-order.php">
    <div class="row">
      <!-- Customer Form -->
      <div class="col-md-6">
        <h4>Customer Details</h4>

        <div class="form-group">
          <label>Name</label>
          <input type="text" name="name" required class="form-control">
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" required class="form-control">
        </div>
        <div class="form-group">
          <label>Work Phone</label>
          <input type="text" name="work_phone" class="form-control">
        </div>
        <div class="form-group">
          <label>Cell Phone</label>
          <input type="text" name="cell_phone" class="form-control">
        </div>
        <div class="form-group">
          <label>Date of Birth</label>
          <input type="date" name="dob" class="form-control">
        </div>
        <div class="form-group">
          <label>Address</label>
          <textarea name="address" required class="form-control"></textarea>
        </div>

        <!-- ✅ Auto-filled Category -->
        <div class="form-group">
          <label>Category</label>
          <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($category_name); ?>" readonly>
        </div>

        <div class="form-group">
          <label>Remarks</label>
          <textarea name="remarks" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-success mt-3">Place Order</button>
      </div>

      <!-- Cart Summary -->
      <div class="col-md-6">
        <h4>Your Cart</h4>
        <ul class="list-group">
          <?php foreach ($cart as $item): 
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
          ?>
          <li class="list-group-item d-flex justify-content-between">
            <?php echo $item['name']; ?> × <?php echo $item['quantity']; ?>
            <span>Rs. <?php echo number_format($subtotal); ?></span>
          </li>
          <?php endforeach; ?>
          <li class="list-group-item d-flex justify-content-between font-weight-bold">
            Total
            <span>Rs. <?php echo number_format($total); ?></span>
          </li>
        </ul>
      </div>
    </div>
  </form>
</div>

  <?php
include("includes/footer.php");
?>
  <script src="./assets/js/jquery-3.6.0.min.js"></script>
  <script src="./assets/js/bootstrap.bundle.min.js"></script>
  <script src="./assets/plugin/nice-select/jquery.nice-select.min.js"></script>
  <script src="./assets/plugin/OwlCarousel2-2.3.4/dist/owl.carousel.min.js"></script>
  <script src="./assets/plugin/nouislider/nouislider.min.js"></script>
  <script src="./assets/plugin/slick/slick.min.js"></script>
  <script src="./assets/js/swiper.min.js"></script>
  <script src="./assets/js/easyzoom.js"></script>
  <script src="./assets/js/main.js"></script>
</body>
</html>