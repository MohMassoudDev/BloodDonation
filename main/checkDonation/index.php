<?php
    include("../../common.php");

    $valid = new Encrypt();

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

    if (isset($_POST['submit'])) {

        $yes = "yes";
        $no  = "no";;
        $q1 = $_POST['q1'];
        $q2 = $_POST['q2'];
        $q3 = $_POST['q3'];
        $q4 = $_POST['q4'];
        $q5 = $_POST['q5'];
        $q6 = $_POST['q6'];
        $q7 = $_POST['q7'];
        $q8 = $_POST['q8'];


        if(empty($q1)){
            $red = "red";
            $err = "the question One not selected !<br>Please Select Yes or No";
            header("Location: index.php?header=".$err."#alert");
        } else if(empty($q2)){
            $err = "the question Two not selected !<br>Please Select Yes or No";
            header("Location: index.php?header=".$err."#alert");
        } else if(empty($q3)){
            $err = "the question Three not selected !<br>Please Select Yes or No";
            header("Location: index.php?header=".$err."#alert");
        } else if(empty($q4)){
            $err = "the question Four not selected !<br>Please Select Yes or No";
            header("Location: index.php?header=".$err."#alert");
        } else if(empty($q5)){
            $err = "the question Five not selected !<br>Please Select Yes or No";
            header("Location: index.php?header=".$err."#alert");
        } else if(empty($q6)){
            $err = "the question Six not selected !<br>Please Select Yes or No";
            header("Location: index.php?header=".$err."#alert");
        } else if(empty($q7)){
            $err = "the question Seven not selected !<br>Please Select Yes or No";
            header("Location: index.php?header=".$err."#alert");
        } else if(empty($q8)){
            $err = "the question Eight not selected !<br>Please Select Yes or No";
            header("Location: index.php?header=".$err."#alert");
        }
        
        if ($q1 == $yes) {
            $err = "you can't Donation Now <br>Becouse : you have chronic diseases, such as diabeter or hypertension .";
            header("Location: index.php?header=".$err."#alert");
        }  elseif ($q2 == $yes) {
            $err = "you can't Donation Now <br>Becouse : you currently taking medications .";
            header("Location: index.php?header=".$err."#alert");
        } elseif ($q3 == $yes) {
            $err = "you can't Donation Now <br>Becouse : you reently been diagnosed or eperienced infetious, such as influenza or fever .";
            header("Location: index.php?header=".$err."#alert");
        } elseif ($q4 == $yes) {
            $err = "you can't Donation Now <br>Becouse : you recently traveled to areas known for infetious disease outbreaks .";
            header("Location: index.php?header=".$err."#alert");
        } elseif ($q5 == $yes) {
            $err = "you can't Donation Now <br>Becouse : you eperiencing mental stress or emotional distress .";
            header("Location: index.php?header=".$err."#alert");
        } elseif ($q6 == $yes) {
            $err = "you can't Donation Now <br>Becouse : you reently pregnant or breastfeeding .";
            header("Location: index.php?header=".$err."#alert");
        } elseif ($q7 == $yes) {
            $err = "you can't Donation Now <br>Becouse : you undergone reent surgial proedures .";
            header("Location: index.php?header=".$err."#alert");
        } elseif ($q8 == $yes) {
            $err = "you can't Donation Now <br>Becouse : you received vaccinations .";
            header("Location: index.php?header=".$err."#alert");
        }

        if ($q1 == $yes && $q2 == $yes && $q1 == $yes && $q3 == $yes && $q4 == $yes && $q5 == $yes && $q6 == $yes && $q7 == $yes && $q8 == $yes) {  
            $err = "you can't Donation Now <br>Becouse : you answered all question yes .";
            header("Location: index.php?header=".$err."#alert");
        } elseif ($q1 == $yes && $q2 == $no && $q3 == $no && $q4 == $no && $q5 == $no && $q6 == $no && $q7 == $no && $q8 == $no) {  
            $err = "you can't Donation Now <br>Becouse : you have chronic diseases, such as diabeter or hypertension .";
            header("Location: index.php?header=".$err."#alert");
        } elseif ($q1 == $no && $q2 == $yes && $q3 == $no && $q4 == $no && $q5 == $no && $q6 == $no && $q7 == $no && $q8 == $no) {  
            $err = "you can't Donation Now <br>Becouse : you currently taking medications .";
            header("Location: index.php?pass=".$err."#alert");
        } elseif ($q1 == $no && $q2 == $no && $q3 == $yes && $q4 == $no && $q5 == $no && $q6 == $no && $q7 == $no && $q8 == $no) {  
            $err = "you can't Donation Now <br>Becouse : you reently been diagnosed or eperienced infetious, such as influenza or fever .";
            header("Location: index.php?header=".$err."#alert");
        } elseif ($q1 == $no && $q2 == $no && $q3 == $no && $q4 == $yes && $q5 == $no && $q6 == $no && $q7 == $no && $q8 == $no) {  
            $err = "you can't Donation Now <br>Becouse : you recently traveled to areas known for infetious disease outbreaks .";
            header("Location: index.php?header=".$err."#alert");
        } elseif ($q1 == $no && $q2 == $no && $q3 == $no && $q4 == $no && $q5 == $yes && $q6 == $no && $q7 == $no && $q8 == $no) {  
            $err = "you can't Donation Now <br>Becouse : you eperiencing mental stress or emotional distress .";
            header("Location: index.php?header=".$err."#alert");
        } elseif ($q1 == $no && $q2 == $no && $q3 == $no && $q4 == $no && $q5 == $no && $q6 == $yes && $q7 == $no && $q8 == $no) {  
            $err = "you can't Donation Now <br>Becouse : you reently pregnant or breastfeeding .";
            header("Location: index.php?header=".$err."#alert");
        } elseif ($q1 == $no && $q2 == $no && $q3 == $no && $q4 == $no && $q5 == $no && $q6 == $no && $q7 == $yes && $q8 == $no) {  
            $err = "you can't Donation Now <br>Becouse : you undergone reent surgial proedures .";
            header("Location: index.php?header=".$err."#alert");
        } elseif ($q1 == $no && $q2 == $no && $q3 == $no && $q4 == $no && $q5 == $no && $q6 == $no && $q7 == $no && $q8 == $yes) {  
            $err = "you can't Donation Now <br>Becouse : you received vaccinations .";
            header("Location: index.php?header=".$err."#alert");
        } elseif ($q1 == $no && $q2 == $no && $q3 == $no && $q4 == $no && $q5 == $no && $q6 == $no && $q7 == $no && $q8 == $no) {  
            $good = "you can Donation Now";
            header("Location: index.php?pass=".$good."#alert");

          
        }
        
    }

  

    if (isset($_POST["submit_print"])) {

        $id = $_SESSION["id"];

        $p = idate("y") . idate("m") . idate("d") . idate("h") . $id . idate("i");
        $num = $valid->encrypt($p);
        header("Location: ../../script/check_print.php?print=".$num);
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
  <link rel="stylesheet" href="../../asset/css/check_donation.css">
  <link rel="stylesheet" href="../../asset/bootstrap-icons/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../../asset/bootstrap-icons/font/bootstrap-icons.min.css">
  <title><?php echo $check_donation['main_title']; ?></title>
</head>
<body style="direction:<?php echo $diretion ?>;">

    <?php include('../layout/navbar.php'); ?>


    <div class="title_page">
        <div class="container">
            <div class="row">
                <div class="col">
                    <p><?php echo $check_donation['title']; ?></p>
                    <?php
                        if (isset($_GET['pass'])) {

                            echo "<h5>" . $check_donation["btn_info"] . "</h5><br>";
                            echo "<form enctype='multipart/form-data' action='" . $_SERVER['PHP_SELF']. "' method='POST'>";
                            echo "<button id='btn_print' class='btn btn-primary' type='submit' name='submit_print' >".$check_donation["btn_print"]."</button>";
                            echo "</form>";
                        }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <div class="questione">
        <div class="container">
            <div class="row">
                <div id="alerts" class="alerts">
                    <?php 
                        if(isset($_GET['header'])){
                            echo "<h6><div class='alert alert-danger'><strong>Warning</strong><br> " . $_GET['header'] ." </div></h6> " ;
                        } elseif (isset($_GET['pass'])) {
                            echo "<h6><div class='alert alert-success'><strong>Success</strong><br> " . $_GET['pass'] ." </div></h6> " ;
                        }   
                    ?> 
                </div>
                <div class="col">
                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                        <div class="ques_1">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <span class="span_ques_1">                                        
                                            <i class='bi bi-clipboard-check'></i>
                                            <?php echo $check_donation['ques_1_word']; ?>
                                        </span>
                                        <p id="p_ques_1"><?php echo $check_donation['q1']; ?></p>
                                    </div>
                                    <div class="col-lg-2">
                                        <label id="q_one_1" class="radio-inline"><input type="radio" name="q1" class="optradio" value="yes"><?php echo " " . $check_donation['yes']; ?> </label>
                                        <label id="q_one_2" class="radio-inline"><input type="radio" name="q1" class="optradio" value="no"><?php echo " " . $check_donation['no']; ?> </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="ques_2">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <span class="span_ques_2">                                        
                                            <i class='bi bi-clipboard-check'></i>
                                            <?php echo $check_donation['ques_2_word']; ?>
                                        </span>
                                        <p id="p_ques_2"><?php echo $check_donation['q2']; ?></p>
                                    </div>
                                    <div class="col-lg-2">
                                        <label id="q_two_1" class="radio-inline"><input type="radio" name="q2" class="optradio" value="yes"><?php echo " " . $check_donation['yes']; ?> </label>
                                        <label id="q_two_2" class="radio-inline"><input type="radio" name="q2" class="optradio" value="no"><?php echo " " . $check_donation['no']; ?> </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>  
                        <div class="ques_3">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <span class="span_ques_3">                                        
                                            <i class='bi bi-clipboard-check'></i>
                                            <?php echo $check_donation['ques_3_word']; ?>
                                        </span>
                                        <p id="p_ques_3"><?php echo $check_donation['q3']; ?></p>
                                    </div>
                                    <div class="col-lg-2">
                                        <label id="q_three_1" class="radio-inline"><input type="radio" name="q3" class="optradio" value="yes"><?php echo " " . $check_donation['yes']; ?> </label>
                                        <label id="q_three_2" class="radio-inline"><input type="radio" name="q3" class="optradio" value="no"><?php echo " " . $check_donation['no']; ?> </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="ques_4">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <span class="span_ques_4">                                        
                                            <i class='bi bi-clipboard-check'></i>
                                            <?php echo $check_donation['ques_4_word']; ?>
                                        </span>
                                        <p id="p_ques_4"><?php echo $check_donation['q4']; ?></p>
                                    </div>
                                    <div class="col-lg-2">
                                        <label id="q_four_1" class="radio-inline"><input type="radio" name="q4" class="optradio" value="yes"><?php echo " " . $check_donation['yes']; ?> </label>
                                        <label id="q_four_2" class="radio-inline"><input type="radio" name="q4" class="optradio" value="no"><?php echo " " . $check_donation['no']; ?> </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="ques_5">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <span class="span_ques_5">                                        
                                            <i class='bi bi-clipboard-check'></i>
                                            <?php echo $check_donation['ques_5_word']; ?>
                                        </span>
                                        <p id="p_ques_5"><?php echo $check_donation['q5']; ?></p>
                                    </div>
                                    <div class="col-lg-2">
                                        <label id="q_five_1" class="radio-inline"><input type="radio" name="q5" class="optradio" value="yes"><?php echo " " . $check_donation['yes']; ?> </label>
                                        <label id="q_five_2" class="radio-inline"><input type="radio" name="q5" class="optradio" value="no"><?php echo " " . $check_donation['no']; ?> </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="ques_6">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <span class="span_ques_6">                                        
                                            <i class='bi bi-clipboard-check'></i>
                                            <?php echo $check_donation['ques_6_word']; ?>
                                        </span>
                                        <p id="p_ques_6"><?php echo $check_donation['q6']; ?></p>
                                    </div>
                                    <div class="col-lg-2">
                                        <label id="q_six_1" class="radio-inline"><input type="radio" name="q6" class="optradio" value="yes"><?php echo " " . $check_donation['yes']; ?> </label>
                                        <label id="q_six_2" class="radio-inline"><input type="radio" name="q6" class="optradio" value="no"><?php echo " " . $check_donation['no']; ?> </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="ques_7">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <span class="span_ques_7">                                        
                                            <i class='bi bi-clipboard-check'></i>
                                            <?php echo $check_donation['ques_7_word']; ?>
                                        </span>
                                        <p id="p_ques_7"><?php echo $check_donation['q7']; ?></p>
                                    </div>
                                    <div class="col-lg-2">
                                        <label id="q_seven_1" class="radio-inline"><input type="radio" name="q7" class="optradio" value="yes"><?php echo " " . $check_donation['yes']; ?> </label>
                                        <label id="q_seven_2" class="radio-inline"><input type="radio" name="q7" class="optradio" value="no"><?php echo " " . $check_donation['no']; ?> </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="ques_8">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <span class="span_ques_8">                                        
                                            <i class='bi bi-clipboard-check'></i>
                                            <?php echo $check_donation['ques_8_word']; ?>
                                        </span>
                                        <p id="p_ques_8"><?php echo $check_donation['q8']; ?></p>
                                    </div>
                                    <div class="col-lg-2">
                                        <label id="q_eight_1" class="radio-inline"><input type="radio" name="q8" class="optradio" value="yes"><?php echo " " . $check_donation['yes']; ?> </label>
                                        <label id="q_eight_2" class="radio-inline"><input type="radio" name="q8" class="optradio" value="no"><?php echo " " . $check_donation['no']; ?> </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <center>
                            <button id="btn_check" class="btn btn-primary" type="submit" name="submit"><?php echo $check_donation['btn']; ?></button>
                        </center>
                    </form>
                </div>
            </div>
        </div>
    </div>

    
    <!-- **** All JS Files ***** -->
<!-- jQuery 3.6.0 -->
<script src="../../asset/js/jquery-3.6.0.min.js"></script>
<script src="../../asset/js/jquery.js.js"></script>
<script src="../../asset/js/check_donation.js"></script>
<!-- Bootstrap -->
<script src="../../asset/js/bootstrap.min.js"></script>
<script src="../../asset/js/main.js"></script>
<!-- <script src="../../asset/js/print.js"></script> -->
<script src="../../asset/js/location.js"></script>

</body>
</html>