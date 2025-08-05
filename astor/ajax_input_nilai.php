<?php
include "connect.php";
if (!isset($_SESSION)) {
    session_start();
}

$uts = $_POST['nilai'];
$nrp = $_POST['nrp'];

// butuh ID astor yang sedang login skrg wkwkwk
// $query_id_astor = mysqli_query($con,"SELECT id FROM astor WHERE nrp='".$_SESSION['username']."'");
// $row_id_astor = mysqli_fetch_assoc($query_id_astor); 
if ($uts == 0) {
    $query = mysqli_query($con, "UPDATE maba SET uts=NULL WHERE nrp='" . $nrp . "'");
} else {
    $query = mysqli_query($con, "UPDATE maba SET uts=" . $uts . " WHERE nrp='" . $nrp . "'");
}
