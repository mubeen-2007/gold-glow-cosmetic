<?php
session_start();
include("includes/db.php");
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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

?>


<section class="auth-section">
    <div class="mt-4">
        <div class="mb-4 d-flex align-items-center justify-content-center gap-2">
            <img class="h-7" src="./assets/images/logo.png" alt="logo" style="height: 1.75rem;">
        </div>
        <h2 class="mb-4 text-center h5 font-weight-bold text-secondary">
            Welcome back! Please log in to continue.
        </h2>
        
        <!-- Login Form Starts -->
        <form method="POST" action="">
            <div class="form-group position-relative mb-4">
                <input type="text" name="username" class="form-control" placeholder="Username" required autocomplete="off">
            </div>
            <div class="form-group position-relative mb-4">
                <input type="password" name="password" class="form-control input-password" placeholder="Password" required>
                <div class="toggle-password">
                    <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                        <line x1="1" y1="1" x2="23" y2="23"></line>
                    </svg>
                </div>
            </div>
            <button class="btn btn-primary btn-block font-weight-bold custom-btn-p" type="submit">
                Login
            </button>
        </form>
        <!-- Login Form Ends -->

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $username = $_POST['username'];
            $password = sha1($_POST['password']); // SHA1 hashing

            $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ? AND password = ?");
            $stmt->bind_param("ss", $username, $password);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($admin = $result->fetch_assoc()) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['name'];
                $_SESSION['admin_username'] = $admin['username'];
                header("Location: admin-dashboard.php");
                exit;
            } else {
                echo "<p style='color:red; text-align:center;'>Invalid credentials</p>";
            }
        }
        ?>
    </div>
</section>

     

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