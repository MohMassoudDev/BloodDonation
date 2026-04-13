<?php 

include '../common.php';


$query = "DELETE FROM `client` WHERE id_clint =" . $_GET['id'];

$result = mysqli_query($conn, $query);

if ($result) {

    
    header('Location: ../admin_dashboard.php?delete=true');
}

?>