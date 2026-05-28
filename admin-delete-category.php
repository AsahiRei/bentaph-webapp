<?php
$conn = mysqli_connect('localhost', 'root', '', 'bentaph');
$id = $_GET['id'];

$row = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM categories WHERE id = $id"));
mysqli_query($conn, "UPDATE products SET category = '' WHERE category = '$row[category_name]'");
mysqli_query($conn, "DELETE FROM categories WHERE id = $id");
echo "<script>window.location.href='admin-categories.php';</script>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Benta.ph - Delete Category</title>
</head>
<body>
    
</body>
</html>