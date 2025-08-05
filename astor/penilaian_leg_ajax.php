<?php
session_start();
// Koneksi ke database
include_once __DIR__ . '/../connect.php';

// Periksa apakah data dikirim melalui metode POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil ID kelompok dari sesi atau hardcoded
    $id_kelompok = isset($_SESSION['id_kelompok']) ? $_SESSION['id_kelompok'] : 1;

    // Periksa apakah soal 1 dan soal 2 ada dalam POST
    $soal1 = isset($_POST['soal1']) ? $_POST['soal1'] : [];
    $soal2 = isset($_POST['soal2']) ? $_POST['soal2'] : [];

    // Mulai transaksi untuk memastikan integritas data
    $con->begin_transaction();


    try {
        // Proses penyimpanan nilai soal 1
        foreach ($_POST['soal1'] as $nrp => $nilai_soal1) {
    // Query untuk mendapatkan nama berdasarkan nrp
            $query = "SELECT nama FROM maba WHERE nrp = ?";
            $stmt_nama = $con->prepare($query);
            $stmt_nama->bind_param("s", $nrp);  // Bind nrp sebagai parameter
            $stmt_nama->execute();
            $result_nama = $stmt_nama->get_result();
        
            // Ambil nama dari hasil query
            if ($row_nama = $result_nama->fetch_assoc()) {
                $nama = $row_nama['nama'];
            } else {
                $nama = '';  // Jika tidak ditemukan nama, set kosong (bisa ditangani lebih lanjut sesuai kebutuhan)
            }
        
            // Insert nilai soal 1 ke dalam tabel nilai_leg
            $soal_id = 6; // ID soal untuk soal 1
            $stmt = $con->prepare("INSERT INTO nilai_leg (nrp, nama, id_kelompok, id_soal, nilai, response) VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt->bind_param("ssiii", $nrp, $nama, $id_kelompok, $soal_id, $nilai_soal1);
            $stmt->execute();
        }
        
        // Proses penyimpanan nilai soal 2
        foreach ($_POST['soal2'] as $nrp => $nilai_soal2) {
            // Query untuk mendapatkan nama berdasarkan nrp
            $query = "SELECT nama FROM maba WHERE nrp = ?";
            $stmt_nama = $con->prepare($query);
            $stmt_nama->bind_param("s", $nrp);  // Bind nrp sebagai parameter
            $stmt_nama->execute();
            $result_nama = $stmt_nama->get_result();
        
            // Ambil nama dari hasil query
            if ($row_nama = $result_nama->fetch_assoc()) {
                $nama = $row_nama['nama'];
            } else {
                $nama = '';  // Jika tidak ditemukan nama, set kosong (bisa ditangani lebih lanjut sesuai kebutuhan)
            }
        
            // Insert nilai soal 2 ke dalam tabel nilai_leg
            $soal_id = 7; // ID soal untuk soal 2
            $stmt = $con->prepare("INSERT INTO nilai_leg (nrp, nama, id_kelompok, id_soal, nilai, response) VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt->bind_param("ssiii", $nrp, $nama, $id_kelompok, $soal_id, $nilai_soal2);
            $stmt->execute();
        }
        
        header("location: ../penilaian_ujian.php");
        echo "<script>alert('Data berhasil disimpan!');</script>";
        exit;

    } catch (Exception $e) {
        // Rollback transaksi jika terjadi error
        $con->rollback();

        // Berikan respon error
        echo json_encode(['status' => 'error', 'message' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()]);
    }
} else {
    // Jika tidak ada data POST, kembalikan pesan error
    echo json_encode(['status' => 'error', 'message' => 'Metode request tidak valid.']);
}
?>
