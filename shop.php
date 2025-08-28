<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop</title>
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
        <!-- breadcrumbs -->
      <nav class="container-fluid mt-4 mt-sm-4 mt-md-4 mt-lg-3 d-flex flex-wrap align-items-center gap-2 px-3">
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
          <a class="text-muted text-decoration-none pointer-events-none" href="#">Shop</a>
        </div>
      </nav>
    <!-- end breadcrumbs -->
    <div class="shop-section">
        <!-- section -->
        <div class="mb-5 mt-50">
           <!-- container -->
           <div class="container-fluid">
              <!-- row -->
              <div class="row gx-10">
                 <!-- col -->
                 <aside class="col-lg-3 col-md-4 mb-2 order-2 order-sm-2 order-md-2 order-lg-1" id="filterSection">
                    <div class="mb-4 border-bottom pb-3 filter-box-item">
                        <!-- Category -->
                        <?php
include("includes/db.php"); // Make sure this connects your database

$query = "SELECT * FROM categories";
$result = $conn->query($query);
?>

<p class="mb-3 filter-title">Category</p>
<hr>
<div class="mt-4 filter-category">
    <ul class="list-unstyled">
        <?php while($row = $result->fetch_assoc()): ?>
            <li>
                <a href="#"><?php echo htmlspecialchars($row['name']); ?></a>
                <span class="p-count">(<?php echo $row['product_count']; ?>)</span>
            </li>
        <?php endwhile; ?>
    </ul>
</div>

                     </div>
                          <!-- <div class="mb-4 border-bottom pb-3 filter-box-item">
                             <p class="mb-3 filter-title">Filter by price</p>
                             <hr>
                             <div class="mt-4">
                                <div id="priceRange" class="mb-4"></div>
                                <small class="text-muted">Price:</small>
                                <span id="priceRange-value" class="small"></span>
                             </div>
                          </div> -->

                          <!-- <div class="mb-4 border-bottom pb-3 filter-box-item">
                            <p class="mb-3 filter-title">Color</p>
                            <hr>
                            <div class="mt-4">
                                <div class="form-check mb-2 d-flex justify-content-between p-0">
                                    <div>
                                        <input class="form-check-input" type="checkbox" value="" id="tRed" checked>
                                        <label class="form-check-label" for="tRed">Red</label>
                                    </div>
                                    <span class="p-count">(5)</span>
                                </div>
                                <div class="form-check mb-2 d-flex justify-content-between p-0">
                                     <div>
                                         <input class="form-check-input" type="checkbox" value="" id="tBlue">
                                         <label class="form-check-label" for="tBlue">Blue</label>
                                     </div>
                                     <span class="p-count">(2)</span>
                                </div>
                                <div class="form-check mb-2 d-flex justify-content-between p-0">
                                    <div>
                                        <input class="form-check-input" type="checkbox" value="" id="tBlack">
                                        <label class="form-check-label" for="tBlack">Black</label>
                                    </div>
                                    <span class="p-count">(2)</span>
                                </div>
                            </div>
                         </div> -->

                         <!-- <div class="mb-4 border-bottom pb-3 filter-box-item">
                            <p class="mb-3 filter-title">Size</p>
                            <hr>
                            <div class="mt-4">
                             <div class="form-check mb-2 d-flex justify-content-between p-0">
                                 <div>
                                     <input class="form-check-input" type="checkbox" value="" id="tSmall" checked>
                                     <label class="form-check-label" for="tSmall">Small</label>
                                 </div>
                                <span class="p-count">(2)</span>
                             </div>
                             <div class="form-check mb-2 d-flex justify-content-between p-0">
                                <div>
                                    <input class="form-check-input" type="checkbox" value="Medium" id="tMedium">
                                    <label class="form-check-label" for="tMedium">Medium</label>
                                </div>
                                <span class="p-count">(2)</span>
                             </div>
                             <div class="form-check mb-2 d-flex justify-content-between p-0">
                                <div>
                                    <input class="form-check-input" type="checkbox" value="Large" id="tLarge">
                                    <label class="form-check-label" for="tLarge">Large</label>
                                </div>
                                <span class="p-count">(2)</span>
                             </div>
                            </div>
                         </div> -->
                         <!-- <div class="mb-4 border-bottom pb-3 filter-box-item">
                            <p class="mb-3 filter-title">Rating</p>
                            <hr>
                            <div class="mt-4">
                                <div class="form-check mb-2 p-0 d-flex justify-content-between">
                                    <div>
                                        <input class="form-check-input" type="checkbox" value="" id="rating5">
                                        <label class="form-check-label" for="rating5">
                                           <i class="fas fa-star text-warning"></i>
                                           <i class="fas fa-star text-warning"></i>
                                           <i class="fas fa-star text-warning"></i>
                                           <i class="fas fa-star text-warning"></i>
                                           <i class="fas fa-star text-warning"></i>
                                        </label>
                                    </div>
                                    <span class="p-count">(2)</span>
                                 </div>
                                 <div class="form-check mb-2 p-0 d-flex justify-content-between">
                                    <div>
                                        <input class="form-check-input" type="checkbox" value="" id="rating4">
                                        <label class="form-check-label" for="rating4">
                                           <i class="fas fa-star text-warning"></i>
                                           <i class="fas fa-star text-warning"></i>
                                           <i class="fas fa-star text-warning"></i>
                                           <i class="fas fa-star text-warning"></i>
                                           <i class="far fa-star text-warning"></i>
                                        </label>
                                    </div>
                                    <span class="p-count">(2)</span>
                                 </div>
                                 <div class="form-check mb-2 p-0 d-flex justify-content-between">
                                    <div>
                                        <input class="form-check-input" type="checkbox" value="" id="rating3">
                                        <label class="form-check-label" for="rating3">
                                           <i class="fas fa-star text-warning"></i>
                                           <i class="fas fa-star text-warning"></i>
                                           <i class="fas fa-star text-warning"></i>
                                           <i class="far fa-star text-warning"></i>
                                           <i class="far fa-star text-warning"></i>
                                        </label>
                                    </div>
                                    <span class="p-count">(2)</span>
                                 </div>
                                 <div class="form-check mb-2 p-0 d-flex justify-content-between">
                                    <div>
                                        <input class="form-check-input" type="checkbox" value="" id="rating2">
                                        <label class="form-check-label" for="rating2">
                                           <i class="fas fa-star text-warning"></i>
                                           <i class="fas fa-star text-warning"></i>
                                           <i class="far fa-star text-warning"></i>
                                           <i class="far fa-star text-warning"></i>
                                           <i class="far fa-star text-warning"></i>
                                        </label>
                                    </div>
                                    <span class="p-count">(2)</span>
                                 </div>
                                 <div class="form-check mb-2 p-0 d-flex justify-content-between">
                                    <div>
                                        <input class="form-check-input" type="checkbox" value="" id="ratingOne">
                                        <label class="form-check-label" for="ratingOne">
                                           <i class="fas fa-star text-warning"></i>
                                           <i class="far fa-star text-warning"></i>
                                           <i class="far fa-star text-warning"></i>
                                           <i class="far fa-star text-warning"></i>
                                           <i class="far fa-star text-warning"></i>
                                        </label>
                                    </div>
                                    <span class="p-count">(2)</span>
                                 </div>
                            </div>
                         </div> -->
                 </aside>   
                 <section class="col-lg-9 col-md-12 order-1 order-sm-1 order-md-1 order-lg-2">
            <?php
