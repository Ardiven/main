<?php
include "connect.php";

$query = mysqli_query($con, "SELECT * FROM mentor WHERE email='" . $_SESSION['username'] . "'"); // username = emailnya
$row = mysqli_fetch_assoc($query);

mysqli_query($con, "INSERT INTO jadwal VALUES (DEFAULT, " . $row['id'] . ", " . $_SESSION['tipe_ktb'] . " , " . $_POST['hari'] . ", '" . $_POST['time'] . "', 7, 0, " . $_POST['filter_gender'] . ", '', " . $_POST['request_ruang'] . ")");
echo "Jadwal KTB Berhasil Ditambahkan";
