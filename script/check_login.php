<?php 


include ('../common.php');

$Encrypt = new Encrypt();

$email  = $_GET['email'];
$password  = $Encrypt->encrypt($_GET['pass']);
    
      // checking email and password
      $query = "SELECT * FROM `donors` WHERE `Email` = '" . $email ."' AND `password` = '" . $password ."'";
      
      $result= mysqli_query($conn, $query);
      
      if(mysqli_num_rows($result) > 0) {
  
        while($row = mysqli_fetch_array($result)) {
          session_start();
          $_SESSION["Name"] = $row['FirstName']. " " . $row['MidName'] . " " . $row["LastName"];
          $_SESSION["State"] = $row['region'];
          $_SESSION['email'] = $email;
          $_SESSION["blood_type"] = $row["BloodType"];
          $_SESSION['id'] = $row['DonorID'];
          $_SESSION['date'] = $row['DateOfBirth'];
          $_SESSION["gender"] = $row["gender"];
          header("location: ../main/");
        } 
  
      } else {
        
        $err = ' الرجاء التأكد من الإيميل وكلمة السر الصحيحة';
       
        header('Location: ../login/index.php?header='.$err);
  
      }
      
      mysqli_free_result($result);
      mysqli_close($conn);
?>