<?php

include("../common.php");

$valid = new Encrypt();

$diretion = "rtl";

if ($_SESSION["lang"] === "ar") {
  include '../lang/ar.php';
  $diretion = "rtl";
  $text_align = "right";
} elseif ($_SESSION["lang"] === "en") {
  include '../lang/en.php';
  $diretion = "ltr";
  $text_align = "left";
}

if (isset($_POST['ar'])) {
  $_SESSION["lang"] = "ar";
  include '../lang/ar.php';
  $diretion = "rtl";
  $text_align = "right";
} elseif (isset($_POST['en'])) {
  $_SESSION["lang"] = "en";
  include ('../lang/en.php');
  $diretion = "ltr";
  $text_align = "left";
} 


    if (isset($_GET["print"])) {   

        $today = date("y-m-d");
        $birth = $_SESSION['date'];

        $dateTime1 = new DateTime($today);
        $dateTime2 = new DateTime($birth);


        $interval = date_diff($dateTime2, $dateTime1);

        $age = $interval->format("%y");


        
        $qr = $_GET["print"];

        // echo "<script>window.print();</script>";
    }

    
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

      <!-- Favicon -->
  <link style="border-radius: 50%;" rel="icon" href="../../asset/img/donation_icon_2.png">

    <link rel="stylesheet" href="../asset/css/bootstrap.min.css">
    <link rel="stylesheet" href="../asset/css/prints.css">
    <link rel="stylesheet" href="../asset/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../asset/bootstrap-icons/font/bootstrap-icons.min.css">
    <title></title>
</head>
<body style="direction:<?php echo $diretion ?>;">

    <div class="print_form">
        <div class="container">
            <div class="row">
                <div class="col">
                    <!-- title  -->
                    <div class="title_page">
                        <div class="container">
                            <div class="row">
                                <span><?php echo $data["main_link"] ;?></span>
                                <h5><?php echo $print_form['title_txt'];?></h5>
                                <br><br><br>
                            </div>
                        </div>
                    </div>
                    <div class="body_page">
                        <div class="container">
                            <div class="row">
                                <div class=" col">
                                    <div class="id">
                                        <img src="../asset/img/donation_icon_2.png" alt="">
                                        <span><?php echo $valid->descrypt($qr) . " : No";?></span>
                                    </div>
                                    <h4><?php echo $print["donor_info"]; ?></h4>
                                    <div class="donor_information">
                                        <h5><?php echo $print['Name']; ?></h5>
                                        <p><?php echo $_SESSION["Name"] . " ."; ?></p><br>
                                        <h5><?php echo $print['Age']; ?></h5>
                                        <p><?php echo $age . " ."; ?></p>
                                        <h5><?php echo $print['Gender']; ?></h5>
                                        <p><?php echo $_SESSION["gender"] . " ."; ?></p>
                                    </div>
                                    <h5><?php echo $print['Blood']; ?></h5>
                                    <p><?php echo $_SESSION["blood_type"] . " ."; ?></p>
                                    <h4><?php echo $print["health_hestory"]; ?></h4>
                                    <div class="table-responsive">
                                        <table class="table">
                                           <thead>
                                            <tr>
                                                <th width="20"><?php echo $print['id']; ?></th>
                                                <th width="900"><?php echo $print['question']; ?></th>
                                                <th><?php echo $print['answer']; ?></th>
                                            </tr>
                                           </thead>
                                           <tbody>
                                        <?php
                                            for ($i=1; $i <= 8; $i++) { 
                                                ?>
                                                   <tr>
                                                <td><?php echo $i ?></td>
                                                <td><?php echo $check_donation['q'.$i.'']; ?></td>
                                                <td><?php echo $check_donation['no']; ?></td>
                                            </tr>

                                                <?php
                                            }
                                        ?>
                                           </tbody>
                                        </table>
                                        <h4><?php echo $print["Agree"]; ?></h4>
                                        <p><?php echo $print["Agree_txt"]; ?></p>
                                        <h4><?php echo $print["Signature"]; ?></h4>
                                        <p><?php echo "________________________________ ."; ?></p>
                                        <h4><?php echo $print["Date"]; ?></h4>
                                        <p><?php echo "__________/_______/_______________ ."; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




    
<!-- **** All JS Files ***** -->
    <!-- jQuery 3.6.0 -->
    <script src="../asset/js/jquery-3.6.0.min.js"></script>
    <script src="../asset/js/jquery.js.js"></script>
    <script src="../asset/js/check_donation.js"></script>
    <!-- Bootstrap -->
    <script src="../asset/js/bootstrap.min.js"></script>
    <!-- <script src="../../asset/js/main.js"></script> -->
    <script src="../asset/js/print.js"></script>
    <script src="../asset/js/location.js"></script>
</body>
</html>