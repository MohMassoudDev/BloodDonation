
<?php

$servername = "localhost";
$username   = "root";
$password   = "";
$db_name    = "Blooddonation";

    // Create connection
    try {
        $conn = mysqli_connect($servername, $username, $password, $db_name);
        // set the PDO error mode to exception
        
        //echo "Connected successfully"; 
    }
    catch(PDOException $e){
        echo "Connection failed: " . $e->getMessage();
    }


   
?>
   