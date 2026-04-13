<?php  
include 'lang/ar.php';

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
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon -->
    <link style="border-radius: 50%;" rel="icon" href="asset/img/donation_icon_2.png">

    <link rel="stylesheet" href="asset/css/bootstrap.min.css">
    <link rel="stylesheet" href="asset/css/style.css">
    <link rel="stylesheet" href="asset/css/help_land.css">
    <link rel="stylesheet" href="asset/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="asset/bootstrap-icons/font/bootstrap-icons.min.css">


    <title><?php echo $land_help["title"]; ?></title>
</head>
<body id="body" style="direction:<?php echo $diretion ?>;">
  
 

    <!-- start body -->

      <!-- start navbar-->
<nav style="direction:<?php echo $diretion ?>;" class="navbar navbar-expand-lg navbar-dark ">
    <div class="container">
      <div class="nav_logo">
        <img style="width: 50px;height: 50px;border-radius: 50%;" src="asset/img/donation_icon_2.png" alt="">
      <a href="../BloodDonator/" class="navbar-brand"><?php echo $data['main_link']; ?></a>   
      </div>
  </div>
</nav>
<!-- end navbar-->

    <div class="help_head">
       <div class="container">
            <div class="row">
                <div class="col-lg-10">
                    <h3><?php echo $land_help["title"]; ?></h3>
                    <h5><?php echo $land_help["head_txt_1"]; ?></h5>
                    <h5><?php echo $land_help["head_txt_2"]; ?></h5>
                </div>
            </div>
        </div>
    </div>

    <div class="normal_question">
        <div class="container">
            <div class="row">
                <div class="col">
                    <h3><?php echo $land_help["normal_title"]; ?></h3>
                    <h5><?php echo $land_help["normal_ques_1"]; ?></h5>
                    <p><?php echo $land_help["normal_answer_1"]; ?></p>
                    <h5><?php echo $land_help["normal_ques_2"]; ?></h5>
                    <p><?php echo $land_help["normal_answer_2"]; ?></p>
                    <h5><?php echo $land_help["normal_ques_3"]; ?></h5>
                    <p><?php echo $land_help["normal_answer_3"]; ?></p>
                    <h3><?php echo $land_help["user_manual"];  ?></h3>
                    <h5><?php echo $land_help["manual_ques_1"]; ?></h5>
                    <ul>
                        <li><?php echo $land_help["manual_answer_q1_1"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q1_2"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q1_3"]; ?></li>
                    </ul>
                    <h5><?php echo $land_help["manual_ques_2"]; ?></h5>
                    <ul>
                        <li><?php echo $land_help["manual_answer_q2_1"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q2_2"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q2_3"]; ?></li>
                    </ul>
                    <h5><?php echo $land_help["manual_ques_3"]; ?></h5>
                    <ul>
                        <li><?php echo $land_help["manual_answer_q3_1"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q3_2"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q3_3"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q3_4"]; ?></li>
                    </ul>
                    <h5><?php echo $land_help["manual_ques_4"]; ?></h5>
                    <ul>
                        <li><?php echo $land_help["manual_answer_q4_1"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q4_2"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q4_3"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q4_4"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q4_5"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q4_6"]; ?></li>
                    </ul>
                    <h5><?php echo $land_help["manual_ques_5"]; ?></h5>
                    <ul>
                        <li><?php echo $land_help["manual_answer_q5_1"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q5_2"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q5_3"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q5_4"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q5_5"]; ?></li>
                    </ul>
                    <h5><?php echo $land_help["manual_ques_6"]; ?></h5>
                    <ul>
                        <li><?php echo $land_help["manual_answer_q6_1"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q6_2"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q6_3"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q6_4"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q6_5"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q6_6"]; ?></li>
                    </ul>
                    <h5><?php echo $land_help["manual_ques_7"]; ?></h5>
                    <ul>
                        <li><?php echo $land_help["manual_answer_q7_1"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q7_2"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q7_3"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q7_4"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q7_5"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q7_6"]; ?></li>
                    </ul>
                    <h5><?php echo $land_help["manual_ques_8"]; ?></h5>
                    <ul>
                        <li><?php echo $land_help["manual_answer_q8_1"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q8_2"]; ?></li>
                        <li><?php echo $land_help["manual_answer_q8_3"]; ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="contact_us">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h3><?php echo $land_help["contact_us_title"] ?></h3>
                    <h5><?php echo $land_help["contact_us_txt"] ?></h5>
                </div>
            </div>
        </div>
    </div>


<!-- end body -->
 
<!-- start button to up -->
<div id="button_up" class="button_up">
  <a id="back-to-top" href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
</div>
<!-- end button to up -->

<!-- start footer -->
<?php include 'component/footer.php'; ?>
      <!-- end footer -->
<!-- **** All JS Files ***** -->
<!-- jQuery 3.6.0 -->
<script src="asset/js/jquery-3.6.0.min.js"></script>
<script src="asset/js/jquery.js.js"></script>
<!-- Bootstrap -->
<script src="asset/js/bootstrap.min.js"></script>
<script src="asset/js/main.js"></script>
<script src="asset/js/land.js"></script>
<script>
  
  // Create Event Listener for Button Login
  document.getElementById("Login").addEventListener('click', loadPage);
  function loadPage(){
    window.location.href = 'login/';
  }

  document.getElementById("btn_donate").addEventListener('click', registerPage);
  function registerPage() {
    window.location.href = 'Register/';
  }
</script>
</body>
</html>