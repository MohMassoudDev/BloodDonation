<?php  

include "common.php";
include 'lang/ar.php';

$valid = new validation();

$sh = new Encrypt();

$ad = "user";

$fb = $sh->encrypt($ad);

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

if(isset($_POST['submit_contact'])) {

  $name = $_POST['name'];
  $email = $_POST['email'];
  $subjet = $_POST['textarea'];
  $date = date("Y-m-d");

  if(empty($name)) {
    $err = "Write you Name";
    header('Location: ./index.php?header='.$err."#contact");
  }  else if($valid->checkName($name)) {
    $err = "Invalid Name Formate";
    header('Location: ./index.php?header='.$err."#contact");
  }  else if(empty($email)) {
    $err = "Write you Email ";
    header('Location: ./index.php?header='.$err."#contact");
  }  else if($valid->checkEmail($email)) {
    $err = "Invalid Email Formate";
    header('Location: ./index.php?header='.$err."#contact");
  } else if(empty($subjet)) {
    $err = "Write you Name";
    header('Location: ./index.php?header='.$err."#contact");
  }  else if($valid->checkText($subjet)) {
    $err = "Only letters and white space allowed in Subject";
    header('Location: ./index.php?header='.$err."#contact");
  } else if(empty($_POST['checkbox'])){
    $err = "Please Select you Agree Rules ";
    header('Location: ./index.php?header='.$err."#contact");
  } else {
    try {
      
      $sql = "INSERT INTO `contact` (`contact_id`, `contact_name`, `contact_email`, `contact_subject`, `contact_date`) VALUES
      (null, '".$name."', '".$email."', '".$subjet."', '".$date."')";

      $result = mysqli_query($conn, $sql);

      if ($result) {
        $success = "تم الإرسال بنجاح";
        $res = 1;
        header('Location: ./index.php?header='.$success."&q=".$res."#contact");

      } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
      }
    } catch(PDOException $e){
      echo "Error : " . $e->getMessage();
    }
    mysqli_free_result($result);
    mysqli_close($conn);
  }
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
    <link rel="stylesheet" href="asset/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="asset/bootstrap-icons/font/bootstrap-icons.min.css">


    <title><?php echo $data['home'];  ?></title>
</head>
<body id="body" style="direction:<?php echo $diretion ?>;">
  


    <!-- start body -->

      <!-- start navbar -->
        <?php include 'component/navbar.php'; ?>
      <!-- end navbar -->

    <!-- start head -->
<div class="head">
    <div class="container">
      <div class="row">
          <div id="status" class="status"></div>
            <div style="text-align: <?php echo $text_align ?>;" class="col-lg col-md">
              <img class="head_img" src="asset/img/donation_icon_1.png" alt="...">  
              <h1><?php  echo $data['h_one_head']; ?></h1>              
              <h5><?php echo $head_summery['head_summery_1']; ?><br>
              <?php echo $head_summery['head_summery_2']; ?> <br>
              <?php echo $head_summery['head_summery_3']; ?>
              </h5>
              <p class="p_head"><?php echo $head_summery['head_summery_4']; ?></p>
              <ul class="ul-head">
                <li><?php echo $head_summery['head_summery_list_1']; ?></li>
                <li><?php echo $head_summery['head_summery_list_2']; ?></li>
                <li><?php echo $head_summery['head_summery_list_3']; ?></li>
              </ul>
              <h5><?php echo $head_summery['head_summery_5']; ?></h5>
              <button id="btn_donate" type="submit" class="btn"><?php echo $data['donatNow'] ?></button>
            </div>
      </div>
    </div>
