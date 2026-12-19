<?php
// submit_form.php - penerima form absensi (form biasa, bukan AJAX).
// Taruh di folder yang sama dengan absensi_submit.php dan assessment_submit.php.
//
// Menjalankan absensi_submit.php / assessment_submit.php APA ADANYA, menangkap teks
// yang mereka echo, lalu redirect kembali ke absensi.php membawa hasilnya (flash).
// Alur "presensi + assessment" dijalankan dalam 2 request: POST (presensi), lalu
// redirect GET ?lanjut=assessment (assessment), karena kedua file berakhir dengan exit.

ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function keluar(bool $ok, string $pesan): never
{
    $_SESSION['flash_absensi'] = ['ok' => $ok, 'pesan' => $pesan];
    session_write_close();
    header('Location: absensi.php');
    exit;
}

$method = $_SERVER['REQUEST_METHOD'] ?? '';

if ($method === 'POST') {
    $aksi = (string)($_POST['aksi'] ?? '');
    if (!in_array($aksi, ['presensi', 'assessment', 'both'], true)) {
        keluar(false, 'Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
    }
} elseif ($method === 'GET' && ($_GET['lanjut'] ?? '') === 'assessment') {
    // Lanjutan setelah presensi tersimpan: pulihkan isian assessment dari session.
    $aksi = 'assessment_lanjutan';
    $_POST = $_SESSION['assessment_tertunda'] ?? [];
    unset($_SESSION['assessment_tertunda']);
    if (empty($_POST['sesi'])) {
        keluar(false, 'Data assessment tidak ditemukan. Muat ulang halaman lalu isi assessment lagi.');
    }
    $_SERVER['REQUEST_METHOD'] = 'POST'; // assessment_submit.php mewajibkan POST
} else {
    header('Location: absensi.php');
    exit;
}

if (empty($_SESSION['username']) || ($_SESSION['jenis'] ?? '') !== 'astor') {
    keluar(false, 'Sesi tidak valid. Silakan login kembali.');
}

$langkah = ($aksi === 'presensi' || $aksi === 'both') ? 'presensi' : 'assessment';

register_shutdown_function(function () use ($aksi, $langkah) {
    $out = '';
    while (ob_get_level() > 0) {
        $out = ob_get_clean() . $out;
    }
    $mentah = $out;
    $out = trim(preg_replace('/\s+/', ' ', strip_tags($out)));
    // Buang pesan PHP (Notice/Warning/dll) dari teks untuk pengguna, agar path server tidak terlihat.
    $out = trim(preg_replace('/(Notice|Warning|Deprecated|Fatal error|Parse error): .*? in \S+ on line \d+/', '', $out));
    if (trim($mentah) !== '' && $out !== trim(strip_tags($mentah))) {
        error_log('[submit_form] output mentah: ' . substr(trim($mentah), 0, 1000));
    }
    if ($out === '') {
        $lastErr = error_get_last();
        if ($lastErr && in_array($lastErr['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR], true)) {
            error_log('[submit_form] fatal: ' . $lastErr['message'] . ' in ' . $lastErr['file'] . ':' . $lastErr['line']);
            $cleanMsg = trim(preg_replace('/\s+in \S+ on line \d+.*/s', '', $lastErr['message']));
            if ($cleanMsg !== '') {
                $out = 'Terjadi kesalahan sistem: ' . $cleanMsg;
            }
        }
    }
    if (mb_strlen($out) > 300) {
        $out = mb_substr($out, 0, 300) . '...';
    }

    if ($langkah === 'presensi') {
        if (str_contains($out, 'Pengisian presensi berhasil!')) {
            if ($aksi === 'both') {
                $_SESSION['assessment_tertunda'] = array_intersect_key(
                    $_POST,
                    array_flip(['sesi', 'no1', 'no2', 'no4', 'option', 'problems', 'otherInput'])
                );
                session_write_close();
                header('Location: submit_form.php?lanjut=assessment');
                exit;
            }
            keluar(true, 'Terima kasih Astor untuk pelayanan hari ini. God Bless You');
        }
        keluar(false, $out !== '' ? $out : 'Presensi gagal disimpan. Coba lagi.');
    }

    // langkah assessment
    if (str_ends_with($out, 'Berhasil')) {
        keluar(true, 'Terima kasih Astor untuk pelayanan hari ini. God Bless You');
    }
    $pesan = $out !== '' ? $out : 'Assessment gagal disimpan. Coba lagi.';
    if ($aksi === 'assessment_lanjutan') {
        $pesan = 'Presensi sudah tersimpan, tetapi assessment gagal: ' . $pesan;
    }
    keluar(false, $pesan);
});

try {
    include __DIR__ . '/' . ($langkah === 'presensi' ? 'absensi_submit.php' : 'assessment_submit.php');
} catch (\Throwable $e) {
    error_log('[submit_form] uncaught: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    echo 'Terjadi kesalahan: ' . $e->getMessage();
}