include("includes/db.php");

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search !== '') {
    $searchEscaped = $conn->real_escape_string($search);
    $query = "
        SELECT products.*, categories.name AS category_name
        FROM products
        JOIN categories ON products.category_id = categories.id
        WHERE products.name LIKE '%$searchEscaped%'
    ";
} else {
    $query = "
        SELECT products.*, categories.name AS category_name
        FROM products
        JOIN categories ON products.category_id = categories.id
    ";
}

$result = $conn->query($query);
if (!$result) {
    die("SQL Error: " . $conn->error);
}
?>
          
          
<div class="product mt-4">
    <div class="row row-cols-xl-3 row-cols-lg-3 row-cols-2 row-cols-md-2 mt-1">
        <?php while($row = $result->fetch_assoc()): ?>
        <div class="col mb-3">
            <div class="card product-card">
                <div class="card-image position-relative">
                    <a href="<?php echo $row['id']; ?>">
                        <img style="pointer-events: none;"  src="uploads/<?php echo $row['image']; ?>" class="first-image" alt="<?php echo htmlspecialchars($row['name']); ?>">
                    </a><a href="product-details.php?id=<?php echo $row['id']; ?>" class="btn rounded-0 d-flex" title="Cart">
    <i class="fas fa-shopping-cart mt-1"></i>
    <span class="ml-2 d-none d-sm-none d-md-none d-lg-block">Add to cart</span>
</a>

                    <div class="product-action d-flex justify-content-center">
                       
                    </div>
                </div>
                <div class="product-contain px-3 pt-2 pb-4">
                    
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
        </div>
        <?php endwhile; ?>
    </div>
</div>

                     
                 </section>
              </div>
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