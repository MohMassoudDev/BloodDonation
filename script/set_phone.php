<?php

    include('../common.php');

    

    if (isset($_GET['phone'])) {

        $newPhone   =  $_GET['phone'];
        $email     = $_GET['Email'];

        $sql = "UPDATE `donors` SET `PhoneNumber` = '".$newPhone."' WHERE `donors`.`Email` = '".$email."'";
        
        $result = mysqli_query($conn, $sql);

        if (!$result) {
        echo "Error in insert data ";
        } else {
            //  echo "uploade";
            $success = "Success Update you'r New Phone Number";
            header("Location: ../main/setting/index.php?success=".$success);
        }

        mysqli_free_result($result);

        mysqli_close($conn);

    }


?>