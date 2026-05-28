<?php
$conn = mysqli_connect("localhost", "root", "", "bentaph");
session_start();
if (!isset($_SESSION['id'])) {
    echo "<script>location.href='index.php';</script>";
}
$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM transaction_items WHERE transaction_id = $id");
while ($row = mysqli_fetch_array($q)) {
    mysqli_query($conn, "UPDATE products SET stocks = stocks + $row[quantity] WHERE id = $row[product_id]");
}
mysqli_query($conn, "UPDATE transactions SET status = 'Canceled' WHERE id = $id");
echo "<script>location.href='profile.php';</script>";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Benta.ph - Cancel Transaction</title>
</head>

<body>

</body>

</html>