</div>
 <!-- end head -->
 <!-- Start About Us -->
 <div id="about_us" class="about_us">
  <div class="container">
    <div class="row">
      <div class="col">
      <h6><?php echo $about_summery['about_summery_1']; ?></h6>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-6">
        <h3><?php echo $about_summery['features']; ?></h3>
        <ul class="about_list_one" style="text-align: <?php echo $text_align ?>">
          <li><?php echo $about_summery['features_list_1']; ?></li>
          <li><?php echo $about_summery['features_list_2']; ?></li>
          <li><?php echo $about_summery['features_list_3'] ;?></li>
          <li><?php echo $about_summery['features_list_4'] ;?></li>
          <li><?php echo $about_summery['features_list_5'] ;?></li>
        </ul>
        <h6><?php echo $about_summery['about_summery_2'] ?></h6>
      </div>
      <div class="col-lg-6">
        <div class="titlist">
          <h4><?php echo $about_summery['information']; ?></h4>
        </div>
        <div class="list">
          <div class="container">
            <div class="row">
              <div class="list-cat col-lg">
                <!-- Pills Tabs -->
                <ul style="text-align: <?php echo $text_align ?>;" class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                  <li class="list-bottom active" role="presentation">
                    <button  data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true"><?php echo $about_summery['key_aspect_of_blood_donation']; ?></button>
                  </li>
                  <li class="list-bottom" role="presentation">
                    <button data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false" tabindex="-1"><?php echo $about_summery['benefits_of_blood_donation']; ?></button>
                  </li>
                  <li class="list-bottom" role="presentation">
                    <button data-bs-toggle="pill" data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false" tabindex="-1"><?php echo $about_summery['process_of_blood_donation']; ?></button>
                  </li>
                </ul>
                <div class="tab-content pt-2" id="myTabContent">
                  <div style="text-align: <?php echo $text_align ?>;" class="tab-pane fade active show" id="pills-home" role="tabpanel" aria-labelledby="home-tab">
                    <ul class="pill-description">
                      <li class="items"><?php echo $about_summery['key_aspect_list_1']; ?></li>
                      <li class="items"><?php echo $about_summery['key_aspect_list_2']; ?></li>
                      <li class="items"><?php echo $about_summery['key_aspect_list_3']; ?></li>
                      <li class="items"><?php echo $about_summery['key_aspect_list_4']; ?></li>

                    </ul>
                  </div>
                  <div style="text-align: <?php echo $text_align ?>;" class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="profile-tab">
                    <?php echo $about_summery['benefits_of_summery']; ?>
                  </div>
                  <div style="text-align: <?php echo $text_align ?>;" class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="contact-tab">
                    <ul class="pill-description">
                      <li class="items"><?php echo $about_summery['process_list_1']; ?></li>
                      <li class="items"><?php echo $about_summery['process_list_2']; ?></li>
                      <li class="items"><?php echo $about_summery['process_list_3']; ?></li>
                    </ul>                  
                  </div>
                </div>
                <!-- End Pills Tabs -->
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
 </div>
<!-- End About Us -->

 <!-- start carousal -->
<!-- Slides with captions -->
<div id="carousels" class="carousels">
  <h4><?php echo $carousel['title']; ?></h4>
  <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-indicators">
              <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" aria-label="Slide 1" class="active"></button>
              <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2" class=""></button>
              <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"  aria-current="true"></button>
              <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="3" aria-label="Slide 4" aria-current="true"></button>
              <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="4" aria-label="Slide 5" aria-current="true"></button>
            </div>
            <div class="carousel-inner">
              <div class="carousel-item active">
                <img src="asset/img/Back_de.png" class="img_carousel d-block" alt="...">
                <div class="carousel-caption d-md-block">
                  <h3 class="carousel-tit"><?php echo $carousel['all_blood']; ?></h3>
                  <p><?php echo $carousel['all_blood_text']; ?></p>
                </div>
              </div>
              <div class="carousel-item">
                <img src="asset/img/Back_de.png" class="img_carousel d-block" alt="...">
                <div class="carousel-caption d-md-block">
                  <h3 class="carousel-tit"><?php echo $carousel['blazma']; ?></h3>
                  <p><?php echo $carousel['blazma_text']; ?></p>
                </div>
              </div>
              <div class="carousel-item">
                <img src="asset/img/Back_de.png" class="img_carousel d-block" alt="...">
                <div class="carousel-caption d-md-block">
                  <h3 class="carousel-tit"><?php echo $carousel['white_blood']; ?></h3>
                  <p><?php echo $carousel['white_blood_text']; ?></p>
                </div>
              </div>
              <div class="carousel-item">
                <img src="asset/img/Back_de.png" class="img_carousel d-block" alt="...">
                <div class="carousel-caption d-md-block">
                  <h3 style=""><?php echo $carousel['red_blood']; ?></h3>
                  <p><?php echo $carousel['red_blood_text']; ?></p>
                </div>
              </div>
              <div class="carousel-item">
                <img src="asset/img/Back_de.png" class="img_carousel d-block" alt="...">
                <div class="carousel-caption d-md-block">
                  <h3 style=""><?php echo $carousel['blatelets_blood']; ?></h3>
                  <p><?php echo $carousel['blatelets_blood_text']; ?></p>
                </div>
              </div>
            </div>  
  </div>
