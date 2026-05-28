<?php
$conn = mysqli_connect("localhost", "root", "", "bentaph");
session_start();
if (!isset($_SESSION['id'])) {
    echo "<script>location.href='index.php';</script>";
}
$row = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM users WHERE id = $_SESSION[id]"));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="styles/style.css" rel="stylesheet">
    <title>Benta.ph - <?php echo $row['fullname']; ?></title>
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
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="home.php">Home</a>
                            </li>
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
                    </div>
                </div>
            </nav>
        </header>
        <main class="bg-light flex-grow-1 py-5 mt-5">
            <section class="container">
                <form method="GET">
                    <h2>Shop</h2>
                    <p class="lead">Find your favorite products!</p>
                    <div class="d-flex align-items-center flex-wrap flex-md-nowrap gap-2">
                        <input type="text" class="form-control" placeholder="Search products..." name="search">
                        <select class="form-select" style="width: 160px;" name="category">
                            <option>All categories</option>
                            <?php
                            $q = mysqli_query($conn, "SELECT * FROM categories");
                            while ($row = mysqli_fetch_array($q)) {
                            ?>
                                <option value="<?php echo $row['category_name']; ?>"><?php echo $row['category_name']; ?></option>
                            <?php
                            }
                            ?>
                        </select>
                        <button type="submit" class="btn btn-primary">Search</button>
                    </div>
                </form>
                <div class="row mt-2 g-4">
                    <?php
                    if (isset($_GET['search']) && $_GET['category'] != 'All categories') {
                        $search = $_GET['search'];
                        $category = $_GET['category'];
                        $q = "SELECT * FROM products WHERE product_name LIKE '%$search%' AND category = '$category'";
                    } else if (isset($_GET['search'])) {
                        $search = $_GET['search'];
                        $q = "SELECT * FROM products WHERE product_name LIKE '%$search%'";
                    } else {
                        $q = "SELECT * FROM products";
                    }
                    $result = mysqli_query($conn, $q);
                    while ($row = mysqli_fetch_array($result)) {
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
    </div>
    <script src="client/logout.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>