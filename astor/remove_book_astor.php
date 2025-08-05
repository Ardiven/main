<?php 
	include "connect.php";

	$query = mysqli_query($con,"SELECT * FROM booking WHERE id_astor=".$_POST['id']." AND id_jadwal=".$_POST['id_jadwal'].""); // username = emailnya
	$row = mysqli_fetch_assoc($query);

	mysqli_query($con,"DELETE FROM booking WHERE id=".$row['id']."");
	echo "Astor atas nama ".$_POST['nama']." berhasil diremove dari booking-an anda";
 ?>