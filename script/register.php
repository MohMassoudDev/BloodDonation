<?php    

include('../common.php');

try {

    $first_name     = $_GET['fname'];
    $second_name    = $_GET['sname'];
    $last_name      = $_GET['lname'];
    $date_birth     = $_GET['date'];
    $gender         = $_GET['gender'];
    $blood_type     = $_GET['blood'];
    $region         = $_GET['region'];
    $city           = $_GET["city"];
    $phone_number   = $_GET['phone'];
    $email          = $_GET['email'];
    $password       = $_GET['pass'];
    $address        = $_GET['address'];

    $sql = "INSERT INTO `donors` (`DonorID`, `FirstName`, `MidName`, `LastName`, `DateOfBirth`, `gender`, `BloodType`, `region`,`city`, `PhoneNumber`, `Email`, `password`, `Address`) VALUES 
    (NULL, '".$first_name."', '".$second_name."', '".$last_name."', '".$date_birth."', '".$gender."',
    '".$blood_type."', '".$region."','".$city."', '".$phone_number."', '".$email."', '".$password."', '".$address."')";
    
    $result = mysqli_query($conn, $sql);

    if (!$result) {
       echo "Error in insert data " ;
    } else {
        
        $_SESSION['Fname']      = $first_name;
        $_SESSION['Sname']      = $second_name;
        $_SESSION['Lname']      = $last_name;
        $_SESSION['bloodType']  = $blood_type;
        $_SESSION['phone']      = $phone_number;
        $_SESSION['region']     = $region;

        //  echo "uploaded ";
        header('Location: ../main');
    }
} catch(PDOException $e){
    echo "Error : " . $e->getMessage();
}
  

mysqli_free_result($result);

mysqli_close($conn);


?>