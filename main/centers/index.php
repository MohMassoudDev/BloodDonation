<?php
    include("../../common.php");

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

    if(isset($_POST["submit"])) {
      $region = $_POST["region"];
      try {
        $sql = "SELECT * FROM `hospitals` WHERE `Region_name` = '".$region."'";
      
        $result = mysqli_query($conn, $sql);
  
      } catch(PDOException $e) {
        echo "Error : " . $e->getMessage();
      }
    }

    if (isset($_SESSION["State"])) {
      $region = $_SESSION["State"];
      try {
        $sql = "SELECT * FROM `hospitals` WHERE `Region_name` = '".$region."'";
      
        $result2 = mysqli_query($conn, $sql);
  
      } catch(PDOException $e) {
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
  <link rel="stylesheet" href="../../asset/css/centers.css">
  <link rel="stylesheet" href="../../asset/bootstrap-icons/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../../asset/bootstrap-icons/font/bootstrap-icons.min.css">
  <title><?php echo $centers['title']; ?></title>
</head>
<body style="direction:<?php echo $diretion ?>;">

    <?php include('../layout/navbar.php'); ?>

    <div class="title_page">
        <div class="container">
            <div class="row">
                <div class="col">
                    <p><?php echo $centers['title']; ?></p>
                    <div class="regions">

                        <form enctype="multipart/form-data" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                          <select name="region" id="Select" class="Select list-group" placeholder="<?php echo $centers['States'] ?>">
                            <option><?php echo $centers['States'] ?></option>
                            <?php  
                              try {
                                $sql = "SELECT * FROM `regions`;";
                              
                                $query = mysqli_query($conn, $sql);

                                while($row = mysqli_fetch_array($query)) {
                            ?>
                              <option class="list-group-item"><?php echo $row['RegionName']; ?></option>
                            <?php 
                              }
                              mysqli_free_result($query);
      
                              mysqli_close($conn);
                            } catch(PDOException $e){
                              echo "Error : " . $e->getMessage();
                            }
                            ?>
                          </select>
                          <button name="submit" type="submit" class="btn"><?php echo $centers['button'] ?></button>
                        </form>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>

    <div class="centers">
      <div class="container">
        <div class="row">
          <div class="col">
            <?php 
                if (isset($_POST['submit'])) {
                
                  if (mysqli_fetch_row($result) == 0){
                    $no_result = 'لا توجد مراكز أو مستشفى حاليآ للتبرع .';
                    ?>
                    <div class="card">
                      <div class="container">
                        <div class="row">
                          <div class="col-lg-6 col-md-6 col-sm-12">

                              <h5><?php echo $no_result ; ?></h5>
                          </div>
                        </div>
                      </div>
                    </div>
                    <?php
                    
  
                } else {
                while($row = mysqli_fetch_array($result)) {
            ?>
                <div class="card">
                  <div class="container">
                    <div class="row">
                      <div class="col-lg-6 col-md-6 col-sm-12">
                          <h4><?php echo $row['Region_name']; ?></h4>
                          <span><?php echo $centers['name_center'] . " :"; ?></span>
                          <h6><?php echo  $row['HospitalName'] . "." ?></h6>
                          <span><?php echo $centers['address_center'] . " :";  ?></span>
                          <h6><?php echo  $row['Address'] . "." ?></h6>
                          <span><?php echo $centers['phone_center'] . " :"; ?></span>
                         <a href="tel:+249<?php echo  $row['PhoneNumber']; ?>"><?php echo "+249" . $row['PhoneNumber']; ?></a>
                      </div>
                    </div>
                  </div>
                </div>
            <?php 
                }
              }
              } 
              if ($_SESSION["State"]) {
                while($row = mysqli_fetch_array($result2)) {
                  ?>
                <div class="card">
                  <div class="container">
                    <div class="row">
                      <div class="col-lg-6 col-md-6 col-sm-12">
                          <h4><?php echo $row['Region_name']; ?></h4>
                          <span><?php echo $centers['name_center'] . " :"; ?></span>
                          <h6><?php echo  $row['HospitalName'] . "." ?></h6>
                          <span><?php echo $centers['address_center'] . " :";  ?></span>
                          <h6><?php echo  $row['Address'] . "." ?></h6>
                          <span><?php echo $centers['phone_center'] . " :"; ?></span>
                          <a href="tel:+249<?php echo  $row['PhoneNumber']; ?>"><?php echo "+249" . $row['PhoneNumber']; ?></a>
                      </div>
                    </div>
                  </div>
                </div>
                <?php
              }
            }
            ?>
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
<script src="../../asset/js/bootstrap.js"></script>
<script src="../../asset/js/main.js"></script>

</body>
</html>