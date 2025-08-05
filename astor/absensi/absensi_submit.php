<?php
ini_set('display_errors', 1); 
error_reporting(E_ALL);

include_once __DIR__ . '/../connect.php';
include 'functions.php';
include_once __DIR__ . '/upload/drive.php';

//id folder root di google drive yg mau diisi
$root_folder_id_bu = '1Xevk7WwV_RFNJRZsSFUU-U4HoiLnmgGe';
$root_folder_id = '1drEJF8FSFA4si4jurm6FpXZY8J9t3rx8';



// CEK KELOMPOK WGG
if (!isset($_SESSION['id_kelompok'])) {
	header("location:http://tps.petra.ac.id/login.php");
} else if ($_SESSION['id_kelompok'] == 0) {
	header("location:http://tps.petra.ac.id/login.php");
}

if (!isset($_SESSION['username'])) {
	header("location:http://tps.petra.ac.id/login.php");
} else if ($_SESSION['jenis'] != "astor") {
	header("location:http://tps.petra.ac.id/login.php?illegal=0");
}

if ($_SESSION['username'] == '') {
	header("location:http://tps.petra.ac.id/login.php");
}


$nrp = $_SESSION['username'];
$id_klmpk = $_SESSION['id_kelompok'];
// $comment = $_POST['comment'];
$sesi = $_POST['sesi'];
date_default_timezone_set("Asia/Jakarta");
$waktu = date('Y-m-d H:i:s');
// $berita = $_POST['berita_acara'];

//tmbhn
$result = '0';
$status=mysqli_fetch_assoc(mysqli_query($con,"SELECT status FROM jadwal_materi_eeg WHERE id = ".$_POST['sesi']));
$nk=mysqli_fetch_assoc(mysqli_query($con,"SELECT nama FROM kelompok WHERE id = ".$_SESSION['id_kelompok']));

$_SESSION['nama_kelompok'] = $nk['nama'];

$today = date('Y-m-d H:i:s');
$daydb = mysqli_fetch_assoc(mysqli_query($con, "SELECT tanggal FROM jadwal_materi_eeg WHERE id = " . $_POST['sesi']));

$date = strtotime($daydb['tanggal']);
$date = strtotime("+0 day", $date);
$date = date('Y-m-d H:i:s', $date);

if ($today > $date || $status['status'] == 2) {
	$result = '1';
}

// echo $today;
// echo $date;
// $result = '0';

// $check = mysqli_fetch_assoc(mysqli_query($con2,"SELECT sesi FROM comment"));
$query = mysqli_query($con, "SELECT * FROM maba WHERE id_kelompok = $id_klmpk");
$qry = mysqli_query($con, "SELECT * FROM absen_eeg WHERE id_kelompok = $id_klmpk AND materi = " . $_POST['sesi']);

$newFilenameStart = $_SESSION['nama_kelompok'] . "_Materi_" . $_POST['sesi'] . "_START_" . $nrp . "_" ;
$newFilenameFinish = $_SESSION['nama_kelompok'] . "_Materi_" . $_POST['sesi'] . "_FINISH_" . $nrp . "_" ;
$newFilenameSusulanStart = $_SESSION['nama_kelompok'] . "_Materi_" . $_POST['sesi'] . "_SUSULAN_START_";
$newFilenameSusulanFinish = $_SESSION['nama_kelompok'] . "_Materi_" . $_POST['sesi'] . "_SUSULAN_FINISH_";


