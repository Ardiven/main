<?php
require "../connect.php";

  // CEK KELOMPOK WGG
if(!isset($_SESSION['id_kelompok'])){
	header("location:http://tps.petra.ac.id/login.php");
}
else if($_SESSION['id_kelompok'] == 0) {
	header("location:http://tps.petra.ac.id/login.php");
}

if (!isset($_SESSION['username'])) {	
	header("location:http://tps.petra.ac.id/login.php");		
}
else if ($_SESSION['jenis'] != "astor") {
	header("location:http://tps.petra.ac.id/login.php?illegal=0");
}

if ($_SESSION['username'] == '') {	
	header("location:http://tps.petra.ac.id/login.php");		
}
date_default_timezone_set("Asia/Jakarta");

$nrp = $_SESSION['username'];
$id_klmpk= $_SESSION['id_kelompok'];
// $comment = $_POST['comment'];
$sesi = $_POST['sesi'];
$waktu = date('Y-m-d H:i:s');
// $berita = $_POST['berita_acara'];

//form astor
$pribadi1 = $_POST["radiopribadi1"];
$pribadi2 = $_POST["pribadi2"];
$kelompok1 = $_POST["radiokelompok1"];
$kelompok2 = $_POST["radiokelompok2"];
$performa1 = $_POST["radioperforma1"];
$performa2 = $_POST["radioperforma2"];
$slidermood = $_POST["slidermood"];
$ceritadeep = $_POST["ceritadeep"];

if(isset($_POST['inlineCheckbox1']) && $_POST['inlineCheckbox1'] == 'check1') 
{$koneksi = 1;}else{$koneksi = 0;}	
if(isset($_POST['inlineCheckbox2']) && $_POST['inlineCheckbox2'] == 'check2') 
{$ice_breaker = 1;}else{$ice_breaker = 0;}	
if(isset($_POST['inlineCheckbox3']) && $_POST['inlineCheckbox3'] == 'check3') 
{$interaksi = 1;}else{$interaksi = 0;}	
if(isset($_POST['inlineCheckbox4']) && $_POST['inlineCheckbox4'] == 'check4') 
{$membawakan_materi = 1;}else{$membawakan_materi = 0;}	
if(isset($_POST['inlineCheckbox5']) && $_POST['inlineCheckbox5'] == 'check5') 
{$susah_diskusi = 1;}else{$susah_diskusi = 0;}	
if(isset($_POST['inlineCheckbox6']) && $_POST['inlineCheckbox6'] == 'check6') 
{$tidak_diperhatikan_maba = 1;}else{$tidak_diperhatikan_maba = 0;}	
if(isset($_POST['inlineCheckbox7']) && $_POST['inlineCheckbox7'] == 'check7') 
{$susah_putar_video = 1;}else{$susah_putar_video = 0;}	
if(isset($_POST['inlineCheckbox8']) && $_POST['inlineCheckbox8'] == 'check8') 
{$lainnya = 1;}else{$lainnya = 0;}	

$ceritakan = $_POST['kesulitan2'];
$khawatir = $_POST['kesulitan3'];

//tmbhn
$result='0';
$status=mysqli_fetch_assoc(mysqli_query($con,"SELECT status FROM jadwal_materi_eeg WHERE id = ".$_POST['sesi']));
$today=date('Y-m-d H-i-s');
$daydb=mysqli_fetch_assoc(mysqli_query($con,"SELECT tanggal FROM jadwal_materi_eeg WHERE id = ".$_POST['sesi']));

$date = strtotime($daydb['tanggal']);
$date = strtotime("+0 day", $date);
$date = date('Y-m-d H-i-s', $date);


if($today>$date || $status['status'] == 3)
{
	$result='1';
}


// $check = mysqli_fetch_assoc(mysqli_query($con2,"SELECT sesi FROM comment"));
$query = mysqli_query($con, "SELECT * FROM maba WHERE id_kelompok = $id_klmpk");
$qry = mysqli_query($con,"SELECT * FROM absen_eeg WHERE id_kelompok = $id_klmpk AND materi = ".$_POST['sesi']);
if($result=='0' && $nrp != '')
{

	// Form Astor
	mysqli_query($con,"INSERT INTO absen_form_eeg VALUES (DEFAULT,'$nrp',$sesi, $slidermood+1, '$ceritadeep', $pribadi1,$pribadi2,$kelompok1,$kelompok2, $performa1, $performa2, $koneksi, $ice_breaker, $interaksi, $membawakan_materi, $susah_diskusi, $tidak_diperhatikan_maba, $susah_putar_video, $lainnya, '$ceritakan','$khawatir')");


	// mysqli_query($con2,"INSERT INTO comment VALUES (DEFAULT,$id_klmpk,'$comment','$sesi','$berita')");  
	echo "<script>alert('Terima kasih Astor untuk pelayanan hari ini. God Bless You');document.location='assessment.php'</script>";
	header('location:assessment.php');
}
// $com = mysqli_query($con2,"SELECT * FROM comment WHERE id_kelompok = $id_klmpk AND sesi = ".$_POST['sesi']);
// if(mysqli_num_rows($com) == 0){
// 	mysqli_query($con2,"INSERT INTO comment VALUES (DEFAULT,$id_klmpk,'$comment','$sesi','$berita')");  
// 	header('location:absensi.php');
// }
// else
// {
// 	header('location:absensi.php');
// }
//echo "<script>alert('ok');document.location='absensi.php'</script>";	
// }

else
{
    echo "<script>alert('maaf sudah tidak dapat melakukan submit');document.location='assessment.php'</script>";
}
if (mysqli_affected_rows($con) > 0) {
    echo "<script>alert('Terima kasih Astor untuk pelayanan hari ini. God bless you!');document.location='assessment.php'</script>";
} else {
    echo "<script>alert('Error: Unable to insert data.');document.location='assessment.php'</script>";
}
?>