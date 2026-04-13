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

    if(isset($_POST["submit"])) {

        if(empty($_POST["region"])) {
            $err = 'Please Enter a State';
            header("Location: index.php?header=".$err);
        } else {

            $region  = $_POST["region"];

            try {
                $sql = "SELECT `DonorID`,`FirstName`,`MidName`,`LastName`,`city`,`gender`,`BloodType`,`PhoneNumber`,`Email`,`Address` FROM `donors` WHERE `region` = '".$region."'";
                
                $result = mysqli_query($conn, $sql);
        
            } catch(PDOException $e){
                echo "Error : " . $e->getMessage();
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

  <!-- Favicon -->
  <link style="border-radius: 50%;" rel="icon" href="../../asset/img/donation_icon_2.png">

  <link rel="stylesheet" href="../../asset/css/bootstrap.min.css">
  <link rel="stylesheet" href="../../asset/css/style.css">
  <link rel="stylesheet" href="../../asset/css/donors.css">
  <link rel="stylesheet" href="../../asset/bootstrap-icons/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../../asset/bootstrap-icons/font/bootstrap-icons.min.css">
  <title><?php echo $data['donors'] ?></title>
</head>
<body style="direction:<?php echo $diretion ?>;">

    <?php include('../layout/navbar.php'); ?>


    <div class="title_page">
        <div class="container">
            <div class="row">
                <div class="col">
                    <p><?php echo $data['donors']; ?></p>
                </div>
            </div>
        </div>
    </div>

    <div id="alerts" class="alerts">
        <?php 
            if(isset($_GET['header'])){
            echo "<h6><div class='alert alert-danger'>  <strong>Warning!</strong> " . $_GET['header'] ." </div></h6> " ;
            }     
        ?> 
    </div>

    <div class="regions">
        <div class="container">
            <div class="row">
                <div class="col">
                    <form enctype="multipart/form-data" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                        <select name="region" id="Select" class="Select form-group" placeholder="<?php echo $centers['States'] ?>">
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


<div class="donors">
    <div class="container">
        <div class="row">
            <div class="col">
                <?php
                    if (isset($_POST['submit'])) {
                        # code...
                    
                      if(mysqli_fetch_row($result) == 0) {
                        $no_result = 'لا يوجد متبرعين في هذه الولاية';
                        $no_result2 = 'إختر ولاية أخرى';
                        echo "<div class='alert alert-info'><strong>".$no_result2 ."</strong><br>" . $no_result  ." </div>";
                    } else {
                ?>
                    <div class="table-responsive" style="direction:<?php echo $diretion ?>;">
                            <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th><?php echo $donors['fullName'] ?></th>
                                    <th><?php echo $donors['city'] ?></th>
                                    <th><?php echo $donors['bloodType'] ?></th>
                                    <th><?php echo $donors['phone'] ?></th>
                                    <th><?php echo $donors['email'] ?></th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                <?php   
                    while($row = mysqli_fetch_array($result)) {
                ?>
                           
                    <tr>
                        <td><?php echo $row['FirstName'] . " " . $row['MidName'] . " " . $row['LastName'] ?></td>
                        <td><?php echo $row['city']; ?></td>
                        <td><?php echo $row['BloodType']; ?></td>
                        <td><?php echo $row['PhoneNumber']; ?></td>
                        <td><?php echo $row['Email']; ?></td>
                        <td><a href="tel:+249<?php echo  $row['PhoneNumber']; ?>" class="btn btn-primary"><?php echo "Call" ?></a></td>
                    </tr>    
                <?php 
                    }
                }
            }
                ?>
                    </tbody>
                    </table>       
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
</body>
</html>