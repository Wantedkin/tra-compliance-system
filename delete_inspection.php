<?php

include 'auth.php';
include 'db.php';


if(isset($_GET['id'])){

    $id = mysqli_real_escape_string($conn, $_GET['id']);


    $delete = "DELETE FROM inspections
               WHERE inspection_id='$id'";


    mysqli_query($conn, $delete);

}


header("Location: inspections.php");
exit();

?>