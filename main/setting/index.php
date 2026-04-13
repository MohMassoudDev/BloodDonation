<?php
    include("../../common.php");

    $Encrypt = new Encrypt();
    $valid = new validation();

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

          
    }
  } catch(PDOException $e){
      echo "Error : " . $e->getMessage();
  }

  if(isset($_POST['btn_changed1'])) {

    if(empty($_POST['first_name'])){
        $err = "Please Write First Name To Changed";
        header("Location: index.php?header=".$err);
    } else if ($valid->checkName($_POST["textarea"]) === false) {
      $err = "Only Letters and White Space Allowed in Name";
      header("Location: index.php?header=".$err);
    } else if (empty($_POST['second_name'])) {
        $err = "Please Write Second Name To Changed";
        header("Location: index.php?header=".$err);
    } else if ($valid->checkName($_POST["second_name"]) === false) {
      $err = "Only Letters and White Space Allowed in Name";
      header("Location: index.php?header=".$err);
    } else if (empty($_POST['last_name'])) {
        $err = "Please Write Last Name To Changed";
        header("Location: index.php?header=".$err);
    } else if ($valid->checkName($_POST["last_name"]) === false) {
      $err = "Only Letters and White Space Allowed in Name";
      header("Location: index.php?header=".$err);
    } else {
        echo '<script>
        $(document).ready(function(){ 
            $("#btn_changed").click("click", function(){
            $(".form_names").hide(1000);
                $("#title_name").show(1000);
                $("#all_names").show(1000);
                    $("#btn_change_click1").show(500);
                
            }); 
        });
        </script>';

        $first_name = $_POST['first_name'];
        $second_name = $_POST['second_name'];
        $last_name = $_POST['last_name'];
        header("Location: ../../script/set_name.php?firstName=".$first_name."&secondName=".$second_name."&lastName=".$last_name."&Email=".$email);

    }

  }

  if(isset($_POST['btn_changed2'])) {
    if(empty($_POST['state'])) {
        $err = "Please Select State To Changed";
        header("Location: index.php?header=".$err);
    } else if ($_POST['state'] === $data['Placholder_region']) {
        $err = "Please Select State To Changed this is Just title";
        header("Location: index.php?header=".$err);
    } else {

        echo '<script>
        $(document).ready(function(){ 
            $("#btn_changed").click("click", function(){
            $(".form_state").hide(1000);
                $("#title_state").show(1000);
                $("#state").show(1000);
                    $("#btn_change_click2").show(500);
                
            }); 
        });
        </script>';

        $state = $_POST['state'];
        header("Location: ../../script/set_state.php?state=".$state."&Email=".$email);
    }
  }

  if(isset($_POST['btn_changed3'])) {
    if(empty($_POST['city'])) {
        $err = "Please Select City To Changed";
        header("Location: index.php?header=".$err);
    } else if ($_POST['state'] === $data['Placholder_city']) {
        $err = "Please Select State To Changed this is Just title";
        header("Location: index.php?header=".$err);
    } else {

        echo '<script>
        $(document).ready(function(){ 
            $("#btn_changed").click("click", function(){
            $(".form_city").hide(1000);
                $("#city_title").show(1000);
                $("#city_text").show(1000);
                    $("#btn_change_click3").show(500);
                
            }); 
        });
        </script>';

        $city = $_POST['city'];
        header("Location: ../../script/set_city.php?city=".$city."&Email=".$email);
    }
  }

  if(isset($_POST['btn_changed4'])) {
    if(empty($_POST['address'])) {
        $err = "Please Write Address To Changed";
        header("Location: index.php?header=".$err);
    } else if ($valid->checkName($_POST["address"]) === false) {
      $err = "Only Letters and White Space Allowed in Address";
      header("Location: index.php?header=".$err);
    } else {

        echo '<script>
        $(document).ready(function(){ 
            $("#btn_changed").click("click", function(){
            $(".form_address").hide(1000);
                $("#title_address").show(1000);
                $("#address_text").show(1000);
                    $("#btn_change_click4").show(500);
                
            }); 
        });
        </script>';

        $address = $_POST['address'];
        header("Location: ../../script/set_address.php?address=".$address."&Email=".$email);
    }
  }

  if(isset($_POST['btn_changed5'])) {
    if(empty($_POST['pass1'])) {
        $err = "Please Write Old Password To Changed";
        header("Location: index.php?header=".$err);
    } else if ($valid->checkPass($_POST["pass1"]) === false) {
      $err = "Should have Capital and Small Letters, Marks, and must be Up to 8 Letters";
      header("Location: index.php?header=".$err);
    } elseif(empty($_POST['pass2'])) {
      $err = "Please Write New Password To Changed";
      header("Location: index.php?header=".$err);
    } else if ($valid->checkPass($_POST["pass2"]) === false) {
      $err = "Should have Capital and Small Letters, Marks, and must be Up to 8 Letters";
      header("Location: index.php?header=".$err);
    } elseif(empty($_POST['pass3'])) {
      $err = "Please Write Confirm Password To Changed";
      header("Location: index.php?header=".$err);
    } elseif($_POST['pass1'] != $pass ) {
      $err = "Please Write Correct Old Password To Changed";
      header("Location: index.php?header=".$err);
    } elseif($_POST['pass2'] != $_POST['pass3']) {
      $err = "Please Write Same Password in New and Confirm To Changed";
      header("Location: index.php?header=".$err);
    } else {
        echo '<script>
        $(document).ready(function(){ 
            $("#btn_changed").click("click", function(){
            $(".form_password").hide(1000);
                $("#pass_text").show(1000);
                    $("#btn_change_click5").show(500);
                
            }); 
        });
        </script>';

        $pas = $_POST['pass3'];
        header("Location: ../../script/set_pass.php?pas=".$pas."&Email=".$email);
    }
  }

  if(isset($_POST['btn_changed6'])) {
    if(empty($_POST['phone'])) {
        $err = "Please Write Phone Number To Changed";
        header("Location: index.php?header=".$err);
    } elseif($_POST['phone'] === $phone_number) {
      $err = "you Write Old Phone Number Please Write anothe To Changed";
      header("Location: index.php?header=".$err);
    } elseif($valid->checkNumber($_POST["phone"]) === false) {
      $err = "Invalid Phone Number Formate";
      header('Location: index.php?header='.$err);
    } elseif($valid->checkLengthNumber($_POST["phone"]) === false) {
      $err = "Please Write Currect Number To Change Phone Number";
      header("Location: index.php?header=".$err);
    }  else {
        echo '<script>
        $(document).ready(function(){ 
            $("#btn_changed").click("click", function(){
            $(".form_phone").hide(1000);
                $("#phone_text").show(1000);
                    $("#btn_change_click6").show(500);
                
            }); 
        });
        </script>';

        $num = $_POST['phone'];
        header("Location: ../../script/set_phone.php?phone=".$num."&Email=".$email);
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
  <link rel="stylesheet" href="../../asset/css/setting.css">
  <link rel="stylesheet" href="../../asset/bootstrap-icons/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../../asset/bootstrap-icons/font/bootstrap-icons.min.css">
  <title><?php echo $Acount['setting']; ?></title>
</head>
<body style="direction:<?php echo $diretion ?>;">

    <?php include('../layout/navbar.php'); ?>


    <div class="title_page">
      <div class="container">
        <div class="row">
          <div class="col">
            <p><?php echo $setting['title'] . " "; ?></p>
          </div>
        </div>
      </div>
    </div>



    <!-- Start Setting -->
    <div class="setting">
      <div class="container">
        <div class="row">
          <span><?php echo $setting['setting']. " " . $profile['public_information']; ?></span>
            <div id="alerts" class="alerts">
                <?php 
                    if(isset($_GET['header'])){
                    echo "<h6><div class='alert alert-danger'>  <strong>Warning!</strong> " . $_GET['header'] ." </div></h6> " ;
                    } else if(isset($_GET['success'])) {
                        echo "<h6><div class='alert alert-success'>  <strong>Success</strong> " . $_GET['success'] ." </div></h6> " ;
                    }    
                ?> 
            </div>
          <hr>
          <div class="col-lg-6 col-md-6 col-sm-12">
            
            <h5 id="title_name"><?php echo $setting['name']; ?></h5>
            <h6 id="all_names"><?php echo $first_name . " " . $mid_name . " " . $last_name . " ."; ?></h6>
            <button id="btn_change_click1" type="submit" class="btn btn-primary"><?php echo $setting['btn_change']; ?></button>
            <form class="form_names"enctype="multipart/form-data" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                <h5 id="title_form_names"><?php echo $setting['change_names'] . " :"; ?></h5>
                <input class="input_name" name="first_name" type="text" placeholder="<?php echo $data['Placholder_First_Name']; ?>">
                <input class="input_name" name="second_name" type="text" placeholder="<?php echo $data['Placholder_Second_Name']; ?>">
                <input class="input_name" name="last_name" type="text" placeholder="<?php echo $data['Placholder_Last_Name']; ?>">
                <div class="form-group">
                    <button id="btn_changed" name="btn_changed1" type="submit" class="btn btn-primary"><?php echo $setting['change_names']; ?></button>
                </div>
            </form>
            <h5><?php echo $data['Birth']; ?></h5>
            <h6><?php echo $birthDate . " ."; ?></h6>
            <h5><?php echo $data['bloodType']; ?></h5>
            <h6><?php echo $blood_type . " ."; ?></h6>
          </div>
          <div class="col-lg-6 col-md-6 col-sm-12">
            <h5 id="title_state"><?php echo $data['state'] . " :"; ?></h5>
            <h6 id="state"><?php echo $region . " ."; ?></h6>
            <button id="btn_change_click2" type="submit" class="btn btn-primary"><?php echo $setting['btn_change']; ?></button>
            <form class="form_state"enctype="multipart/form-data" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                <select name="state" id="Select" class="select form-group" placeholder="state">
                    <option><?php echo $data['Placholder_region']; ?></option>
                    <?php  
                        try {
                        $sql = "SELECT `regionName` FROM `regions`;";
                        
                        $query = mysqli_query($conn, $sql);

                        while($row = mysqli_fetch_array($query)) {
                    ?>
                        <option><?php echo $row['regionName']; ?></option>
                    <?php 
                        }
                    } catch(PDOException $e){
                        echo "Error : " . $e->getMessage();
                    }
                    ?>
                </select>
                <div class="form-group">
                    <button id="btn_changed" name="btn_changed2" type="submit" class="btn btn-primary"><?php echo $setting['change_state']; ?></button>
                </div>
            </form>
            <h5 id="city_title"><?php echo $data['city'] . " :"; ?></h5>
            <h6 id="city_text"><?php echo $city . " ."; ?></h6>
            <button id="btn_change_click3" type="submit" class="btn btn-primary"><?php echo $setting['btn_change']; ?></button>
            <form class="form_city" enctype="multipart/form-data" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                <select name="city" id="Select" class="select form-group" placeholder="state">
                    <option><?php echo $data['Placholder_city']; ?></option>
                    <?php  
                        try {
                        $sql = "SELECT `cityName` FROM `city`;";
                        
                        $query = mysqli_query($conn, $sql);

                        while($row = mysqli_fetch_array($query)) {
                    ?>
                        <option><?php echo $row['cityName']; ?></option>
                    <?php 
                        }
                    } catch(PDOException $e){
                        echo "Error : " . $e->getMessage();
                    }
                    ?>
                </select>
                <div class="form-group">
                  <button id="btn_changed" name="btn_changed3" type="submit" class="btn btn-primary"><?php echo $setting['change_city']; ?></button>
                </div>
            </form>
            <h5 id="address_title"><?php echo $data['address']; ?></h5>
            <h6 id="address_text"><?php echo $address . " ."; ?></h6>
            <button id="btn_change_click4" type="submit" class="btn btn-primary"><?php echo $setting['btn_change']; ?></button>
            <form class="form_address" enctype="multipart/form-data" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">     
              <input class="input_address" name="address" type="text" placeholder="<?php echo $data['Placholder_Address']; ?>">
              <div class="form-group">
                <button id="btn_changed" name="btn_changed4" type="submit" class="btn btn-primary"><?php echo $setting['change_address']; ?></button>
              </div>
            </form>
          </div>
        </div>
        <div class="row">
        <span><?php echo $setting['setting'] . " " . $profile['privete_information']; ?></span>
          <hr>
          <div class="col-lg-6 col-md-6 col-sm-12">
            <h5><?php echo $data['Email']; ?></h5>
            <h6><?php echo $email . " ." ?></h6>
            <h5><?php echo $data['phone']; ?></h5>
            <h6 id="phone_text"><?php echo "+249" . $phone_number . " ."; ?></h6>
            <button id="btn_change_click6" type="submit" class="btn btn-primary"><?php echo $setting['btn_change']; ?></button>
            <form class="form_phone" enctype="multipart/form-data" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">     
              <input class="input_phone" name="phone" type="tel" placeholder="<?php echo $data['Placholder_Phone_Number']; ?>" maxlength="9">
              <div class="form-group">
                <button id="btn_changed" name="btn_changed6" type="submit" class="btn btn-primary"><?php echo $setting['change_phone']; ?></button>
              </div>
            </form>
          </div>
          <div class="col-lg-6 col-md-6 col-sm-12">
            <h5><?php echo $data['Password']; ?></h5>
            <h6 id="pass_text"><?php echo $pass . " ." ?></h6>
            <button id="btn_change_click5" type="submit" class="btn btn-primary"><?php echo $setting['btn_change']; ?></button>
            <form class="form_password" enctype="multipart/form-data" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">     
              <input class="input_pass" name="pass1" type="text" placeholder="<?php echo $data['Placholder_Pass_Old']; ?>">
              <input class="input_pass" name="pass2" type="text" placeholder="<?php echo $data['Placholder_Pass']; ?>">
              <input class="input_pass" name="pass3" type="text" placeholder="<?php echo $data['Placholder_Pass_Confirm']; ?>">
              <div class="form-group">
                <button id="btn_changed" name="btn_changed5" type="submit" class="btn btn-primary"><?php echo $setting['change_password']; ?></button>
              </div>
            </form>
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
<script src="../../asset/js/setting.js"></script>
<script src="../../asset/js/location.js"></script>
</body>
</html>