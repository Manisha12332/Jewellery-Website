<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jewellery</title>
    <link rel="icon" href="assets/images/icon.png" type="image/png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" media="all">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/css.css">
</head>

<body>
    <!-- Topbar -->
    <div class="topbar">
        <div class="top-left">
            <span><i class="fa-solid fa-envelope"></i> info@jewellery.com</span>
        </div>

        <div class="top-search">
            <div class="searchInput">
                <input type="text" placeholder="Search for products, brands and more">
                <i class="fa fa-search"></i>
                <div class="resultBox"></div>
            </div>
        </div>

        <div class="top-right">
            <div class="icon-item dropdown">
                <i class="fa-regular fa-user"></i>
                <span>Account</span>

                <div class="dropdown-menu-custom">
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                </div>
            </div>

            <a href="whistlist.php">
                <div class="icon-item">
                    <i class="fa-solid fa-heart"></i>
                    <span>Whistlist</span>
                </div>
            </a>
            <a href="cart.php">
                <div class="icon-item">
                    <i class="fas fa-cart-shopping"></i>
                    <span class="cart-count">3</span>
                    <span>Cart</span>
                </div>
            </a>
        </div>
    </div>

    <!-- Navbar -->
    <div class="navbarrr">
        <div class="logo">
            <img src="assets/images/logo.png" alt="Logo">
        </div>

        <!-- Hamburger Button (only visible on small screens) -->
        <button class="hamburger d-block d-lg-none btn" type="button" data-bs-toggle="offcanvas"
            data-bs-target="#offcanvasMenu" aria-controls="offcanvasMenu">
            <i class="fa fa-bars"></i>
        </button>

        <!-- Desktop Nav Menu -->
        <div class="nav-menu d-none d-lg-flex">
            <a href="index.php">Home</a>
            <a href="jewellery.php">Jewellery</a>
            <div class="collection-dropdown">
                <a class="collection-link" href="collection.php">
                    Collection <i class="fa-solid fa-angle-down"></i>
                </a>
                <ul class="collection-menu">
                    <li><a class="collection-item" href="gold.php">Gold Collection</a></li>
                    <li><a class="collection-item" href="silver.php">Silver Collection</a></li>
                    <li><a class="collection-item" href="diamond.php">Diamond Wear</a></li>
                    <!-- <li><a class="collection-item" href="ruby.php">Ruby Collection</a></li> -->
                </ul>
            </div>

            <a href="aboutus.php">About Us</a>
            <a href="contact.php">Contact Us</a>
        </div>
    </div>

    <!-- Offcanvas for Mobile Menu -->
    <div class="offcanvas offcanvas-start cstm-bdy" tabindex="-1" id="offcanvasMenu"
        aria-labelledby="offcanvasMenuLabel">
        <div class="offcanvas-header cstm-hd">
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body menubar">
            <a href="index.php" class="d-block mb-2">Home</a>
            <a href="jewellery.php" class="d-block mb-2">Jewellery</a>
            <a href="jewellery.php" class="d-block mb-2">Collection</a>
            <a href="aboutus.php" class="d-block mb-2">About Us</a>
            <a href="contact.php" class="d-block mb-2">Contact Us</a>
            <a href="login.php" class="d-block mb-2">Sign In</a>
            <a href="register.php" class="d-block mb-2">Sign Up</a>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
<script>
    document.getElementById("hamburgerBtn").addEventListener("click", function() {
        document.getElementById("mobileMenu").classList.toggle("show");
    });
</script>

<script src="assets/js/js.js"></script>


<script src="	https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<!-- Modal -->


</html>