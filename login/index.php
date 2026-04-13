<?php 

include '../common.php';

$valid = new validation();

$check = new Encrypt();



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

if (isset($_POST["submit"])) {

  $emails = $_POST['email'];
  $pass = $_POST['password'];
  

  if(empty($emails)) {
    $err = "Write you Email ";
    header('Location: ../login/index.php?header='.$err);
  }else if($valid->checkEmail($emails)) {
    $err = "Invalid Email Formate";
    header('Location: ../login/index.php?header='.$err);
  }else if(empty($pass)) {
    $err = "Invalid Email Formate";
    header('Location: ../login/index.php?header='.$err);
  }else if($valid->checkPass($pass)) {
    $err = "Invalid Email Formate";
    header('Location: ../login/index.php?header='.$err);
  } else {

    if ($word = "user") {
      header('Location: ../script/check_login.php?email='.$emails.'&pass='.$pass);
    } else if ($word = "admin") {
      header('Location: ../script/check_login_admin.php?email='.$emails.'&pass='.$pass);
    }

  }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    
    <link rel="stylesheet" href="../asset/css/style.css">
    <link rel="stylesheet" href="../asset/css/login.css">
     <link rel="stylesheet" href="../asset/css/bootstrap.min.css">

       <!-- Favicon -->
    <link style="border-radius: 50%;" rel="icon" href="../asset/img/donation_icon_2.png">


    <title><?php echo $data["login"]; ?></title>
</head>
<body style="direction:<?php echo $diretion ;?>;">

<!-- start nabar -->
<nav class="navbar navbar-inverse">
  <div class="container-fluid">
    <div class="navbar-header">
      <a class="navbar-brand" href="../"><?php echo $data["main_link"]; ?></a>
    </div>
  </div>
</nav>

<!-- end nabar -->


<!-- start login form -->

<center>
<!--start Login Form-->
<div  class='Login_form'>
  <div class="container">
    <div class="row">
      <div class="col">
        <form  name="myForm" enctype="multipart/form-data" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
          <h2 class="h_login"><?php echo $data['login'] ?></h2>
                <!-- start  check -->
                <div class="check">
            <?php 
              if (isset($_GET['header'])) {
                echo '<div id="alerts" class="alert alert-warning">
                <strong>Warning!</strong> ' . $_GET['header'] .'
              </div>';
              }

          ?>
          </div>
        <!-- end check -->
          <p style="text-align: <?php echo $text_align ?>;"><?php echo $data['Email']; ?></p>
          <input style="direction:<?php echo $diretion ?>;" name="email" type="text" class="input_form form-control" id="input_email"  placeholder="<?php echo $data['Placholder_Email']; ?>">
          <p style="text-align: <?php echo $text_align ?>;"><?php echo $data['Password']; ?></p>
          <input style="direction:<?php echo $diretion ?>;" name="password" type="password" class="input_form form-control" id="input_password" placeholder="<?php echo $data['Placholder_Pass']; ?>">
          <p class="p_login"><?php echo $data['not_registered']; ?><a href="../Register"><?php echo $data['new_register']; ?></a></p>
          <input name="submit"  type="submit" class="btn btn-success" value="<?php echo $data['login']; ?>">
          <a href="../" class="btn btn-danger"><?php echo $data['cancel']; ?></a>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- end Login Form-->
</center>

<!-- **** All JS Files ***** -->
<!-- jQuery 3.6.0 -->
<script src="../asset/js/jquery-3.6.0.min.js"></script>
<script src="../asset/js/jquery.js.js"></script>
<!-- Bootstrap -->
<script src="../asset/js/bootstrap.min.js"></script>
<script src="../asset/js/login.js"></script>
</body>

</html>