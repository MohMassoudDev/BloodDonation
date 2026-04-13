<?php

    include('../common.php');

    $Encrypt = new Encrypt();

    if (isset($_GET['pas'])) {

        $newPass     =  $Encrypt->encrypt($_GET['pas']);
        $email     = $_GET['Email'];

        $sql = "UPDATE `donors` SET `password` = '".$newPass."' WHERE `donors`.`Email` = '".$email."'";
        
        $result = mysqli_query($conn, $sql);

        if (!$result) {
        echo "Error in insert data ";
        } else {
            //  echo "uploade";
            $success = "Success Update you'r New Password";
            header("Location: ../main/setting/index.php?success=".$success);
        }

        mysqli_free_result($result);

        mysqli_close($conn);

    }


?>