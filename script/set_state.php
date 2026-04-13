<?php

    include('../common.php');

    if (isset($_GET['state'])) {

        $state     = $_GET['state'];
        $email     = $_GET['Email'];

        $sql = "UPDATE `donors` SET `region` = '".$state."' WHERE `donors`.`Email` = '".$email."'";
        
        $result = mysqli_query($conn, $sql);

        if (!$result) {
        echo "Error in insert data ";
        } else {
            
            $_SESSION['region'] = $state;

            //  echo "uploade";
            $success = "Success Update you'r State";
            header("Location: ../main/setting/index.php?success=".$success);
        }

        mysqli_free_result($result);

        mysqli_close($conn);

    }


?>