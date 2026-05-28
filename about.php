<?php
$conn = mysqli_connect("localhost", "root", "", "bentaph");
session_start();
$check = isset($_SESSION['id']) && $_SESSION['id'] != '';
$row = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM users WHERE id = '$check'"));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="styles/style.css" rel="stylesheet">
    <title>Benta.ph - About Us</title>
    <style>
        .bg-gradient-intro {
            background:
                linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                url("assets/images/bg-about.jpg");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            padding: 140px 0 !important;
        }
    </style>
</head>

<body>
    <div class="modal fade" id="logoutConfirmation" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5">Logout Confirmation</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to logout?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-danger" onClick="logout('logout.php')">Logout</button>
                </div>
            </div>
        </div>
    </div>
    <div class="min-vh-100 d-flex flex-column">
        <header>
            <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
                <div class="container">
                    <a class="navbar-brand fs-4 fw-semibold" href="home.php">
                        Benta.ph
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <?php if (isset($row['id'])) { ?>
                            <ul class="navbar-nav ms-auto">
                                <li class="nav-item">
                                    <a class="nav-link" href="shop.php">Shop</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link position-relative" href="cart.php">
                                        Cart
                                        <?php
                                        $q = mysqli_query($conn, "SELECT * FROM carts WHERE user_id = $_SESSION[id]");
                                        $count = mysqli_num_rows($q);
                                        if ($count > 0) {
                                            echo "
                                            <span class='position-absolute top-0 start-60 translate-middle badge rounded-pill bg-danger'>
                                                $count
                                                <span class='visually-hidden'>unread messages</span>
                                            </span>
                                        ";
                                        }
                                        ?>
                                    </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle active" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <?php echo $row['fullname']; ?>
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center gap-2" href="profile.php">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person" viewBox="0 0 16 16">
                                                    <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z" />
                                                </svg>
                                                Profile
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center gap-2" href="#" data-bs-toggle="modal" data-bs-target="#logoutConfirmation">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-right" viewBox="0 0 16 16">
                                                    <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0z" />
                                                    <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z" />
                                                </svg>
                                                Logout
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        <?php
                        } else {
                        ?>
                            <a href="index.php" class="btn btn-light text-primary ms-auto">
                                Sign In
                            </a>
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </nav>
        </header>
        <main class="flex-grow-1">
            <section class="bg-gradient-intro mt-5">
                <div class="container d-flex justify-content-center align-items-center flex-column text-center">
                    <h1 class="text-white display-3 fw-semibold">
                        Welcome to Benta.ph
                    </h1>
                    <p class="text-white lead fs-3">
                        Your Ultimate Online Shopping Destination!
                    </p>
                    <a href="shop.php" class="btn btn-outline-light" style="padding: 10px 40px;">
                        Shop Now
                    </a>
                </div>
            </section>
            <section class="container py-5">
                <div class="d-flex justify-content-between gap-4 flex-lg-row flex-column">
                    <div>
                        <h2>About Benta.ph</h2>
                        <p class="lead">
                            At Benta.ph, we believe that everyone deserves access to quality products without breaking the bank. Our mission is to bring you a
                            diverse range of affordable items that cater to your everyday needs and special occasions alike. Whether you're shopping for the latest
                            fashion trends, home essentials, electronics, or unique gifts, Benta.ph is your go-to online store.
                        </p>
                    </div>
                    <img src="assets/images/about-1.webp" alt="About Benta.ph" class="img-fluid rounded-4 object-fit-cover" style="width: 600px; height: 400px;">
                </div>
                <div class="d-flex justify-content-between gap-4 mt-5 flex-lg-row flex-column">
                    <img src="assets/images/about-2.png" alt="About Benta.ph" class="img-fluid rounded-4 object-fit-cover order-1 order-lg-0" style="width: 600px; height: 400px;">
                    <div class="order-0 order-lg-1">
                        <h2>Our Goal: Affordability Meets Quality</h2>
                        <p class="lead">
                            Benta.ph is committed to offering the best prices on the market without compromising on quality. We understand the importance of
                            value for money, and our goal is to make shopping a delightful experience by providing high-quality products at prices you can afford.
                            By sourcing directly from manufacturers and trusted suppliers, we ensure that our customers get the best deals available.
                        </p>
                    </div>
                </div>
            </section>
            <section class="py-5 bg-primary">
                <div class="container">
                    <h1 class="display-5 text-center fw-semibold text-white">
                        Why Benta.ph?
                    </h1>
                    <div class="row mt-2 g-2 gap-2 d-flex align-items-center justify-content-center w-100 mt-4">
                        <div class="col-12 col-md-6 col-lg-4 col-xl-3 card">
                            <div class="card-body text-center d-flex align-items-center justify-content-center flex-column">
                                <h5 class="card-title">Wide Selection</h5>
                                <p class="card-subtitle">
                                    From trendy apparel and accessories to household gadgets and tech innovations, our extensive catalog has
                                    something for everyone.
                                </p>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-4 col-xl-3 card">
                            <div class="card-body text-center d-flex align-items-center justify-content-center flex-column">
                                <h5 class="card-title">Customer Satisfaction</h5>
                                <p class="card-subtitle">
                                    Your satisfaction is our top priority. We strive to provide excellent customer service, fast shipping,
                                    and a hassle-free return policy.
                                </p>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-4 col-xl-3 card">
                            <div class="card-body text-center d-flex align-items-center justify-content-center flex-column">
                                <h5 class="card-title">Secure Shopping</h5>
                                <p class="card-subtitle">
                                    Shop with confidence knowing that your transactions are safe and secure with our advanced encryption
                                    technology.
                                </p>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-4 col-xl-3 card">
                            <div class="card-body text-center d-flex align-items-center justify-content-center flex-column">
                                <h5 class="card-title">Community Focus</h5>
                                <p class="card-subtitle">
                                    We are proud to support local businesses and artisans by featuring their products on our platform,
                                    promoting sustainable and ethical shopping practices.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="container py-4">
                <h2>Latest Products</h2>
                <p class="lead">Check out our latest products!</p>
                <div class="row mt-2 g-4">
                    <?php
                    $q = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 5");
                    while ($row = mysqli_fetch_array($q)) {
                    ?>
                        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                            <div class="card h-100">
                                <img src="<?php echo $row['image_url']; ?>" class="card-img-top img-fluid" alt="Placeholder image">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title"><?php echo $row['product_name']; ?></h5>
                                    <div class="mb-2">
                                        <span class="badge text-bg-secondary"><?php echo $row['category']; ?></span>
                                    </div>
                                    <p class="card-text text-primary fs-5 lead">
                                        ₱<?php echo number_format($row['price'], 2); ?>
                                    </p>
                                    <a href='product-details.php?id=<?php echo $row['id']; ?>' class='btn btn-primary mt-auto'>View Details</a>
                                </div>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </section>
        </main>
        <footer class="bg-dark text-light p-4">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <h5 class="fw-bold">Benta.ph</h5>
                        <p>
                            Your Ultimate Online Shopping Destination!
                        </p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <h6 class="fw-semibold">Quick Links</h6>
                        <ul class="list-unstyled">
                            <li><a href="home.php" class="text-light text-decoration-underline">Home</a></li>
                            <li><a href="shop.php" class="text-light text-decoration-underline">Shop</a></li>
                            <li><a href="cart.php" class="text-light text-decoration-underline">Cart</a></li>
                            <li><a href="profile.php" class="text-light text-decoration-underline">Profile</a></li>
                        </ul>
                    </div>
                    <div class="col-md-4 mb-3">
                        <h6 class="fw-semibold">Connect With Us</h6>
                        <div class="d-flex gap-3 mt-2 flex-wrap">
                            <a href="#" class="text-light fs-5 d-flex align-items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-facebook" viewBox="0 0 16 16">
                                    <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951" />
                                </svg>
                                Facebook
                            </a>
                            <a href="#" class="text-light fs-5 d-flex align-items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-instagram" viewBox="0 0 16 16">
                                    <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.9 3.9 0 0 0-1.417.923A3.9 3.9 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.9 3.9 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.9 3.9 0 0 0-.923-1.417A3.9 3.9 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599s.453.546.598.92c.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.5 2.5 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.5 2.5 0 0 1-.92-.598 2.5 2.5 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233s.008-2.388.046-3.231c.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92s.546-.453.92-.598c.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92m-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217m0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334" />
                                </svg>
                                Instagram
                            </a>
                            <a href="#" class="text-light fs-5 d-flex align-items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-twitter-x" viewBox="0 0 16 16">
                                    <path d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865z" />
                                </svg>
                                Twitter
                            </a>
                            <a href="#" class="text-light fs-5 d-flex align-items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope-at-fill" viewBox="0 0 16 16">
                                    <path d="M2 2A2 2 0 0 0 .05 3.555L8 8.414l7.95-4.859A2 2 0 0 0 14 2zm-2 9.8V4.698l5.803 3.546zm6.761-2.97-6.57 4.026A2 2 0 0 0 2 14h6.256A4.5 4.5 0 0 1 8 12.5a4.49 4.49 0 0 1 1.606-3.446l-.367-.225L8 9.586zM16 9.671V4.697l-5.803 3.546.338.208A4.5 4.5 0 0 1 12.5 8c1.414 0 2.675.652 3.5 1.671" />
                                    <path d="M15.834 12.244c0 1.168-.577 2.025-1.587 2.025-.503 0-1.002-.228-1.12-.648h-.043c-.118.416-.543.643-1.015.643-.77 0-1.259-.542-1.259-1.434v-.529c0-.844.481-1.4 1.26-1.4.585 0 .87.333.953.63h.03v-.568h.905v2.19c0 .272.18.42.411.42.315 0 .639-.415.639-1.39v-.118c0-1.277-.95-2.326-2.484-2.326h-.04c-1.582 0-2.64 1.067-2.64 2.724v.157c0 1.867 1.237 2.654 2.57 2.654h.045c.507 0 .935-.07 1.18-.18v.731c-.219.1-.643.175-1.237.175h-.044C10.438 16 9 14.82 9 12.646v-.214C9 10.36 10.421 9 12.485 9h.035c2.12 0 3.314 1.43 3.314 3.034zm-4.04.21v.227c0 .586.227.8.581.8.31 0 .564-.17.564-.743v-.367c0-.516-.275-.708-.572-.708-.346 0-.573.245-.573.791" />
                                </svg>
                                Email
                            </a>
                        </div>
                    </div>
                </div>
                <hr class="border-secondary">
                <div class="text-center">
                    © Group 3. All rights reserved.
                </div>
            </div>
        </footer>
    </div>
    <script src="client/logout.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>