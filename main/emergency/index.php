<?php
    include("../../common.php");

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

    if (isset($_POST['submit'])) {

        if (empty($_POST["fullName"])) {
            $err = "Write Full Name";
            header('Location: index.php?header='.$err);
        } else if ($valid->checkName($_POST["fullName"]) === false) {
            $err = "Only Letters and White Space Allowed in Name";
            header('Location: index.php?header='.$err);
        } else if (empty($_POST["bloodType"])) {
            $err = "Select a Blood Type";
            header('Location: index.php?header='.$err);
        } else if (empty($_POST["city"])) {
            $err = "Select a city";
            header('Location: index.php?header='.$err);
        } else if (empty($_POST["hospital"])) {
            $err = "Select a Hospital";
            header('Location: index.php?header='.$err);
        } else if (empty($_POST["phoneNumber"])) {
            $err = "Write you Phone Number";
            header('Location: index.php?header='.$err);
        } else if ($valid->checkNumber($_POST["phoneNumber"]) === false) {
            $err = "Invalid Phone Number Format";
            header('Location: index.php?header='.$err);
        } else if ($valid->checkLengthNumber($_POST["phoneNumber"]) === false) {
            $err = "Invalid Phone Number Format Must be 9 numbers";
            header('Location: index.php?header='.$err);
        } else if (empty($_POST["email"])) {
            $err = "Write you Email";
            header('Location: index.php?header='.$err);
        } else if ($valid->checkEmail($_POST["email"]) === false) {
            $err = "Invalid Email Format";
            header('Location: index.php?header='.$err);
        } else if (empty($_POST["address"])) {
            $err = "Write you adress";
            header('Location: index.php?header='.$err);
        } else if (empty($_POST["textarea"])) {
            $err = "Write Describe Status";
            header('Location: index.php?header='.$err);
        } else if ($valid->checkText($_POST["textarea"]) === false) {
            $err = "Only Letters and White Space Allowed in Describtion";
            header('Location: index.php?header='.$err);
        } else {

            $full_name = $_POST['fullName'];
            $require_blood = $_POST['bloodType'];
            $city = $_POST['city'];
            $region = $_SESSION['State'];
            $hospitalName = $_POST['hospital'];
            $phoneNumber = $_POST['phoneNumber'];
            $email = $_POST['email'];
            $address = $_POST['email'];
            $notes = $_POST['textarea'];

            try {
                
                $sql = "INSERT INTO `recipients` (`RecipientID`, `FullName`, `RequiredBloodType`, `cityName`, `region`, `HospitalName`, `PhoneNumber`, `Email`, `Address`, `Notes`, `date`) VALUES (NULL, '".$full_name."', '".$require_blood."','".$city."','".$region."', '".$hospitalName."', '".$phoneNumber."', '".$email."', '".$address."', '".$notes."', current_timestamp());";
            
                $result1 = mysqli_query($conn, $sql);

            } catch(PDOException $e){
                echo "Connection failed: " . $e->getMessage();
            }
                            
            $success = "The Status was Uploaded Successfully";
            header('Location: index.php?success='.$success);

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
  <link rel="stylesheet" href="../../asset/css/emergency.css">
  <link rel="stylesheet" href="../../asset/bootstrap-icons/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../../asset/bootstrap-icons/font/bootstrap-icons.min.css">
  <title><?php echo $data['emergency_insert']; ?></title>
</head>
<body style="direction:<?php echo $diretion ?>;">

    <?php include('../layout/navbar.php'); ?>

    <div class="title_page">
        <div class="container">
            <div class="row">
                <div class="col">
                    <p><?php echo $Emergeny_insert['title']; ?></p>
                    
                </div>
            </div>
        </div>
    </div>

    <div id="alerts" class="alerts">
        <div class="container">
            <div class="row">
                <div class="col">
                <?php 
                    if(isset($_GET['header'])){
                    echo "<h6><div class='alert alert-danger'>  <strong>Warning!</strong> " . $_GET['header'] ." </div></h6> " ;
                    } elseif (isset($_GET['success'])) {
                        echo "<h6><div class='alert alert-success'>  <strong>Success!</strong> " . $_GET['success'] ." </div></h6> " ;
                    }     
                ?> 
                </div>
            </div>
        </div>
    </div>

    <div class="insert_emergency">
        <div class="container">
            <div class="row">
                <div class="col">
                    <form enctype="multipart/form-data" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="usr"><?php echo $data['Name']; ?></label>
                                        <input name="fullName" type="text" class="form-control" id="usr" placeholder="<?php echo $data['Placholder_Name']; ?>">
                                        <select name="city" id="Select" class="select form-group" placeholder="city">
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
                                        </select><br>
                                        <select name="bloodType" id="Select" class="select form-group" placeholder="gender">
                                            <option><?php echo $data['Placholder_Blood_Type']; ?></option>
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
                                        </select><br>
                                        <select name="hospital" id="hospital" class="hospital form-group" placeholder="gender">
                                            <option><?php echo $data['Placholder_hospital']; ?></option>
                                            <?php  
                                            
                                                try {
                                            
                                                    $sql = "SELECT `HospitalName` FROM `hospitals` WHERE region_name = '".$_SESSION['State']."';";
                                                    
                                                    $query = mysqli_query($conn, $sql);
                
                                                    while($row = mysqli_fetch_array($query)) {
                                                

                                            ?>
                                                <option><?php echo $row['HospitalName']; ?></option>
                                            <?php 
                                                }
                                            } catch(PDOException $e){
                                                echo "Error : " . $e->getMessage();
                                            }
                                    
                                            ?>
                                        </select><br>
                                        <label for="phone"><?php echo $data['phone']; ?></label>
                                        <input name="phoneNumber" type="text" class="form-control" id="phone" placeholder="<?php echo $data['Placholder_Phone_Number']; ?>" maxlength="9">
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-gruop">
                                        <label for="email"><?php echo $data['Email']; ?></label>
                                        <input type="email" class="form-control" id="email" name="email" placeholder="<?php echo $data['Placholder_Email']; ?>">
                                        <label for="address"><?php echo $data['address']; ?></label>
                                        <input type="text" class="form-control" id="address" name="address" placeholder="<?php echo $data['Placholder_Address']; ?>">
                                        <label for="textarea"><?php echo $data['describe_status']; ?></label>
                                        <textarea class="form-control" id="textarea" rows="5" name="textarea" id="textarea" placeholder="<?php echo $data['Placholder_Status'] ;  ?>"></textarea>

                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-gruop">
                                    <button name="submit" id="insert_status" class="btn btn-danger"><?php echo $Emergeny_insert['btn']; ?></button>
                                </div>
                            </div>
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
<script src="../../asset/js/check_donation.js"></script>
<!-- Bootstrap -->
<script src="../../asset/js/bootstrap.min.js"></script>
<script src="../../asset/js/bootstrap.js"></script>
<script src="../../asset/js/main.js"></script>

<script>
    $(function () {

    });
</script>

</body>
</html>