<?php
    include("../../common.php");

    $Encrypt = new Encrypt();


    $diretion = "rtl";

    if ($_SESSION["lang"] === "ar") {
      include '../../lang/ar.php';
      $diretion = "rtl";
      $text_align = "right";
    } elseif ($_SESSION["lang"] === "en") {
      include '../../lang/en.php';
      $diretion = "ltr";
      $text_align = "left";
    }

    if (isset($_POST['ar'])) {
      $_SESSION["lang"] = "ar";
      include '../../lang/ar.php';
      $diretion = "rtl";
      $text_align = "right";
    } elseif (isset($_POST['en'])) {
      $_SESSION["lang"] = "en";
      include ('../../lang/en.php');
      $diretion = "ltr";
      $text_align = "left";
    } 

    if (isset($_GET['q'])) {

      $num = $Encrypt->descrypt($_GET['q']);

        try {
   
            $sql1 = "SELECT * FROM `recipients` WHERE `RecipientID` = '".$num."'";
                  
            $result = mysqli_query($conn, $sql1);
                              
          } catch(PDOException $e){
            echo "Error : " . $e->getMessage();
          }
    }

    if (isset($_POST['submit'])) {
      header("Location: ../showEmergency/");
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

    <link rel="stylesheet" href="../../asset/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../asset/css/style.css">
    <link rel="stylesheet" href="../../asset/css/emergency.css">
    <link rel="stylesheet" href="../../asset/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../../asset/bootstrap-icons/font/bootstrap-icons.min.css">
    <title><?php echo $Emmergency_details['title']; ?></title>
</head>
<body style="direction:<?php echo $diretion ?>;">

    <?php include('../layout/navbar.php'); ?>

    <div class="title_page">
        <div class="container">
            <div class="row">
                <div class="col">
                    <p><?php echo $Emmergency_details['title']; ?></p>
                    
                </div>
            </div>
        </div>
    </div>

    <!-- Start Emergancy Status -->
      <div class="emergancy_body" style="direction:<?php echo $diretion ?>;">
        <div class="container">
          <div class="row">
            <div class="col">
            <?php 
              if (isset($result)) {
                while($row = mysqli_fetch_array($result)) {
            ?>
            <div class="card">
              <div class="container">
                <div class="row">
                  <div class="col-lg-6 col-md-6 col-sm-12">
                      <span><?php echo $main['emergency_bation_name'] . " :" ?></span>
                      <p><?php echo $row['FullName'];  ?></p>
                      <span><?php echo $main['emergency_region'] . " :" ?></span>
                      <p><?php echo $row['region'];  ?></p>
                      <span><?php echo $main['emergency_city'] . " :" ?></span>
                      <p><?php echo $row['cityName'];  ?></p>
                      <span><?php echo $main['emergency_hospitan_name'] . " :" ?></span>
                      <p><?php echo $row['HospitalName'];  ?></p>
                      <span><?php echo $main['emergency_blood_type'] . " :" ?></span>
                      <p><?php echo $row['RequiredBloodType'];  ?></p>
                  </div>
                  <div class="col-lg-6 col-md-6 col-sm-12">
                      <span><?php echo $main['emergency_phone'] . " :" ?></span><br>
                      <a href="tel:+249<?php echo  $row['PhoneNumber']; ?>"><?php echo "+249" . $row['PhoneNumber']; ?></a>
                      <br>
                      <span><?php echo $main['emergency_email'] . " :" ?></span>
                      <p><?php echo $row['Email'];  ?></p>
                      <span><?php echo $main['emergency_address'] . " :" ?></span>
                      <p><?php echo $row['Address'];  ?></p>
                      <span><?php echo $main['emergency_notes'] . " :" ?></span>
                      <p><?php echo $row['Notes'];  ?></p>
                      <span><?php echo $main['emergency_date'] . " :" ?></span>
                      <p><?php echo $row['date'];  ?></p>
                  </div>
                </div>
              </div>
            </div>
            <?php 
                }
                mysqli_free_result($result);
      
                mysqli_close($conn);
            }
            ?>
            <form enctype="multipart/form-data" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                <button class="btn" type="submit" name="submit"><?php echo $Emergeny['emergency']; ?></button>
            </form>
            </div>
          </div>
        </div>
      </div>

    <!-- End Emergancy Status -->


    <!-- **** All JS Files ***** -->
<!-- jQuery 3.6.0 -->
<script src="../../asset/js/jquery-3.6.0.min.js"></script>
<script src="../../asset/js/jquery.js.js"></script>
<!-- Bootstrap -->
<script src="../../asset/js/bootstrap.min.js"></script>
<script src="../../asset/js/main.js"></script>
<script src="../../asset/js/location.js"></script>
</body>
</html>