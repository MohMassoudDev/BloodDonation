<?php 

include '../common.php';
include("auth.php");

$valid = new validation();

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

if (isset($_POST['submit2'])) {
  header("Location: ../");
}

if (isset($_POST['submit1'])) {

  $Fname = $_POST["first_name"];
  $Sname = $_POST["middle_name"];
  $Lname = $_POST["last_name"];
  $number = $_POST["phone"];
  $emails = $_POST["email"];

  if (empty($Fname)) {
    $err = "Write you First Name";
    header('Location: ../Register/index.php?header='.$err);
  } else if ($valid->checkName($Fname) === false) {
    $err = "Only letters and white space allowed";
    header('Location: ../Register/index.php?header='.$err);
  } else if(empty($Sname)) {
    $err = "Write you Middle Name";
    header('Location: ../Register/index.php?header='.$err);
  } else if ($valid->checkName($Sname) === false) {
    $err = "Only letters and white space allowed";
    header('Location: ../Register/index.php?header='.$err);
  } else if(empty($Lname)) {
    $err = "Write you Last Name";
    header('Location: ../Register/index.php?header='.$err);
  } else if ($valid->checkName($Lname) === false) {
    $err = "Only letters and white space allowed";
    header('Location: ../Register/index.php?header='.$err);
  } else if(empty($_POST["date"])) {
    $err = "Write you Birth Day ";
    header('Location: ../Register/index.php?header='.$err);
  }else if(empty($_POST["gender"])) {
    $err = "Write you Gender Name";
    header('Location: ../Register/index.php?header='.$err);
  }else if(empty($_POST["bloodType"])) {
    $err = "Click you Blood Type ";
    header('Location: ../Register/index.php?header='.$err);
  }else if(empty($_POST["region"])) {
    $err = "Click you Region ";
    header('Location: ../Register/index.php?header='.$err);
  }else if(empty($_POST["city"])) {
    $err = "Click you city ";
    header('Location: ../Register/index.php?header='.$err);
  }else if(empty($number)) {
    $err = "Write you Phone Number ";
    header('Location: ../Register/index.php?header='.$err);
  }else if($valid->checkNumber($number) === false) {
    $err = "Write Currect you Phone Number ";
    header('Location: ../Register/index.php?header='.$err);
  }else if($valid->checkLengthNumber($number) === false) {
    $err = "Write Currect you Phone Number ";
    header('Location: ../Register/index.php?header='.$err);
  }else if(empty($emails)) {
    $err = "Write you Email ";
    header('Location: ../Register/index.php?header='.$err);
  }else if($valid->checkEmail($emails)) {
    $err = "Write you Email ";
    header('Location: ../Register/index.php?header='.$err);
  } else if(empty($_POST["password"])) {
    $err = "Write you Password ";
    header('Location: ../Register/index.php?header='.$err);
  } else if($valid->checkPass($_POST["password"]) === false) {
    $err = "Wrong Password Please Try Again";
    header('Location: ../Register/index.php?header='.$err);
  }else if(empty($_POST["Confirm_password"])) {
    $err = "Write you Confirm Password ";
    header('Location: ../Register/index.php?header='.$err);
  } else if($valid->checkPass($_POST["Confirm_password"]) === false) {
    $err = "Wrong Password Please Try Again";
    header('Location: ../Register/index.php?header='.$err);
  }else if($_POST["password"] != $_POST['Confirm_password']) {
    $err = "Please Write Same Password to Confirmed";
    header('Location: ../Register/index.php?header='.$err);
  }else if(empty($_POST["address"])) {
    $err = "Write you Address ";
    header('Location: ../Register/index.php?header='.$err);
  } else if (!preg_match("/^[a-zA-Z ]*$/",$_POST["address"])) {
    $err = "Only letters and white space allowed";
    header('Location: ../Register/index.php?header='.$err);
  } else if($_POST["date"] >= '2011-12-00'){
    $err = "Sorry you Birth Day can't be Donor ";
    header('Location: ../Register/index.php?header='.$err);
  }else if(empty($_POST['check'])){
    $err = "Please Select you Agree Rules ";
    header('Location: ../Register/index.php?header='.$err);
  } else {
  
    $Encrypt = new Encrypt();

    $val1 = $Encrypt->encrypt($_POST['password']);

    $f_name     = $_POST['first_name'];
    $s_name     = $_POST['middle_name'];
    $l_name     = $_POST['last_name'];
    $date_birth = $_POST["date"];
    $gender     = $_POST["gender"];
    $blood      = $_POST["bloodType"];
    $region     = $_POST['region'];
    $city       = $_POST["city"];
    $phone      = $_POST['phone'];
    $email      = $_POST['email'];
    $pass       = $val1;
    $address    = $_POST['address'];

    header('Location: ../script/register.php?fname='.$f_name.'&sname='.$s_name.'&lname='.$l_name.'&date='.$date_birth.'&gender='.$gender.'&blood='.$blood.'&region='.$region.'&city='.$city.'&phone='.$phone.'&email='.$email.'&pass='.$pass.'&address='.$address);

  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Title -->
    <title><?php echo $data['register'] ?></title>

    <!-- Favicon -->
    <link style="border-radius: 50%;" rel="icon" href="../asset/img/donation_icon_2.png">

    <!-- Stylesheet -->
    <link rel="stylesheet" href="../asset/css/style.css">
    <link rel="stylesheet" href="../asset/css/register.css">
    <link rel="stylesheet" href="../asset/css/bootstrap.min.css">
</head>

<body id="body" style="direction:<?php echo $diretion ?>;">
<!-- start navbar-->
<nav style="direction:<?php echo $diretion ?>;" class="navbar navbar-expand-lg navbar-dark ">
    <div class="container">
      <div class="nav_logo">
        <img style="width: 50px;height: 50px;border-radius: 50%;" src="../asset/img/donation_icon_2.png" alt="">
      <a href="../" class="navbar-brand"><?php echo $data['main_link']; ?></a>   
      </div>
  </div>
</nav>
<!-- end navbar-->
<div id="alerts" class="alerts">
  <?php 
    if(isset($_GET['header'])){
      echo "<h6><div class='alert alert-danger'>  <strong>Warning!</strong> " . $_GET['header'] ." </div></h6> " ;
    }     
  ?> 
</div>
<!-- start body-->
<div class="register_form">
  <div class="container">
  <h5 class="h_register"><?php echo $data['new_donor']; ?></h5>
    <div class="row">
      <div class="col-sm">
        <h4 class="h_register"><?php echo $data['help']; ?></h4>
        <br>
        <h6>1.Insert All Data to Register if you don't Have Email Please Create One and Try Again .<br> <br>2. Select The Agree to improve you Know All Information About Private and Security .</h6>
      </div>
    </div>
    <div class="row">
      <div class="col-sm">
        <form enctype="multipart/form-data" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
          <div class="row">
            <div class="col-lg-6 col-md-6">
              <div class="names">
                <input name="first_name" type="text" class="input_name form-control" id="FormControlInput1" placeholder="<?php echo $data['Placholder_First_Name']; ?>">
                <input name="middle_name" type="text" class="input_name form-control" id="FormControlInput2" placeholder="<?php echo $data['Placholder_Second_Name']; ?>">
                <input name="last_name" type="text" class="input_register form-control" id="FormControlInput3" placeholder="<?php echo $data['Placholder_Last_Name']; ?>">
              </div>
              <h6 class="h_register"><?php echo $data['Birth']; ?></h6>
                <input name="date" type="date" class="input_register form-control" id="FormControlInput4" placeholder="date">
                <h6><?php echo $data['Placholder_Gender']; ?></h6>
                <select name="gender" id="Select" class="select form-group" placeholder="gender">
                  <option><?php echo $gender['Male']; ?></option>
                  <option><?php echo $gender['Female']; ?></option>
                </select>
                <h6><?php echo $data['Placholder_Blood_Type']; ?></h6>
                <select name="bloodType" class="select form-group" placeholder="blood type">
                  <?php  
                    try {
                      $sql = "SELECT `bloodName` FROM `bloodtype`;";
                    
                      $query = mysqli_query($conn, $sql);

                      while($row = mysqli_fetch_array($query)) {
                  ?>
                    <option><?php echo $row['bloodName']; ?></option>
                  <?php 
                    }
                  } catch(PDOException $e){
                    echo "Error : " . $e->getMessage();
                  }
                  ?>
                </select>
            </div>
            <div class="col-lg-6 col-md-6">
                <h6><?php echo $data['Placholder_region']; ?></h6>
                    <select name="region" id="region" class="select form-group" placeholder="region">
                    <option><?php if(isset($_GET["value"])){ echo $res;}else{echo $data['Placholder_region'];} ?></option>
                    <?php  
                      try {
                        $sql = "SELECT `RegionName` FROM `regions`";
                      
                        $query = mysqli_query($conn, $sql);

                        while($row = mysqli_fetch_array($query)) {
                    ?>
                      <option><?php echo $row['RegionName']; ?></option>
                    <?php 
                      }
                    } catch(PDOException $e){
                      echo "Error : " . $e->getMessage();
                    }
                    ?>
                  </select><br>    
                  <input type="hidden" name="hidden_val" id="hidden_val">
                  <h6><?php echo $data['Placholder_city']; ?></h6>
                    <select name="city" id="city" class="select form-group" placeholder="city">
                    <option><?php echo $data['Placholder_city']; ?></option>
                    <?php  
                      try {
                        $sql = "SELECT `cityName` FROM `city`";
                      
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
                  </select><br> 
              <input style="width: 150px;" name="phone" type="tel" class="input_register form-control" id="FormControlInput5" placeholder="<?php echo $data['Placholder_Phone_Number']; ?>" maxlength="9">
              <input name="email" type="email" class="input_register form-control" id="FormControlInput6" placeholder="<?php echo $data['Placholder_Email']; ?>">
              <p><?php echo $data['Password'] . " " . $info['pass_info']; ?></p>
              <input name="password" type="password" class="input_register form-control" id="FormControlInput7" placeholder="<?php echo $data['Placholder_Pass']; ?>">
              <input name="Confirm_password" type="password" class="input_register form-control" id="FormControlInput8" placeholder="<?php echo $data['Placholder_Pass_Confirm']; ?>">
              <input name="address" type="text" class="input_register form-control" id="FormControlInput9" placeholder="<?php echo $data['Placholder_Address']; ?>">
            </div>
            <div class="link_acount">
              <a class="login_link" href="../login"><?php echo $data['have_acount']; ?></a>
            </div>
            <h5 class="agree_check"><input name="check" type="checkbox" class="input_check " id="FormControlInput10"><?php echo " " . $data['Placholder_Agree'] . " " ;?><a href="../AgreeInformation.php"><?php echo " " . $Agree['agree_tit']; ?></a></h5>
          </div>
          <div class="row">
            <div class="buttons col">
              <input name="submit1" type="submit" class="btn btn-success" value="<?php echo $data['regis']; ?>">
              <input id="submit2" name="submit2" type="submit" class="btn btn-danger" value="<?php echo $data['cancel']; ?>">
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>    
</div>


<hr>
<!-- end  Register Form-->


<!-- **** All JS Files ***** -->
<!-- jQuery 3.6.0 -->
<script src="../asset/js/jquery-3.6.0.min.js"></script>
<script src="../asset/js/jquery.js.js"></script>
<!-- Bootstrap -->
<script src="../asset/js/bootstrap.min.js"></script>
<script src="../asset/js/main.js"></script>
<!-- <script src="../asset/js/location.js"></script> -->

<script>
  $(function(){
    $("#region").change(function(){
    var val = $("#region").val();
    // var xhr = new XMLHttpRequest();
    // xhr.onload = function(){
    //   if (this.readyState === 4 && this.status === 200) {
    //     console.log(val);
    //     console.log(xhr);
    //   }
    // };

    // xhr.open("POST", "auth.php", true);
    // xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    // xhr.send("value=name");

    $.post("auth.php", {value:"hello"}, function(data, status, xhr){
        console.log(data);
        console.log(status);
        console.log(xhr);
    })

  });
  });
</script>
</body>
</html>