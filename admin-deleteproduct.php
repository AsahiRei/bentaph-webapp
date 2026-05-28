<?php
$conn = mysqli_connect('localhost', 'root', '', 'bentaph');
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM products WHERE id = $id");
echo "<script>window.location.href='admin-products.php';</script>";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Benta.ph - Admin Panel - Delete Product</title>
</head>

<body>

</body>

</html>