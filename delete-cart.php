<?php
$conn = mysqli_connect("localhost", "root", "", "bentaph");
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM carts WHERE id = $id");
echo "<script>location.href='cart.php';</script>";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Benta.ph - Delete Cart</title>
</head>

<body>

</body>

</html>