<?php
include "../../connect.php";
// include 'about/update.php';
include 'upload/tes.php';
if(!isset($_SESSION)) 
    { 
        session_start(); 
    } 

// comm($con);

// butuh ID astor yang sedang login skrg wkwkwk
$query_id_astor = mysqli_query($con, "SELECT id FROM astor WHERE nrp='" . $_POST['username'] . "'");
$row_id_astor = mysqli_fetch_assoc($query_id_astor);
$query = mysqli_query($con, "UPDATE astor set timestamp_daftar_ktb = now(), id_jadwal_ktb=" . $_POST['id_ktb'] . " WHERE nrp='" . $_SESSION['username'] . "'");
$hasil = json_encode(array("status" => true));
jadwal($con);
echo $hasil;