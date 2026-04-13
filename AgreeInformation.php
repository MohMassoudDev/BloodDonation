<?php
    include("common.php");
    
    $diretion = "rtl";

    if ($_SESSION["lang"] = "ar") {
        include 'lang/ar.php';
        $diretion = "rtl";
        $text_align = "right";
    } elseif ($_SESSION["lang"] = "en") {
        include 'lang/en.php';
        $diretion = "ltr";
        $text_align = "left";
    } 

    if (isset($_POST['ar'])) {
        $_SESSION["lang"] = "ar";
        include 'lang/ar.php';
        $diretion = "rtl";
        $text_align = "right";
    } elseif (isset($_POST['en'])) {
        $_SESSION["lang"] = "en";
        include 'lang/en.php';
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
      <link style="border-radius: 50%;" rel="icon" href="asset/img/donation_icon_2.png">

        <link rel="stylesheet" href="asset/css/bootstrap.min.css">
        <link rel="stylesheet" href="asset/css/style.css">
        <link rel="stylesheet" href="asset/css/agree.css">
        <link rel="stylesheet" href="asset/bootstrap-icons/font/bootstrap-icons.css">
        <link rel="stylesheet" href="asset/bootstrap-icons/font/bootstrap-icons.min.css">

    <title><?php echo $Agree['agree_tit']; ?></title>
</head>
<body style="direction:<?php echo $diretion ?>;">
    <?php include("component/navbar.php"); ?>


    <div class="head-agree">
        <div class="container">
            <div class="row">
                <div class="col">
                    <h3><?php echo $Agree['agree_tit']; ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="agree_body">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <h3><?php echo $Agree['public_agree']; ?></h3>
                    <ul>
                        <li><?php echo $Agree['public_agree_text_1']; ?></li>
                        <li><?php echo $Agree['public_agree_text_2']; ?></li>
                        <li><?php echo $Agree['public_agree_text_3']; ?></li>
                        <li><?php echo $Agree['public_agree_text_4']; ?></li>
                    </ul>
                </div>
                <div class="col-lg-6 col-md-12">
                    <h3><?php echo $Agree['medical_agree']; ?></h3>
                    <ul>
                        <li><?php echo $Agree['medical_agree_text_1']; ?></li>
                        <li><?php echo $Agree['medical_agree_text_2']; ?></li>
                        <li><?php echo $Agree['medical_agree_text_3']; ?></li>
                        <li><?php echo $Agree['medical_agree_text_4']; ?></li>
                        <li><?php echo $Agree['medical_agree_text_5']; ?></li>
                        <li><?php echo $Agree['medical_agree_text_6']; ?></li>
                        <li><?php echo $Agree['medical_agree_text_7']; ?></li>
                    </ul>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="resource">
                        <h3><?php echo $Agree['resource']; ?></h3>
                        <ul>
                            <li><?php echo $Agree['minstry_of_health']; ?></li>
                            <li><?php echo $Agree['world_health_orgnization']; ?></li>
                            <li><?php echo $Agree['medical_association']; ?></li> 
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- **** All JS Files ***** -->
<!-- jQuery 3.6.0 -->
<script src="asset/js/jquery-3.6.0.min.js"></script>
<script src="asset/js/jquery.js.js"></script>
<!-- Bootstrap -->
<script src="asset/js/bootstrap.min.js"></script>
<script src="asset/js/main.js"></script>
<script src="asset/js/location.js"></script>
</body>
</html>