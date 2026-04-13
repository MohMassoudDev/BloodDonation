<?php 

include '../common.php';

$query = "DELETE FROM `contact` WHERE id =" . $_GET['id'];

$result = mysqli_query($conn, $query);

if ($result) {   
    header('Location: ../massege.php?delete=true');
}

?>