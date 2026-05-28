<?php
$conn = mysqli_connect("localhost", "root", "", "bentaph");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="styles/style.css" rel="stylesheet">
    <title>Benta.ph</title>
    <style>
        .login-bg {
            background: url("assets/images/login-bg.jpg");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="min-vh-100 row">
            <div class="bg-white col-12 col-md-4 d-flex flex-column px-4 py-3">
                <header class="d-flex justify-content-between align-items-center">
                    <h1 class="fs-3 fw-bold text-primary">Benta.ph</h1>
                    <a href="about.php" class="d-flex align-items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-question-circle-fill" viewBox="0 0 16 16">
                            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M5.496 6.033h.825c.138 0 .248-.113.266-.25.09-.656.54-1.134 1.342-1.134.686 0 1.314.343 1.314 1.168 0 .635-.374.927-.965 1.371-.673.489-1.206 1.06-1.168 1.987l.003.217a.25.25 0 0 0 .25.246h.811a.25.25 0 0 0 .25-.25v-.105c0-.718.273-.927 1.01-1.486.609-.463 1.244-.977 1.244-2.056 0-1.511-1.276-2.241-2.673-2.241-1.267 0-2.655.59-2.75 2.286a.237.237 0 0 0 .241.247m2.325 6.443c.61 0 1.029-.394 1.029-.927 0-.552-.42-.94-1.029-.94-.584 0-1.009.388-1.009.94 0 .533.425.927 1.01.927z" />
                        </svg>
                        About Us
                    </a>
                </header>
                <main class="flex-grow-1 d-flex flex-column align-items-center justify-content-center">
                    <form method="POST" class="w-100" style="max-width: 460px;">
                        <h1 class="fs-1 fw-semibold">
                            Create an Account
                        </h1>
                        <p class="text-muted">
                            Please enter your email and password to get started.
                        </p>
                        <div class="mb-3">
                            <label for="emailaddress" class="form-label">Email address</label>
                            <input type="email" class="form-control" id="emailaddress" placeholder="name@example.com" name="email-address" required>
                        </div>
                        <div class="mb-3 d-flex justify-content-between align-items-center gap-2">
                            <div class="w-100">
                                <label for="fullname" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="fullname" placeholder="Full Name" name="fullname" required>
                            </div>
                            <div class="w-100">
                                <label for="contact" class="form-label">Contact Number</label>
                                <input type="text" class="form-control" id="contact" placeholder="09123456789" name="contact-number" required>
                            </div>
                        </div>
                        <div class="mb-3 d-flex justify-content-between align-items-center gap-2">
                            <div class="w-100">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" placeholder="Password" name="password" required>
                            </div>
                            <div class="w-100">
                                <label for="confirm-password" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" id="confirm-password" placeholder="Confirm Password" name="confirm_password" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="delivery" class="form-label">Delivery Address</label>
                            <textarea rows="3" class="form-control" id="delivery" placeholder="123 Manila, Philippines" name="delivery-address" required></textarea>
                        </div>
                        <?php
                        if (isset($_POST['btnregister'])) {
                            $fullname = $_POST['fullname'];
                            $email = $_POST['email-address'];
                            $contact_number = $_POST['contact-number'];
                            $password = $_POST['password'];
                            $confirm_password = $_POST['confirm_password'];
                            $delivery_address = $_POST['delivery-address'];
                            if ($password != $confirm_password) {
                                echo "<p class='text-danger mb-3'>Passwords do not match.</p>";
                            } else {
                                mysqli_query($conn, "INSERT INTO users (fullname, email, contact_number, password, delivery_address) VALUES ('$fullname', '$email', '$contact_number', '$password', '$delivery_address')");
                                echo "<script>location.href='index.php';</script>";
                            }
                        }
                        ?>
                        <button type="submit" class="btn btn-primary w-100 mb-3" name="btnregister">Register</button>
                        <a href="index.php" class="text-muted text-center d-block">
                            Don't have an account? Sign In here.
                        </a>
                    </form>
                </main>
                <footer>
                    <p class="text-muted text-center">
                        &copy; Developed by Group 4.
                    </p>
                </footer>
            </div>
            <div class="d-none d-md-block col-8 login-bg"></div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>