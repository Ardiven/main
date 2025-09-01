<?php
include "connect.php";

function getAbsensi(){
    global $con;
    $sql = "SELECT * FROM absen_eeg";
    $result = mysqli_query($con, $sql);
    return $result;
}
?>