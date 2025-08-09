<?php
require "../../connect.php";

$username = $_POST['username'] ?? '';
$materi = $_POST['materi'] ?? '';

$query = mysqli_query($con, "SELECT COUNT(*) as total FROM absen_eeg 
    WHERE astor = '$username' AND materi = '$materi'");
$row = mysqli_fetch_assoc($query);

$q = mysqli_fetch_assoc(mysqli_query($con, "SELECT count(*) as total FROM assesment_leg WHERE astor = '$username' AND materi = '$materi'"));

echo json_encode(['presensi' => $row['total'] > 0, 'assesment' => $q['total'] > 0]);
