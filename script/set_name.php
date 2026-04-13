<?php
include('../common.php');

try {

    $name1     = $_GET['firstName'];
    $name2     = $_GET['secondName'];
    $name3     = $_GET['lastName'];
    $email     = $_GET['Email'];


    $sql = "UPDATE `donors` SET `FirstName` = '".$name1."', `MidName` = '".$name2."', `LastName` = '".$name3."' WHERE `donors`.`Email` = '".$email."';";
    
    $result = mysqli_query($conn, $sql);

    if (!$result) {
       echo "Error in insert data " ;
    } else {
        
        $_SESSION['Fname']      = $name1;
        $_SESSION['Sname']      = $name2;
        $_SESSION['Lname']      = $name3;

        //  echo "uploade";
        $success = "Success Update you'r Name";
        header("Location: ../main/setting/index.php?success=".$success);
    }
} catch(PDOException $e){
    echo "Error : " . $e->getMessage();
}
  

mysqli_free_result($result);

mysqli_close($conn);


?>