</div>
<!-- End Slides with captions -->
 <!-- end carousal -->

 <!-- Start important information -->
  <div id="important_information" class="important_information">
    <div class="container">
      <div class="row">
        <h3><?php echo $important_information['title']; ?></h3>
        <p><?php echo $important_information['advice']; ?></p>
        <div class="col-lg-3 col-md-6 col-sm-12">
          <h4><?php echo $important_information['before_donation']; ?></h4>
          <ul style="border-<?php echo $text_align ?>: 1px solid gray;text-align: <?php echo $text_align ?>;">
            <li><?php echo $important_information['before_donation_list_1']; ?></li>
            <li><?php echo $important_information['before_donation_list_2']; ?></li>
            <li><?php echo $important_information['before_donation_list_3']; ?></li>
            <li><?php echo $important_information['before_donation_list_4']; ?></li>
            <li><?php echo $important_information['before_donation_list_5']; ?></li>
            <li><?php echo $important_information['before_donation_list_6']; ?></li>
            <li><?php echo $important_information['before_donation_list_7']; ?></li>
          </ul>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12">
          <h4><?php echo $important_information['while_donation']; ?></h4>
          <ul style="border-<?php echo $text_align ?>: 1px solid gray;text-align: <?php echo $text_align ?>;">
            <li><?php echo $important_information['while_donation_list_1']; ?></li>
            <li><?php echo $important_information['while_donation_list_2']; ?></li>
            <li><?php echo $important_information['while_donation_list_3']; ?></li>
            <li><?php echo $important_information['while_donation_list_4']; ?></li>
          </ul>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12">
          <h4><?php echo $important_information['after_donation']; ?></h4>
          <ul style="border-<?php echo $text_align ?>: 1px solid gray;text-align: <?php echo $text_align ?>;">
            <li><?php echo $important_information['after_donation_list_1']; ?></li>
            <li><?php echo $important_information['after_donation_list_2']; ?></li>
            <li><?php echo $important_information['after_donation_list_3']; ?></li>
            <li><?php echo $important_information['after_donation_list_4']; ?></li>
            <li><?php echo $important_information['after_donation_list_5']; ?></li>
            <li><?php echo $important_information['after_donation_list_6']; ?></li>
            <li><?php echo $important_information['after_donation_list_7']; ?></li>
            <li><?php echo $important_information['after_donation_list_8']; ?></li>
          </ul>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12">
          <h4 style="padding:10px;text-align: <?php echo $text_align ?>;"><?php echo $important_information['Symptoms_to_report']; ?></h4>
          <ul style="border-<?php echo $text_align ?>: 1px solid gray;text-align: <?php echo $text_align ?>;">
            <li><?php echo $important_information['sypmtoms_list_1']; ?></li>
            <li><?php echo $important_information['sypmtoms_list_2']; ?></li>
            <li><?php echo $important_information['sypmtoms_list_3']; ?></li>
            <li><?php echo $important_information['sypmtoms_list_4']; ?></li>
            <li><?php echo $important_information['sypmtoms_list_5']; ?></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
 <!-- End important information -->
  <!-- start best card -->
<div id="best_card" class="best_card">
  <div class="container">
    <div class="row">
      <hr>
      <div class="col-lg">
        <h3><?php echo $regions['Available_status']; ?></h3>
      </div>
    </div>
    <div class="cards row">
      <div class="col-lg-3 col-md-6">
        <div class="card">
          <div class="img_card">
          </div>
          <h3 style="text-align: <?php echo $text_align ?>;">ولاية الخرطوم</h3>
          <p style="text-align: <?php echo $text_align ?>;">مستشفى أمدمان <br>مستشفى السعودي<br>الهلال الأحمر</p>
          <p><?php echo $data["centers_for_donate"]; ?><i class='bi bi-hospital'></i></p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6">
        <div class="card">
          <div class="img_card">
            
          </div>
          <h3 style="text-align: <?php echo $text_align ?>;">ولاية نهر النيل</h3>
          <p style="text-align: <?php echo $text_align ?>;">مستشفى النيل <br>مستشفى الوالدين<br>الهلال الأحمر</p>
          <p><?php echo $data["centers_for_donate"]; ?><i class='bi bi-hospital'></i></p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6">
        <div class="card">
          <div class="img_card">

          </div>
          <h3 style="text-align: <?php echo $text_align ?>;">ولاية النيل الأزرق</h3>
          <p style="text-align: <?php echo $text_align ?>;">مستشفى الدمازين <br>مستوصف الشفاء<br>الهلال الأحمر</p>
          <p><?php echo $data["centers_for_donate"]; ?><i class='bi bi-hospital'></i></p>
        </div>
      </div>
      <div class="col-lg-3 col-md-6">
        <div class="card">
          <div class="img_card">

          </div>
          <h3 style="text-align: <?php echo $text_align ?>;">ولاية شمال كردفان</h3>
          <p style="text-align: <?php echo $text_align ?>;">مستشفى التعليمي <br>مستشفى الأبيض<br>الهلال الأحمر</p>
          <p><?php echo $data["centers_for_donate"]; ?><i class='bi bi-hospital'></i></p>
        </div>
      </div>
    </div>
  </div>
