<?php

//include '../lang/ar.php';

$diretion = "ltr";

if ($_SESSION["lang"] = "ar") {
  include '../lang/ar.php';
  $diretion = "rtl";
  $text_align = "right";
} elseif ($_SESSION["lang"] = "en") {
  include '../lang/en.php';
  $diretion = "ltr";
  $text_align = "left";
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon -->
    <link style="border-radius: 50%;" rel="icon" href="../asset/img/donation_icon_2.png">

    <link rel="stylesheet" href="../asset/css/bootstrap.min.css">
    <link rel="stylesheet" href="../asset/css/style.css">
    <link rel="stylesheet" href="../asset/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../asset/bootstrap-icons/font/bootstrap-icons.min.css">
    <title>Dashboard</title>
</head>
<body>

<!-- Start navbar -->
<?php include("layout/navbar.php") ?>
<!-- End navbar -->






<!-- **** All JS Files ***** -->
<!-- jQuery 3.6.0 -->
<script src="asset/js/jquery-3.6.0.min.js"></script>
<script src="asset/js/jquery.js.js"></script>
<!-- Bootstrap -->
<script src="asset/js/bootstrap.min.js"></script>
<script src="asset/js/main.js"></script>
</body>
</html>