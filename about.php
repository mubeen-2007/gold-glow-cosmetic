<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About</title>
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
include("includes/db.php");
include("includes/header.php");

?>
     <!-- Menu Section -->
    <div class="container-fluid mt-2 mt-sm-2 mt-md-2 mt-lg-4">
        <div class="d-block d-sm-block d-md-block d-lg-flex">
            <div class="container-left">
                <div class="category-menu" style="display: none;">
                    <div class="menu-title d-none d-sm-none d-md-none d-lg-block"><i class="fas fa-bars mr-2"></i></i>Jewelry Collections</div>
                    <ul class="list-unstyled">
                        <li>
                            <a href="#" class="more-menu">Accessory Types</a>
                            <ul class="list-unstyled">
                                <li>
                                    <a href="#" class="more-menu">Chokers</a>
                                    <ul class="list-unstyled">
                                        <li><a href="#">Gold Choker</a></li>
                                        <li><a href="#">Silver Choker</a></li>
                                    </ul>
                                </li>
                                <li><a href="#">Pendants</a></li>
                                <li><a href="#">Chains</a></li>
                                <li><a href="#">Collar Necklaces</a></li>
                            </ul>
                        </li>
                        <li><a href="#">Pearls</a></li>
                        <li><a href="#">Silver Pieces</a></li>
                        <li>
                            <a href="#" class="more-menu">Chain Jewelry</a>
                            <ul class="list-unstyled">
                                <li><a href="#">Pendants</a></li>
                                <li><a href="#">Bracelets</a></li>
                                <li><a href="#">Belly Chains</a></li>
                                <li><a href="#">Nose Rings</a></li>
                            </ul>
                        </li>
                        <li><a href="#">Cufflinks</a></li>
                        <li><a href="#">Black Cardamom Jewelry</a></li>
                        <li><a href="#">Fancy Earrings</a></li>
                        <li><a href="#">Platinum Pieces</a></li>
                        <li><a href="#">Gold Items</a></li>
                        <li><a href="#">Toe Rings</a></li>
                        <li><a href="#">Featured Items</a></li>
                    </ul>
                </div>
            </div>
            <div class="container-right"></div>
        </div>
    </div>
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
          <a class="text-muted text-decoration-none pointer-events-none" href="#">About</a>
        </div>
      </nav>
    <!-- end breadcrumbs -->
     
    <section class="about-section">
        <div class="container mt-50">
             <div class="text-center">
               <h1>About Us</h1>
             </div>
             <div class="about-desc mt-4">
                 <p>Welcome to GoldGlow, where timeless beauty meets elegant craftsmanship. We are passionate about helping you shine—inside and out. At GoldGlow, we offer a luxurious collection of high-quality cosmetics and exquisite jewelry designed to enhance your natural beauty and express your unique style. Whether you're looking for a radiant glow with our skincare and makeup products, or searching for the perfect piece of jewelry to elevate your look, we’re here to bring a touch of sparkle to your everyday. With a focus on quality, authenticity, and affordability, GoldGlow is your trusted destination for all things beautiful.</p>
             </div>
        </div>
    </section>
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
                    <!--Policy end -->
<!--Section start -->
<section class="py-5">
	<div class="container">
		<div class="row align-items-center gx-4">
			<div class="col-md-5">
				<div class="ms-md-2 ms-lg-5"><img class="img-fluid rounded-3" src="uploads/blog-1.png"></div>
			</div>
			<div class="col-md-6 offset-md-1">
				<div class="ms-md-2 ms-lg-5">
					<span class="text-muted">Our Story</span>
					<h2 class="display-5 fw-bold">The GoldGlow Journey</h2>
					<p class="lead">GoldGlow was born from a passion for beauty and elegance. Blending premium cosmetics with timeless jewelry,</p>
					<p class="lead mb-0">we set out to create a brand that empowers confidence and self-expression. Every product reflects our love for quality, style, and the radiant glow that lives within you. This is more than beauty — it’s the GoldGlow way.</p>
				</div>
			</div>
		</div>
	</div>
</section>
<!--Section -end -->
  <!-- notification -->
  <div class="notification">
      <div class="d-flex position-relative">
          <a href="#"><img src="./assets/images/product/1.png" alt="Rose gold pendant"></a>
          <div class="notification-text">
              <p class="m-0">Someone in New York, USA purchased a</p>
              <h4 class="m-0"><a href="#" >Pendant in rose gold</a></h4>
              <small class="text-primary">About 8 days ago</small>
          </div>
          <button class="close-button"><i class="fas fa-times"></i></button>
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