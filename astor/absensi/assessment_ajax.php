<?php 
require "../connect.php";
//tambahan
header('Content-Type: application/json');

$output="";
$qry = mysqli_query($con,"SELECT * FROM absen_form_eeg WHERE nrp_astor = '".$_SESSION['username']."' AND id_jadwal_materi = ".$_POST['sesi']);
if(mysqli_num_rows($qry) == 0){

	$show = json_encode(array('a' => $output, 'b' => 'insert'));
	echo $show;
}
else{
	$show = json_encode(array('a' => $output, 'b' => 'show'));
	echo $show;					
}
?>