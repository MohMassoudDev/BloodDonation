<?php

    include('../common.php');

    if (isset($_GET['city'])) {

        $city     = $_GET['city'];
        $email     = $_GET['Email'];

        $sql = "UPDATE `donors` SET `city` = '".$city."' WHERE `donors`.`Email` = '".$email."'";
        
        $result = mysqli_query($conn, $sql);

        if (!$result) {
        echo "Error in insert data ";
        } else {
            //  echo "uploade";
            $success = "Success Update you'r City";
            header("Location: ../main/setting/index.php?success=".$success);
        }

        mysqli_free_result($result);

        mysqli_close($conn);

    }


?>