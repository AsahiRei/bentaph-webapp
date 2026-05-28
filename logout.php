<?php
session_start();
session_unset();
session_destroy();
echo "<script>location.href='index.php';</script>";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Benta.ph - Logout</title>
</head>

<body>
</body>

</html>