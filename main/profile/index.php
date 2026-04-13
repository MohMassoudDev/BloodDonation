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

  try {
    $sql = "SELECT * FROM `donors` WHERE `Email` = '".$_SESSION['email']."'";
    
    $query = mysqli_query($conn, $sql);

    while($row = mysqli_fetch_array($query)) {

      $first_name   = $row['FirstName'];
      $mid_name     = $row['MidName'];
      $last_name    = $row['LastName'];
      $birthDate    = $row['DateOfBirth'];
      $region       = $row['region'];
      $city         = $row['city'];
      $blood_type   = $row['BloodType'];
      $phone_number = $row['PhoneNumber'];
      $email        = $row['Email'];
      $pass         = $Encrypt->descrypt($row['password']);
      $address      = $row['Address'];    
      $_SESSION["blood"] =  $blood_type;
    }
  } catch(PDOException $e){
      echo "Error : " . $e->getMessage();
  }


  if (isset($_SESSION["blood"])) {
    try {
      $sql = "SELECT `Donate`, `requireDonate` FROM `bloodtype` WHERE `bloodName` = '". $_SESSION["blood"] ."'";
      
      $query1 = mysqli_query($conn, $sql);
  
      while($row = mysqli_fetch_array($query1)) {
  
        $donate   = $row['Donate'];
        $require_donate   = $row['requireDonate'];
       
      }
    } catch(PDOException $e){
        echo "Error : " . $e->getMessage();
    }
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

  <link rel="stylesheet" href="../../asset/css/bootstrap.min.css">
  <link rel="stylesheet" href="../../asset/css/style.css">
  <link rel="stylesheet" href="../../asset/css/profile.css">
  <link rel="stylesheet" href="../../asset/bootstrap-icons/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../../asset/bootstrap-icons/font/bootstrap-icons.min.css">
  <title><?php echo $Acount['profile']; ?></title>
</head>
<body style="direction:<?php echo $diretion ?>;">

    <?php include('../layout/navbar.php'); ?>


    <div class="title_page">
      <div class="container">
        <div class="row">
          <div class="col">
            <p><?php echo $profile['profile'] . " "; ?> | <a href="../setting/"><?php echo $setting['setting']; ?></a></p>
          </div>
        </div>
      </div>
    </div>

    <!-- Start Profile -->
    <div class="profile" style="text-align: <?php echo $text_align ?>;">
      <div class="container">
        <div class="row">
          <span><?php echo $profile['public_information']; ?></span>
          <hr>
          <div class="col-lg-6 col-md-6 col-sm-12">
            <h5><?php echo $data['Name']; ?></h5>
            <h6><?php echo $first_name . " " . $mid_name . " " . $last_name . " ."; ?></h6>
            <h5><?php echo $data['Birth']; ?></h5>
            <h6><?php echo $birthDate . " ."; ?></h6>
            <h5><?php echo $data['bloodType']; ?></h5>
            <h6><?php echo $blood_type . " ."; ?></h6>
          </div>
          <div class="col-lg-6 col-md-6 col-sm-12">
            <h5><?php echo $data['state'] . " :"; ?></h5>
            <h6><?php echo $region . " ."; ?></h6>
            <h5><?php echo $data['city'] . " :"; ?></h5>
            <h6><?php echo $city . " ."; ?></h6>
            <h5><?php echo $data['address']; ?></h5>
            <h6><?php echo $address . " ."; ?></h6>
          </div>
        </div>
        <div class="row">
          <span><?php echo $profile['privete_information']; ?></span>
          <hr>
          <div class="col-lg-6 col-md-6 col-sm-12">
            <h5><?php echo $data['Email']; ?></h5>
            <h6><?php echo $email . " ." ?></h6>
            <h5><?php echo $data['phone']; ?></h5>
            <h6><?php echo "+249" . $phone_number . " ."; ?></h6>
          </div>
          <div class="col-lg-6 col-md-6 col-sm-12">
            <h5><?php echo $data['Password']; ?></h5>
            <h6><?php echo $pass . " ." ?></h6>
          </div>
        </div>
        <div class="row">
        <span><?php echo $profile['blood_information']; ?></span>
        <hr>
          <div class="blood_description" style="text-align: <?php echo $text_align ?>;">
            <p class="p_title"><?php echo $profile['donate']; ?></p>
            <p class="p_text"><?php echo $donate; ?></p>
            <p class="p_title"><?php echo $profile['require_donate']; ?></p>
            <p class="p_text"><?php echo $require_donate; ?></p>
          </div>
        </div>
      </div>
    </div>
    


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