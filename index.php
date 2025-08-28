<?php
include("includes/db.php");

// Fetch products with their category names (limit to 4 or as needed)
$query = "
SELECT products.*, categories.name AS category_name 
FROM products 
JOIN categories ON products.category_id = categories.id 
ORDER BY products.id ASC LIMIT 4
";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gold Glow | eCommerce Template</title>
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
    <div class="container-fluid mt-2 mt-sm-2 mt-md-2 mt-lg-4">                       <?php
include("includes/db.php"); // Make sure this connects your database

$query = "SELECT * FROM categories";
$result = $conn->query($query);
?>
            <div class="d-block d-sm-block d-md-block d-lg-flex">
                <div class="container-left">
                    <div class="category-menu">
                        <div class="menu-title d-none d-sm-none d-md-none d-lg-block"><i class="fas fa-bars mr-2"></i></i>Jewelry Collections</div>
                        <ul class="list-unstyled">
                           
                        <?php while($row = $result->fetch_assoc()): ?>
            <li>
                <a href="#"><?php echo htmlspecialchars($row['name']); ?></a>
            </li>
        <?php endwhile; ?>
                        </ul>
                    </div>
                </div>
                <div class="container-right">
                     <div class="banner">
                         <div class="owl-carousel owl-theme banner-slider">
                             <div> <img src="./assets/images/banner/1.png"  alt="eCommerce Template"> </div>
                             <div> <img src="./assets/images/banner/2.png"  alt="eCommerce Template"> </div>
                         </div>
                     </div>
                </div>
            </div>
    </div>


     <!-- Our Policy -->
     <div class="our-policy container-fluid my-5 px-5">
        <div class="row text-center icon-link">
            <div class="col col-12 col-sm-6 col-md-6 col-lg-3 mb-0 mb-sm-0 mb-md-2 mb-lg-0">
                <a  href="#">
                    <svg class="text-muted mr-3" stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
                        <path d="M17 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
                        <path d="M5 17h-2v-4m-1 -8h11v12m-4 0h6m4 0h2v-6h-8m0 -5h5l3 5"></path>
                        <path d="M3 9l4 0"></path>
                    </svg>
                    <div>
                        <h2 class="h6 font-weight-bold text-dark mb-1">Free Shipping</h2>
                        <p class="text-muted mb-0">Orders over $100</p>
                    </div>
                </a>
            </div>
            <div class="col col-12 col-sm-6 col-md-6 col-lg-3 mb-0 mb-sm-0 mb-md-4 mb-lg-0">
                <a  href="#">
                    <svg class="h-5 w-5 text-muted mr-3 transition-transform transform hover:translate-y-n2 hover:text-primary" stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15 11v.01"></path>
                        <path d="M5.173 8.378a3 3 0 1 1 4.656 -1.377"></path>
                        <path d="M16 4v3.803a6.019 6.019 0 0 1 2.658 3.197h1.341a1 1 0 0 1 1 1v2a1 1 0 0 1 -1 1h-1.342c-.336 .95 -.907 1.8 -1.658 2.473v2.027a1.5 1.5 0 0 1 -3 0v-.583a6.04 6.04 0 0 1 -1 .083h-4a6.04 6.04 0 0 1 -1 -.083v.583a1.5 1.5 0 0 1 -3 0v-2l0 -.027a6 6 0 0 1 4 -10.473h2.5l4.5 -3h0z"></path>
                    </svg>
                    <div class="text-left">
                        <h2 class="h6 font-weight-bold text-dark mb-1">Money Back</h2>
                        <p class="text-muted mb-0">With a 30 day</p>
                    </div>
                </a>
            </div>
            <div class="col col-12 col-sm-6 col-md-6 col-lg-3 mb-0 mb-sm-0 mb-md-4 mb-lg-0">
                <a  href="#">
                    <svg class="h-5 w-5 text-muted mr-3 transition-transform transform hover:translate-y-n2 hover:text-primary" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M11.0049 2L18.3032 4.28071C18.7206 4.41117 19.0049 4.79781 19.0049 5.23519V7H21.0049C21.5572 7 22.0049 7.44772 22.0049 8V10H9.00488V8C9.00488 7.44772 9.4526 7 10.0049 7H17.0049V5.97L11.0049 4.094L5.00488 5.97V13.3744C5.00488 14.6193 5.58406 15.7884 6.56329 16.5428L6.75154 16.6793L11.0049 19.579L14.7869 17H10.0049C9.4526 17 9.00488 16.5523 9.00488 16V12H22.0049V16C22.0049 16.5523 21.5572 17 21.0049 17L17.7848 17.0011C17.3982 17.5108 16.9276 17.9618 16.3849 18.3318L11.0049 22L5.62486 18.3318C3.98563 17.2141 3.00488 15.3584 3.00488 13.3744V5.23519C3.00488 4.79781 3.28913 4.41117 3.70661 4.28071L11.0049 2Z"></path>
                    </svg>
                    <div class="text-left">
                        <h2 class="h6 font-weight-bold text-dark mb-1">Secure Payment</h2>
                        <p class="text-muted mb-0">Secured payment</p>
                    </div>
                </a>
            </div>
            <div class="col col-12 col-sm-6 col-md-6 col-lg-3 mb-0 mb-sm-0 mb-md-4 mb-lg-0">
                <a  href="#">
                    <svg class="h-5 w-5 text-muted mr-3 transition-transform transform hover:translate-y-n2 hover:text-primary" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path d="M21 12.22C21 6.73 16.74 3 12 3c-4.69 0-9 3.65-9 9.28-.6.34-1 .98-1 1.72v2c0 1.1.9 2 2 2h1v-6.1c0-3.87 3.13-7 7-7s7 3.13 7 7V19h-8v2h8c1.1 0 2-.9 2-2v-1.22c.59-.31 1-.92 1-1.64v-2.3c0-.7-.41-1.31-1-1.62z"></path>
                        <circle cx="9" cy="13" r="1"></circle>
                        <circle cx="15" cy="13" r="1"></circle>
                        <path d="M18 11.03A6.04 6.04 0 0 0 12.05 6c-3.03 0-6.29 2.51-6.03 6.45a8.075 8.075 0 0 0 4.86-5.89c1.31 2.63 4 4.44 7.12 4.47z"></path>
                    </svg>
                    <div class="text-left">
                        <h2 class="h6 font-weight-bold text-dark mb-1">Online Support</h2>
                        <p class="text-muted mb-0">Support 24/7</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
    <?php


