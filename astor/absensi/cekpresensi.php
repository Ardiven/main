<?php
require "../../connect.php";

$username = $_POST['username'] ?? '';
$materi = $_POST['materi'] ?? '';

$query = mysqli_query($con, "SELECT COUNT(*) as total FROM absen_eeg 
    WHERE astor = '$username' AND materi = '$materi'");
$row = mysqli_fetch_assoc($query);

echo json_encode(['adaData' => $row['total'] > 0]);
