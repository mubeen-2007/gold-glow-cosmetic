<?php
session_start();
$cart = $_SESSION['cart'] ?? [];
$total = 0;
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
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
include("includes/db.php");

?>
   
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
          <a class="text-muted text-decoration-none pointer-events-none" href="#">Cart</a>
        </div>
      </nav>
    <!-- end breadcrumbs -->
     


    <section class="cart-section py-5">
  <div class="container px-4">
    <div class="row">
      <!-- Cart Items Column -->
      <div class="col-12 col-lg-7 mb-4 mb-lg-0">
        <?php if (count($cart) > 0): ?>
          <!-- Header Row -->
          <div class="row font-weight-bold d-none d-md-flex border-bottom pb-2 mb-3">
            <div class="col-md-4">Product</div>
            <div class="col-md-2">Price</div>
            <div class="col-md-2">Quantity</div>
            <div class="col-md-2">Total</div>
            <div class="col-md-2">Remove</div>
          </div>

          <!-- Product Rows -->
          <?php foreach ($cart as $item): 
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
          ?>
            <div class="row product-item mb-3 bg-light rounded p-2 align-items-center">
              <!-- Product Info -->
              <div class="col-md-4 d-flex">
                <img src="uploads/<?php echo $item['image']; ?>" width="60" class="rounded mr-2">
                <div>
                  <strong><?php echo $item['name']; ?></strong><br>
                  <small>#PRD<?php echo $item['id']; ?></small>
                </div>
              </div>

              <!-- Price -->
              <div class="col-md-2">
                Rs. <?php echo number_format($item['price']); ?>
              </div>

              <!-- Quantity -->
              <div class="col-md-2">
                <input type="number" value="<?php echo $item['quantity']; ?>" class="form-control w-75" readonly>
              </div>

              <!-- Subtotal -->
              <div class="col-md-2">
                Rs. <?php echo number_format($subtotal); ?>
              </div>

              <!-- Remove Button -->
              <div class="col-md-2">
                <a href="remove-from-cart.php?id=<?php echo $item['id']; ?>" 
                   class="btn btn-danger btn-sm" 
                   onclick="return confirm('Remove this item?');">✕</a>
              </div>
            </div>
          <?php endforeach; ?>

        <?php else: ?>
          <div class="alert alert-info">🛒 Your cart is empty. Add some products!</div>
        <?php endif; ?>
      </div>

      <!-- Order Summary Column -->
      <div class="col-12 col-lg-5 pl-lg-4">
        <div class="bg-white p-4 shadow-sm rounded">
          <h4 class="mb-3">Order Summary</h4>
          <ul class="list-unstyled">
            <li class="d-flex justify-content-between">
              Items Total: <span>Rs. <?php echo number_format($total); ?></span>
            </li>
            <li class="d-flex justify-content-between font-weight-bold">
              Total to Pay: <span>Rs. <?php echo number_format($total); ?></span>
            </li>
          </ul>
          <?php if (count($cart) > 0): ?>
            <a href="checkout.php" class="btn btn-primary mt-3 w-100">Proceed to Checkout</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>


  <!-- notification -->
 

  <?php
include("includes/footer.php");
?>
  <!-- end notification -->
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