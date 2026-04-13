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

    if (isset($_POST['submit'])) {
        
        try {
    
            $sql = "SELECT * FROM `recipients` WHERE `region` = '".$_POST['region']."'";
                
            $result = mysqli_query($conn, $sql);
                            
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
  <link rel="stylesheet" href="../../asset/css/emergency.css">
  <link rel="stylesheet" href="../../asset/bootstrap-icons/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../../asset/bootstrap-icons/font/bootstrap-icons.min.css">
  <title><?php echo $data['emergency_bation']; ?></title>
</head>
<body style="direction:<?php echo $diretion ?>;">

    <?php include('../layout/navbar.php'); ?>

    <div class="title_page">
        <div class="container">
            <div class="row">
                <div class="col">
                    <p><?php echo $Emergeny['emergency']; ?></p>
                    
                </div>
            </div>
        </div>
    </div>


    <div class="table-responsive" style="direction:<?php echo $diretion ?>;">
        <div class="container">
            <form enctype="multipart/form-data" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                <div class="form-gruop">
                    <select name="region" id="Select" class="select form-group" placeholder="<?php $data['state'] ?>">
                        <option><?php echo $data['Placholder_region']; ?></option>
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
                    <button name="submit" id="insert_status" class="btn btn-success"><?php echo $data['search']; ?></button>
                </div>
            </form>
 
                    <?php 
                        if (isset($_POST['submit'])) {
                            if (mysqli_fetch_row($result) == 0){
                                $no_result = 'لا توجد حالات في هذه الولاية';
                                $no_result2 = 'إختر ولاية أخرى';
                                echo "<div class='alert alert-info'><strong>".$no_result2 ."</strong><br>" . $no_result  ." </div>"
                                ?>
                               
                                <?php
                            } else {
                                ?>
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th><?php echo $Emergeny['name'] ?></th>
                                            <th><?php echo $Emergeny['bloodType'] ?></th>
                                            <th><?php echo $Emergeny['city'] ?></th>
                                            <th><?php echo $Emergeny['hospital'] ?></th>
                                            <th></th>
                                        </tr>
                                    </thead>

                                <?php
                                while($row = mysqli_fetch_array($result)) {

                                ?>
            
                                <tbody>
                                    <tr>
                                        
                                        <td><?php echo $row['FullName']; ?></td>
                                        <td><?php echo $row['RequiredBloodType']; ?></td>
                                        <td><?php echo $row['cityName']; ?></td>
                                        <td><?php echo $row['HospitalName']; ?></td>
                                        <th><a class="btn btn-success" href="../emergencyDetails/index.php?q=<?php echo $Encrypt->encrypt($row['RecipientID']); ?>"><?php echo $main['button'] ?></a></th>

                                    </tr>
                                </tbody>
                                <?php
                                

                                }
                            }
                        }

                    ?>
    
              
            </table>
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