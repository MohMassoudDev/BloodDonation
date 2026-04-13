<?php 

include ('../common.php');


$query = "DELETE FROM `experience` WHERE id_experience =" . $_GET['id'];

$result = mysqli_query($conn, $query);

if ($result) {
    header('Location: ../admin_dashboard.php?delete=true');
}

?>