<?php 


    include ('../common.php');

    $Encrypt = new Encrypt();

    $email  = $_GET['email'];
    $password  = $Encrypt->encrypt($_GET['pass']);

    $query = "SELECT * FROM `hospitals` WHERE `HospitalMail` = '" . $email ."' AND `HospitalPass` = '". $password ."'";
  
    $result= mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0) {

      while($row = mysqli_fetch_array($result)) {



        header("location: ../dashboard/");

      }

    } else {
        
        $err = ' الرجاء التأكد من الإيميل وكلمة السر الصحيحة';
       
        header('Location: ../loginDashboard/index.php?header='.$err);
  
      }
      
      mysqli_free_result($result);
      mysqli_close($conn);


?>