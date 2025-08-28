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
             <!-- Header Section Start -->
    <header class="bg-white header-container">
        <div class="offer-slider-section d-none d-sm-none d-md-none d-lg-block">
            <div class="owl-carousel owl-theme offer-slider text-center">
                <div class="mt-2 d-flex justify-content-center">
                    <svg width="22px" class="text-white mr-2 transition-transform transform hover:translate-y-n2 hover:text-primary" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path fill="none" d="M0 0h24v24H0z"></path>
                        <path d="M21 12.22C21 6.73 16.74 3 12 3c-4.69 0-9 3.65-9 9.28-.6.34-1 .98-1 1.72v2c0 1.1.9 2 2 2h1v-6.1c0-3.87 3.13-7 7-7s7 3.13 7 7V19h-8v2h8c1.1 0 2-.9 2-2v-1.22c.59-.31 1-.92 1-1.64v-2.3c0-.7-.41-1.31-1-1.62z"></path>
                        <circle cx="9" cy="13" r="1"></circle>
                        <circle cx="15" cy="13" r="1"></circle>
                        <path d="M18 11.03A6.04 6.04 0 0 0 12.05 6c-3.03 0-6.29 2.51-6.03 6.45a8.075 8.075 0 0 0 4.86-5.89c1.31 2.63 4 4.44 7.12 4.47z"></path>
                    </svg>
                    <span class="mt-1">
                        Need Help? Support Open 24/7 
                    </span>
                </div>
                <div class="mt-2"> 
                    <svg width="22px" class="text-white mr-2" stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
                        <path d="M17 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
                        <path d="M5 17h-2v-4m-1 -8h11v12m-4 0h6m4 0h2v-6h-8m0 -5h5l3 5"></path>
                        <path d="M3 9l4 0"></path>
                    </svg>
                    <span class="mt-1">
                        Free Shipping On All Orders 
                    </span>
                </div>
            </div>
        </div>
         <div class="container-fluid  border">
            <div class="d-block d-sm-block d-md-block d-lg-flex py-3">
                <div class="container-left">
                    <div class="text-center text-sm-center text-md-center text-lg-left">
                       <a href="index.php">
                           <img src="./assets/images/logo.png" alt="logo">
                       </a>
                    </div>
                </div>
                <div class="container-right">
                    <div class="row">
                        <div class="col-6 col-sm-6 col-md-6 col-lg-8 pl-0 main-menu">
                         <a href="#" class="d-table d-sm-table d-md-table d-lg-none mt-2 menu-toggle ml-4"><i class="fas fa-bars"></i> </a>
                         <ul class="nav d-none d-sm-none d-md-none d-lg-flex">
                             <li class="nav-item">
                               <a class="nav-link mr-3" href="index.php">Home</a>
                             </li>
                             <li class="nav-item">
                               <a class="nav-link mr-3" href="shop.php">Cosmetic</a>
                             </li>
                             <li class="nav-item">
                               <a class="nav-link mr-3" href="shop.php">Jewellery</a>
                             </li>
                             

                          



                            <li><a href="about.php">About Us</a></li>
                            

                            <li><a href="login.php">Login</a>
                               
                            </li>

                         </ul>
                        </div>

                        <div class="col-6 col-sm-6 col-md-6 col-lg-4">
       <ul class="nav justify-content-end align-items-center">

  <!-- Search Bar -->
  <li class="nav-item mr-2">
    <form class="form-inline d-flex" method="GET" action="shop.php">
  <input class="form-control mr-2" type="search" name="search" placeholder="Search products..." 
         value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" required>
  <button class="btn custom-search-btn" type="submit">Search</button>
</form>
  </li>

  <!-- Cart Icon -->
  <li class="nav-item">
    <a class="nav-link font-weight-bold d-flex align-items-center" href="cart.php">
      <i class="fas fa-shopping-cart mt-1"></i>
      <span class="d-none d-sm-none d-md-none d-lg-block ml-2">
        <span>0</span> <span>items</span>
      </span>
    </a>
  </li>

</ul>

                           <div class="search-container">
                             <!-- Modal -->
                             <div class="modal fade" id="searchModal" tabindex="-1" aria-hidden="true">
                                 <div class="modal-dialog modal-xl">
                                 <div class="modal-content rounded-0">
                                     <div class="modal-body">
                                          <div class="row">
                                              <div class="col-lg-6 offset-lg-3 d-flex">
                                                <div class="form-group has-search w-100 mb-0 position-relative">
                                                    <span class="fas fa-search form-control-feedback cursor-printer"></span>
                                                    <input type="text" class="form-control py-4 rounded-0" placeholder="Search">
                                                </div>
                                                <button type="button" class="close mb-2 ml-3" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                              </div>
                                          </div>
                                     </div>
                                 </div>
                                 </div>
                             </div>
                           </div>
                        </div>
                    </div>
                </div>
            </div>
         </div>
    </header>
            <!-- Header Section End -->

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