</div>
 <!-- end best card -->
 <!-- Start Contact -->
<div id="contacts" class="contact">
  <div class="container">
    <div class="row">
      <hr>
      <div class="col-lg">
        <img class="img_contact" src="asset/img/contact_img.gif" alt="...">
        <h3><?php echo $data['Contact'] ; ?></h3>
        <div id="alerts" class="alerts">
          <?php 
            if(isset($_GET['header'])){
              if($_GET['q'] = "1") {
                echo "<div class='alert alert-success'>  <strong>Success</strong> " . $_GET['header'] ." </div>" ;
              } else {
                echo "<div class='alert alert-danger'>  <strong>Warning!</strong> " . $_GET['header'] ." </div>" ;
              }
            }     
          ?> 
        </div>
        <form enctype="multipart/form-data" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" class="form-horizontal contact_form" id="contact_form" role="form">
          <div class="form-group">
            <label class="control-label col-sm-2" for="name"> <i class="bi bi-person"></i><?php echo " " . $data['Contact_Name'] ; ?></label>
            <div class="col-sm-10">
              <input type="text" class="form-control" name="name" id="name" placeholder="<?php echo $data['Placholder_Name'] ; ?>">
            </div>
          </div>
          <div class="form-group">
            <label class="control-label col-sm-2" for="email"> <i class="bi bi-mailbox"></i><?php echo " " . $data['Contact_Email']  ;?></label>
            <div class="col-sm-10">
              <input type="email" class="form-control" name="email" id="email" placeholder="<?php echo $data['Placholder_Email'] ;  ?>">
            </div>
          </div>
          <div class="form-group">
            <label class="control-label col-sm-2" for="textarea"><i class="bi bi-textarea-t"></i><?php echo " " . $data['Contact_Subject'];  ?></label>
            <div class="col-sm-10">
              <textarea class="form-control" rows="8" name="textarea" id="textarea" placeholder="<?php echo $data['Placholder_Subject'] ;  ?>"></textarea>
            </div>
          </div>
          <div class="form-group">
            <div class="col-sm-offset-2 col-sm-10">
              <div class="checkbox">
                <label class="agree_label"><input name="checkbox" type="checkbox"> <?php echo $data['Placholder_Agree']; ?></label>
              </div>
            </div>
          </div>
          <div class="form-group">
            <div class="col-sm-offset-2 col-sm-10">
              <button name="submit_contact" type="submit" class="btn btn-primary"><i class="bi bi-send"></i></button>
            </div>
          </div>
        </form>
      </div>
    </div>
    <div class="row">
      <div class="col-lg" data-aos="fade-in">
        <div class="row">
          <div class="col-lg d-flex align-items-stretch">
            <div class="info">
              <div class="info_header">
                <h2>حالة طارئة</h2>
                <p id="status"></p>
                <span id="latitude"></span>
                <span id="longitude"></span>
              </div>
              <div class="address">
                <i class="bi bi-geo-alt"></i>
                <h4><?php echo $data['Contact_imargancy_location'] ?></h4>
                <p>08 Nile Street, Port Sudan, Sudan 535022</p>
                <button id="loc_btn" type="submit" >get location</button>
              </div>

              <div class="email">
                <i class="bi bi-envelope"></i>
                <h4><?php echo $data['Contact_imargancy_email'] ?></h4>
                <p>info@BloodDonator.com</p>
              </div>

              <div class="phone">
                <i class="bi bi-phone"></i>
                <h4><?php echo $data['Contact_imargancy_phone'] ?></h4>
                <p>+249 9123 456 789</p>
              </div>
              <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d12097.433213460943!2d-74.0062269!3d40.7101282!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xb89d1fe6bc499443!2sDowntown+Conference+Center!5e0!3m2!1smk!2sbg!4v1539943755621" frameborder="0" style="border:0; width: 100%; height: 290px;" allowfullscreen></iframe>
            
                <button type="submit" class="btn_imrgancy">Send</button>

              </div>

          </div>  
      </div>
    </div>
  </div>
</div>
<!-- End Contact -->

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
<script src="asset/js/location.js"></script>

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