if ($result == '0') {
	//harus dibuat array soalnya functionnya (getFilesId) minta gitu :v
	$fileStart = array();
	$fileStart[] = getFile($_FILES['fileToUploadStart'], $newFilenameStart);

	$fileFinish = array();
	$fileFinish[] = getFile($_FILES['fileToUploadFinish'], $newFilenameFinish);

	if ($_FILES['fileToUploadSusulanStart']['name'][0] != "") {
		//pake fungsi reArrayFiles biar enak dipake arraynya, soalnya bawaannya PHP jelek banget
		$fileSusulanStartTemp = reArrayFiles($_FILES['fileToUploadSusulanStart']);
		$fileSusulanStart = array();
		$i = 1;
		foreach ($fileSusulanStartTemp as $file) {
			$fileSusulanStart[] = getFile($file, $newFilenameSusulanStart . $i);
			$i++;
		}

		$fileSusulanFinishTemp = reArrayFiles($_FILES['fileToUploadSusulanFinish']);
		$fileSusulanFinish = array();
		$i = 1;
		foreach ($fileSusulanFinishTemp as $file) {
			$fileSusulanFinish[] = getFile($file, $newFilenameSusulanFinish . $i);
			$i++;
		}
	}
	//////////////////////////////////////////////////////////////////////////////////////////////////////

	$kelompokQuery = mysqli_query($con, "SELECT * FROM kelompok WHERE id = $id_klmpk");
	$kelompok = mysqli_fetch_assoc($kelompokQuery);

    $maxFileSize = 2 * 1024 * 1024; // 2 MB in bytes

	if ($kelompok["gdrive_folder_kelompok"] == NULL) {
		//dapetin id url folder gdrivenya sekaligus bikin foldernya(nama pake nama kelompok)
		$folder_id = getFolderId($root_folder_id, $kelompok["nama"]);
		mysqli_query($con, "UPDATE `kelompok` SET `gdrive_folder_kelompok`='$folder_id' WHERE id = $id_klmpk");
	} else {
		$folder_id = $kelompok["gdrive_folder_kelompok"];
	}

	//dimasukkin ke folder sesuai materinya
	$materi = "Materi " . $_POST['sesi'];
	$folder_id = getFolderId($folder_id, $materi);

	//dapetin id filenya setelah diupload ke folder tujuan di gdrive sekaligus nge-uplad
	$fileStartID = getFilesId($fileStart, $folder_id);
	$fileFinishID = getFilesId($fileFinish, $folder_id);

	if ($_FILES['fileToUploadSusulanStart']['name'][0] != "") {
		$susulan_folder_id = getFolderId($folder_id, "Susulan");
		$fileSusulanStartID = getFilesId($fileSusulanStart, $susulan_folder_id);
		$fileSusulanFinishID = getFilesId($fileSusulanFinish, $susulan_folder_id);
	}
	
	//diambil [0] doang soalnya isinya cuma 1
	$fileStart = $fileStartID[0];
	$fileFinish = $fileFinishID[0];

	$fileSusulanStart = "";

	if ($_FILES['fileToUploadSusulanStart']['name'][0] != "") {
		foreach ($fileSusulanStartID as $id) {
			$fileSusulanStart .= $id;
			$fileSusulanStart .= ";";
		}
	}
	$fileSusulanFinish = "";

	if ($_FILES['fileToUploadSusulanStart']['name'][0] != "") {
		foreach ($fileSusulanFinishID as $id) {
			$fileSusulanFinish .= $id;
			$fileSusulanFinish .= ";";
		}
	}
    if ($_FILES['fileToUploadStart']['size'] > $maxFileSize) {
    echo "File size for START file is too large. Maximum allowed size is 2 MB.";
    exit;
    }
    
    if ($_FILES['fileToUploadFinish']['size'] > $maxFileSize) {
        echo "File size for FINISH file is too large. Maximum allowed size is 2 MB.";
        exit;
    }

	if (mysqli_num_rows($qry) == 0) {
		while ($row = mysqli_fetch_assoc($query)) {
			$nrp_maba = $row['nrp'];
			$kehadiran = $_POST[$nrp_maba];
			mysqli_query($con, "INSERT INTO absen_eeg(`id`, `materi`, `astor`, `id_kelompok`, `nrp_maba`, `status`, `waktu`, `gdrive_start`, `gdrive_finish`, `gdrive_susulan_start`, `gdrive_susulan_finish`) VALUES (DEFAULT,$sesi,'$nrp',$id_klmpk,'$nrp_maba','$kehadiran','$waktu', '$fileStart', '$fileFinish', '$fileSusulanStart', '$fileSusulanFinish')");
		}
		echo "Pengisian presensi berhasil!";
	} else {
		echo "Anda telah mengisi presensi untuk materi ini.";
	}
} else {
	echo "Maaf, waktu submit presensi telah habis.";
}
