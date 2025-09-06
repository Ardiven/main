<?php 
include "../connect.php";
$q = "SELECT * FROM `jadwal_materi_eeg`  WHERE status = 1 ORDER BY `jadwal_materi_eeg`.`id` DESC LIMIT 1;";
$result = mysqli_query($con, $q);
$row = mysqli_fetch_array($result);
$leg_presensi = $row['id'];

$query = "SELECT k.nama, ab.id_kelompok FROM `absen_eeg` ab RIGHT JOIN kelompok k on k.id = ab.id_kelompok and materi= $leg_presensi WHERE ab.id_kelompok is null GROUP by k.nama;";
$result = mysqli_query($con, $query);
$resp = mysqli_fetch_all($result, MYSQLI_ASSOC);

$query1 = "SELECT k.nama, a.id_kelompok FROM `assessment_leg` al JOIN astor a using(nrp) RIGHT JOIN kelompok k on k.nama= a.id_kelompok and al.materi = $leg_presensi where a.id_kelompok is null GROUP by k.nama;";
$result1 = mysqli_query($con, $query1);
$respon = mysqli_fetch_all($result1, MYSQLI_ASSOC);
?>