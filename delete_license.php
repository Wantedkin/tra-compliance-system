<?php

include 'auth.php';
include 'db.php';


if(isset($_GET['id'])){

    $id = mysqli_real_escape_string($conn, $_GET['id']);


    $delete = "DELETE FROM licenses
               WHERE license_id='$id'";


    mysqli_query($conn, $delete);

}


header("Location: licenses.php");
exit();

?>