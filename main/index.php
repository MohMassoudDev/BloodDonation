<?php
    include("../common.php");

    $Encrypt = new Encrypt();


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


    if(!$_SESSION['email']){
      header('Location: ../');
    }

    try {
   
      $sql1 = "SELECT * FROM `hospitals` WHERE `Region_name` = '".$_SESSION["State"]."'";
            
      $result1 = mysqli_query($conn, $sql1);
                        
    } catch(PDOException $e){
      echo "Error : " . $e->getMessage();
    }

    try {
   
      $sql = "SELECT * FROM `recipients` WHERE `region` = '".$_SESSION["State"]."'";
            
      $result = mysqli_query($conn, $sql);
                        
    } catch(PDOException $e){
      echo "Error : " . $e->getMessage();
    }

    try {
   
      $sql = "SELECT * FROM `Donors` WHERE `region` = '".$_SESSION["State"]."'";
            
      $result2 = mysqli_query($conn, $sql);
                        
    } catch(PDOException $e){
      echo "Error : " . $e->getMessage();
    }

    try {
   
      $sql = "SELECT COUNT(status) AS recipient_accepted FROM `recipients` WHERE `region` = '".$_SESSION["State"]."'";
            
      $result3 = mysqli_query($conn, $sql);
                        
    } catch(PDOException $e){
      echo "Error : " . $e->getMessage();
    }

  if(isset($_POST['submit1'])) {

    $num = $Encrypt->encrypt($_POST['id']);

    header("Location: emergencyDetails/index.php?q='".$num."'");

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
  <link rel="stylesheet" href="../asset/css/main.css">
  <link rel="stylesheet" href="../asset/bootstrap-icons/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../asset/bootstrap-icons/font/bootstrap-icons.min.css">
  <title><?php echo $data['home']; ?></title>
</head>
<body style="direction:<?php echo $diretion ?>;">

    <?php include('navbar.php'); ?>

    <div class="container">
      <div class="row">
        <div class="col">
          <div class="head_main" style="direction:<?php echo $diretion ?>;">
              <div class="container">
                <div class="row">
                  <div class="col">
                    <h4><?php echo $main['regional_information']; ?></h4>
                  </div>
                </div>
                <div class="row">
                  <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="card card_1" style="direction:<?php echo $diretion ?>;">
                      <h5 style="text-align: <?php echo $text_align ?>;"><?php echo $main['number_of_success_donation']; ?></h5>
                      <h2>
                      <?php
                        if (isset($result3)) {while($row = mysqli_fetch_array($result3)) {echo $row['recipient_accepted'];} }  
                      ?>
                      </h2>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="card card_2" style="direction:<?php echo $diretion ?>;">
                      <h5 style="text-align: <?php echo $text_align ?>;"><?php echo $main['nummber_of_available_blood_donation_centers']; ?></h5>
                      <h2>
                      <?php
                        if (isset($result1)) {$num = mysqli_num_rows($result1);echo $num;}   
                      ?>
                      </h2>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="card card_3" style="direction:<?php echo $diretion ?>;">
                      <h5 style="text-align: <?php echo $text_align ?>;"><?php echo $main['nummber_of_cases_requiring_blood_donation']; ?></h5>
                      <h2>
                      <?php
                        if (isset($result)) {$num = mysqli_num_rows($result);echo $num;}   
                      ?>
                      </h2>
                    </div>
                  </div>
                  <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="card card_4" style="direction:<?php echo $diretion ?>;">
                      <h5 style="text-align: <?php echo $text_align ?>;"><?php echo $main['number_of_available_donors']; ?></h5>
                      <h2>
                      <?php
                        if (isset($result2)) {$num = mysqli_num_rows($result2);echo $num;}   
                      ?>
                      </h2>
                    </div>
                  </div>
                </div>
              </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Start Emergancy Status -->
      <div class="emergancy_body" style="direction:<?php echo $diretion ?>;">
        <div class="container">
          <div class="row">
            <div class="col">
              <div class="head_emmergency">
                <h4><?php echo $main['urgent_blood_request_in_region']; ?></h4>
                <a href="showEmergency/"><?php echo $main['show_all']; ?></a>
              </div>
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
                      <span><?php echo $main['emergency_city'] . " :" ?></span>
                      <p><?php echo $row['cityName'];  ?></p>
                      <span><?php echo $main['emergency_hospitan_name'] . " :" ?></span>
                      <p><?php echo $row['HospitalName'];  ?></p>
                  </div>
                  <div class="col-lg-6 col-md-6 col-sm-12">
                      <span><?php echo $main['emergency_blood_type'] . " :" ?></span>
                      <p><?php echo $row['RequiredBloodType'];  ?></p>
                      <span><?php echo $main['emergency_date'] . " :" ?></span>
                      <p><?php echo $row['date'];  ?></p>
                      <form enctype="multipart/form-data" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                        <input type="hidden" name="id" value="<?php echo $row['RecipientID'] ?>">
                        <button name="submit1" type="submit" class="btn btn-success"><?php echo $main['button'] ?></button>
                      </form>
                  </div>
                </div>
              
              </div>
            </div>
            <?php 
                }
                mysqli_free_result($result);
      
                mysqli_close($conn);
            } else {
            ?>
            <div class="card">
              <div class="container">
                <div class="row">
                  <div class="col">
                    <h4><?php echo 'No Index '; ?></h4>
                  </div>
                </div>
              </div>
            </div>
            <?php
              }
            ?>
            </div>
          </div>
        </div>
      </div>

    <!-- End Emergancy Status -->



    <!-- start button to up -->
<div id="button_up" class="button_up">
  <a id="back-to-top" href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
</div>
<!-- end button to up -->


    <!-- **** All JS Files ***** -->
<!-- jQuery 3.6.0 -->
<script src="../asset/js/jquery-3.6.0.min.js"></script>
<script src="../asset/js/jquery.js.js"></script>
<!-- Bootstrap -->
<script src="../asset/js/bootstrap.min.js"></script>
<script src="../asset/js/main.js"></script>
<script src="../asset/js/land.js"></script>

<script src="../asset/js/location.js"></script>
</body>
</html>