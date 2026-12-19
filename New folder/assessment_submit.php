<?php
if (file_exists(__DIR__ . '/connect.php')) {
    require __DIR__ . '/connect.php';
} else {
    require __DIR__ . '/../../connect.php';
}

// CEK KELOMPOK WGG
if(!isset($_SESSION['id_kelompok'])){
    header("location:http://tps.petra.ac.id/login.php");
    exit();
}
else if($_SESSION['id_kelompok'] == 0) {
    header("location:http://tps.petra.ac.id/login.php");
    exit();
}
if (!isset($_SESSION['username'])) {    
    header("location:http://tps.petra.ac.id/login.php");
    exit();        
}
else if ($_SESSION['jenis'] != "astor") {
    header("location:http://tps.petra.ac.id/login.php?illegal=0");
    exit();
}
if ($_SESSION['username'] == '') {    
    header("location:http://tps.petra.ac.id/login.php");
    exit();        
}

date_default_timezone_set("Asia/Jakarta");

$nrp = $_SESSION['username'];
$id_klmpk = $_SESSION['id_kelompok'];

// CEK APAKAH REQUEST METHOD POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Error: Invalid request method");
}

// VALIDASI dan AMBIL DATA POST dengan default value
$sesi = isset($_POST['sesi']) ? trim($_POST['sesi']) : '';
$p1 = isset($_POST['no1']) ? trim($_POST['no1']) : '';
$p2 = isset($_POST['no2']) ? trim($_POST['no2']) : '';
$p4 = isset($_POST['no4']) ? trim($_POST['no4']) : '';
$stats = isset($_POST['option']) ? trim($_POST['option']) : '';

// VALIDASI data wajib tidak kosong
if (empty($sesi)) {
    die("Error: Sesi tidak boleh kosong");
}
if (empty($p1)) {
    die("Error: Suasana diskusi tidak boleh kosong");
}
if (empty($p2)) {
    die("Error: Persiapan pribadi tidak boleh kosong");
}
if (empty($p4)) {
    die("Error: Manfaat materi tidak boleh kosong");
}
if (empty($stats)) {
    die("Error: Option stats tidak boleh kosong");
}

// Handle problems - Handling yang lebih robust
$problems = array(); // Inisialisasi sebagai array kosong

// Ambil data problems dari POST
if (isset($_POST['problems'])) {
    $post_problems = $_POST['problems'];
    
    // Jika berupa string, jadikan array
    if (is_string($post_problems)) {
        $problems = array($post_problems);
    } 
    // Jika sudah array, gunakan langsung
    else if (is_array($post_problems)) {
        $problems = $post_problems;
    }
}

$other_problem = isset($_POST['otherInput']) ? trim($_POST['otherInput']) : '';

// Handle "others" option
if (!empty($problems) && in_array('others', $problems)) {
    if (!empty($other_problem)) {
        // Tambahkan input custom ke array
        $problems[] = $other_problem;
    }
    // Hapus "others" dari array
    $problems = array_filter($problems, function($item) {
        return $item !== 'others';
    });
}

$all_problems = implode("; ", $problems);

$waktu = date('Y-m-d H:i:s');

// Sanitasi data untuk mencegah SQL injection
$sesi = mysqli_real_escape_string($con, $sesi);
$p1 = mysqli_real_escape_string($con, $p1);
$p2 = mysqli_real_escape_string($con, $p2);
$p4 = mysqli_real_escape_string($con, $p4);
$all_problems = mysqli_real_escape_string($con, $all_problems);
$stats = mysqli_real_escape_string($con, $stats);

$result = '0';

// CEK STATUS dengan error handling
$status_query = "SELECT status FROM jadwal_materi_eeg WHERE id = '$sesi'";
$status_result = mysqli_query($con, $status_query);

if (!$status_result) {
    die("Error query status: " . mysqli_error($con));
}

$status = mysqli_fetch_assoc($status_result);

$today = date('Y-m-d H:i:s');
$daydb_query = "SELECT tanggal FROM jadwal_materi_eeg WHERE id = '$sesi'";
$daydb_result = mysqli_query($con, $daydb_query);

if (!$daydb_result) {
    die("Error query tanggal: " . mysqli_error($con));
}

$daydb = mysqli_fetch_assoc($daydb_result);

if ($daydb && isset($daydb['tanggal'])) {
    $date = date('Y-m-d H:i:s', strtotime("+0 day", strtotime($daydb['tanggal'])));
    if($today > $date || (isset($status['status']) && $status['status'] == 3)) {
        $result = '1';
    }
}

// Query insert
if($result == '0' && $nrp != '') {
    
    $insert_query = "INSERT INTO assessment_leg (nrp, materi, suasana_diskusi, `suasana diskusi(stats)`, persiapan_pribadi, kendala, manfaat_materi) 
                     VALUES ('$nrp', '$sesi', '$p1', '$stats', '$p2', '$all_problems', '$p4')";
    
    $insert_result = mysqli_query($con, $insert_query);
    
    if ($insert_result && mysqli_affected_rows($con) > 0) {
        echo "Berhasil";
    } else {
        echo "Gagal Input Data: " . mysqli_error($con);
    }
    
} else {
    echo "Maaf Assessment Sudah Tidak Bisa Di Input";
}
?>