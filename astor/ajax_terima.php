<?php
include "connect.php";
if(!isset($_SESSION)) 
    { 
        session_start(); 
    } 

// butuh ID astor yang sedang login skrg wkwkwk
$query_pendaftar = mysqli_query($con, "SELECT terpilih FROM pendaftar WHERE nrp='" . $_SESSION['username'] . "'");
$row_id_astor = mysqli_fetch_assoc($query_id_astor);

// cek apakah dia ada dibookingan atau ga
$query_check_booking = mysqli_query($con, "SELECT count(*) as x FROM booking WHERE id_jadwal=" . $_POST['id_jadwal_ktb'] . " AND id_astor=" . $row_id_astor['id'] . "");
$row_check = mysqli_fetch_assoc($query_check_booking);
if ($row_check['x'] > 0) {
    // kalau misalnya dia sudah dibooking lalu daftar di jadwal yang sama tersebut maka statusnya diganti ke 1 di tabel BOOKING
    $query = mysqli_query($con, "UPDATE booking set status=1 WHERE id_jadwal=" . $_POST['id_jadwal_ktb'] . " AND id_astor=" . $row_id_astor['id'] . "");
}
// kalau misalnya dia sudah dibooking lalu daftar di jadwal yang lain maka statusnya diganti ke 2 di tabel BOOKING
$querylagi = mysqli_query($con, "UPDATE booking set status=2 WHERE id_jadwal<>" . $_POST['id_jadwal_ktb'] . " AND id_astor=" . $row_id_astor['id'] . "");

$query = mysqli_query($con, "UPDATE astor set id_jadwal_ktb=" . $_POST['id_jadwal_ktb'] . " WHERE nrp='" . $_SESSION['username'] . "'");