// Fetch products with their category names (limit to 4 or as needed)
$query = "SELECT products.*, categories.name AS category_name 
FROM products 
JOIN categories ON products.category_id = categories.id 
ORDER BY products.id ASC LIMIT 4
";
$result = $conn->query($query);
?>

 <!-- Featured Products -->
<div class="container-fluid mt-100">
  <div class="product">
    <div class="product-head-title">Featured Products</div>
    <div class="owl-carousel product-slider">
      <?php while($row = $result->fetch_assoc()): ?>
      <div class="card product-card">
        <div class="card-image position-relative">
          <a href="product-details.php?id=<?php echo $row['id']; ?>">
            <img src="uploads/<?php echo $row['image']; ?>" class="first-image" alt="<?php echo htmlspecialchars($row['name']); ?>">  </a><a href="product-details.php?id=<?php echo $row['id']; ?>" class="btn rounded-0 d-flex" title="Cart">
    <i class="fas fa-shopping-cart mt-1"></i>
    <span class="ml-2 d-none d-sm-none d-md-none d-lg-block">Add to cart</span>
</a>
          <div class="product-action d-flex justify-content-center">
           
          </div>
        </div>
        <div class="product-contain px-3 pt-2 pb-4">
          <span class="discount-title"><?php echo htmlspecialchars($row['category_name']); ?></span>
          <span class="discount-badge">20% OFF</span>
          <div class="product-rating mb-3">
            <small class="text-warning">
              <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
            </small>
          </div>
          <div class="product-title mb-2">
            <a href="product-details.php?id=<?php echo $row['id']; ?>">
              <?php echo htmlspecialchars($row['name']); ?>
            </a>
          </div>
          <div class="product-price">
            <div class="d-block">
              <span class="sell-price">Rs. <?php echo number_format($row['price']); ?></span>
              <span class="text-muted strike-through ml-2"><s>Rs. <?php echo number_format($row['price'] + 200); ?></s></span>
            </div>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
</div>


    <!-- <div class="hero-banner-area mt-100">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-4 col-sm-6 mb-4">
                    <div class="hero-banner-item">
                        <img src="assets/images/banner/banner1.png" alt="banner">
                        <div class="hero-banner-item-overly">
                            <div class="hero-banner-item-overly-full">
                                <div class="hero-banner-title">
                                    Most popular
                                </div>
                                <div class="hero-banner-sub-title">
                                    Gold Jewel Set
                                </div>
                                <div class="show-more">
                                    <a  href="shop.php">More View</a>
                                </div>
                          </div>
                        </div>
                    </div>
                </div>
              
            </div>
        </div>
    </div> -->

    

      <!-- Brand Section -->
      <div class="container-fluid brand-section mt-50 mb-4">
        <div class="brand-logos">
            <div>
                <img src="./assets/images/brand/1.png" height="100">
            </div>
            <div>
                <img src="./assets/images/brand/2.png" height="100">
            </div>
            <div>
                <img src="./assets/images/brand/3.png" height="100">
            </div>
            <div>
                <img src="./assets/images/brand/4.png" height="100">
            </div>
            <div>
                <img src="./assets/images/brand/5.png" height="100">
            </div>
            <div>
                <img src="./assets/images/brand/6.png" height="100">
            </div>
            <div>
                <img src="./assets/images/brand/7.png" height="100">
            </div>
        </div>
   </div>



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