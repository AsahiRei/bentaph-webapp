<?php
$conn = mysqli_connect("localhost", "root", "", "bentaph");
$id = $_GET['id'];
mysqli_query($conn, "UPDATE transactions SET status = 'Approved' WHERE id = $id");
echo "<script>location.href='admin-transactions.php';</script>";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Benta.ph - Approve Transaction</title>
</head>

<body>

</body>

</html>