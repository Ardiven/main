<?php 
	include "connect.php";

	if($_SESSION['nrp'])
	{
		//  Daftar Creative Ministry
		if($_POST['tim'] == 1 OR $_POST['tim'] == 2)
		{
			$pewawancara = mysqli_query($con, "SELECT * FROM pewawancara WHERE tim_besar=1 ORDER BY RAND() LIMIT 1");
		}
		// Daftar Community Maintain
		else if($_POST['tim'] == 3 OR $_POST['tim'] == 4 OR $_POST['tim'] == 5)
		{
			$pewawancara = mysqli_query($con, "SELECT * FROM pewawancara WHERE tim_besar=2 ORDER BY RAND() LIMIT 1");
		}
		// Daftar Event Management
		else if($_POST['tim'] == 6)
		{
			$pewawancara = mysqli_query($con, "SELECT * FROM pewawancara WHERE tim_besar=3 ORDER BY RAND() LIMIT 1");
		}
		// Daftar Office
		else if($_POST['tim'] == 7 OR $_POST['tim'] == 8 OR $_POST['tim'] == 9 OR $_POST['tim'] == 10 OR $_POST['tim'] == 11)
		{
			$pewawancara = mysqli_query($con, "SELECT * FROM pewawancara WHERE tim_besar=4 ORDER BY RAND() LIMIT 1");
		}

		$rowPewawancara = mysqli_fetch_assoc($pewawancara);

		$date=date('Y-m-d', strtotime($_POST['date']));
		$DateBegin = date('Y-m-d', strtotime("2020-03-23"));
		$DateEnd = date('Y-m-d', strtotime("2020-04-30"));

		if (($date >= $DateBegin) && ($date <= $DateEnd)){
			mysqli_query($con, "UPDATE pendaftar SET idline='".$_POST['idline']."', tim='".$_POST['tim']."', pewawancara=".$rowPewawancara['id'].", tanggal_wawancara='".$_POST['date']."' WHERE nrp='".$_POST['nrp']."'");
		}
		else{
			
		}
		header("location: form.php");
	}
	else{
		header("location: form.php");
	}

	

 ?>