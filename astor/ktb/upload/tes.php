<?php
header('Content-Type: application/json');
require 'vendor/autoload.php';
require '../../../connect.php'; // atau include file koneksi database yang sudah diatur

function astor($con){
    try {
        // Google Sheets setup
        putenv('GOOGLE_APPLICATION_CREDENTIALS=' . __DIR__ . '/service-account-credentials.json');

        $client = new Google_Client();
        $client->useApplicationDefaultCredentials();
        $client->setScopes(['https://www.googleapis.com/auth/spreadsheets']); // Ubah ke read-write

        $service = new Google_Service_Sheets($client);
        $spreadsheetId = '1C3rUp_D0lYHqcDadk_eId79dx3X3or6iQ0G57FwC29o';

        // Gunakan koneksi yang sudah ada (misalnya variable $conn atau $pdo)
        // Sesuaikan dengan nama variable koneksi Anda
        
        // Jika pakai mysqli:
        if (isset($con)) {
            $result = $con->query("SELECT nrp, nama, jurusan, id_jadwal_ktb FROM astor");
            $dbData = [];
            while ($row = $result->fetch_assoc()) {
                $dbData[] = $row;
            }
        }
        // Atau sesuaikan dengan koneksi yang Anda pakai
        else {
            throw new Exception('Database connection not found');
        }

        if (empty($dbData)) {
            throw new Exception('No data found in database');
        }

        // Format data untuk Google Sheets
        $sheetData = [];
        
        // Header (nama kolom)
        $headers = array_keys($dbData[0]);
        $sheetData[] = $headers;
        
        // Data rows
        foreach ($dbData as $row) {
            $sheetData[] = array_values($row);
        }

        // Clear existing data di sheet
        $clearRange = 'Sheet1!A:Z';
        $service->spreadsheets_values->clear(
            $spreadsheetId, 
            $clearRange, 
            new Google_Service_Sheets_ClearValuesRequest()
        );

        // Insert data baru
        $range = 'Sheet1!A1';
        $valueRange = new Google_Service_Sheets_ValueRange();
        $valueRange->setValues($sheetData);
        
        $response = $service->spreadsheets_values->update(
            $spreadsheetId,
            $range,
            $valueRange,
            ['valueInputOption' => 'USER_ENTERED']
        );

        echo json_encode([
            "status" => true,
            "message" => "Data berhasil dimasukkan ke Google Sheets",
            "total_rows" => count($dbData),
            "updated_rows" => $response->getUpdatedRows()
        ]);

    } catch (Exception $e) {
        echo json_encode([
            "status" => false,
            "error" => $e->getMessage()
        ]);
    }
}

function mentor($con){
    try {
        // Google Sheets setup
        putenv('GOOGLE_APPLICATION_CREDENTIALS=' . __DIR__ . '/service-account-credentials.json');

        $client = new Google_Client();
        $client->useApplicationDefaultCredentials();
        $client->setScopes(['https://www.googleapis.com/auth/spreadsheets']); // Ubah ke read-write

        $service = new Google_Service_Sheets($client);
        $spreadsheetId = '1C3rUp_D0lYHqcDadk_eId79dx3X3or6iQ0G57FwC29o';

        // Gunakan koneksi yang sudah ada (misalnya variable $conn atau $pdo)
        // Sesuaikan dengan nama variable koneksi Anda
        
        // Jika pakai mysqli:
        if (isset($con)) {
            $result = $con->query("SELECT j.id as 'id_jadwal', j.hari, j.waktu,m.id as 'id_mentor', m.nama, m.jenis_kelamin, m.jurusan, m.interest, m.pekerjaan, j.kapasitas as 'max kapasitas', j.filter_gender FROM `mentor` m JOIN jadwal j on j.id_mentor = m.id WHERE j.show_table =1;");
            $dbData = [];
            while ($row = $result->fetch_assoc()) {
                $dbData[] = $row;
            }
        }
        // Atau sesuaikan dengan koneksi yang Anda pakai
        else {
            throw new Exception('Database connection not found');
        }

        if (empty($dbData)) {
            throw new Exception('No data found in database');
        }

        // Format data untuk Google Sheets
        $sheetData = [];
        
        // Header (nama kolom)
        $headers = array_keys($dbData[0]);
        $sheetData[] = $headers;
        
        // Data rows
        foreach ($dbData as $row) {
            $sheetData[] = array_values($row);
        }

        // Clear existing data di sheet
        $clearRange = 'Sheet2!A:K';
        $service->spreadsheets_values->clear(
            $spreadsheetId, 
            $clearRange, 
            new Google_Service_Sheets_ClearValuesRequest()
        );

        // Insert data baru
        $range = 'Sheet2!A1';
        $valueRange = new Google_Service_Sheets_ValueRange();
        $valueRange->setValues($sheetData);
        
        $response = $service->spreadsheets_values->update(
            $spreadsheetId,
            $range,
            $valueRange,
            ['valueInputOption' => 'USER_ENTERED']
        );

        echo json_encode([
            "status" => true,
            "message" => "Data berhasil dimasukkan ke Google Sheets",
            "total_rows" => count($dbData),
            "updated_rows" => $response->getUpdatedRows()
        ]);

    } catch (Exception $e) {
        echo json_encode([
            "status" => false,
            "error" => $e->getMessage()
        ]);
    }
}

function jadwal($con){
    try {
        // Google Sheets setup
        putenv('GOOGLE_APPLICATION_CREDENTIALS=' . __DIR__ . '/service-account-credentials.json');

        $client = new Google_Client();
        $client->useApplicationDefaultCredentials();
        $client->setScopes(['https://www.googleapis.com/auth/spreadsheets']); // Ubah ke read-write

        $service = new Google_Service_Sheets($client);
        $spreadsheetId = '1C3rUp_D0lYHqcDadk_eId79dx3X3or6iQ0G57FwC29o';

        // Gunakan koneksi yang sudah ada (misalnya variable $conn atau $pdo)
        // Sesuaikan dengan nama variable koneksi Anda
        
        // Jika pakai mysqli:
        if (isset($con)) {
            $result = $con->query("SELECT a.timestamp_daftar_ktb, a.nrp, a.nama as 'nama castor', a.jurusan as 'jurusan castor', a.id_jadwal_ktb, j.hari, j.waktu, m.nama as 'nama mentor',m.pekerjaan, m.jurusan as 'jurusan mentor', m.interest, j.kapasitas, j.filter_gender FROM astor a left JOIN jadwal j on j.id = a.id_jadwal_ktb left JOIN mentor m on m.id = j.id_mentor ORDER by a.id_jadwal_ktb DESC");
            $dbData = [];
            while ($row = $result->fetch_assoc()) {
                $dbData[] = $row;
            }
           
        }
        // Atau sesuaikan dengan koneksi yang Anda pakai
        else {
            throw new Exception('Database connection not found');
        }

        if (empty($dbData)) {
            throw new Exception('No data found in database');
        }

        // Format data untuk Google Sheets
        $sheetData = [];
        
        // Header (nama kolom)
        $headers = array_keys($dbData[0]);
        $sheetData[] = $headers;
        
        // Data rows
        foreach ($dbData as $row) {
            $sheetData[] = array_values($row);
        }

        // Clear existing data di sheet
        $clearRange = 'Sheet4!A:M';
        $service->spreadsheets_values->clear(
            $spreadsheetId, 
            $clearRange, 
            new Google_Service_Sheets_ClearValuesRequest()
        );
        // $sheetId  = 1260907138;
        // $requests = [
        //     new Google_Service_Sheets_Request([
        //         'unmergeCells' => [
        //             'range' => [
        //                 'sheetId' => $sheetId,
        //                 'startRowIndex' => 1,       // Index dimulai dari 0. Angka 1 berarti Baris ke-2.
        //                 // 'endRowIndex' => 1000,   // Opsional: Batas bawah baris. Hapus baris ini agar berlaku sampai paling bawah.
        //                 'startColumnIndex' => 0,    // Index 0 = Kolom A
        //                 'endColumnIndex' => 15       // Index 3 = Sampai Kolom C (Kolom A, B, C)
        //             ]
        //         ]
        //     ])
        // ];
        
        // // 3. Bungkus request
        // $batchUpdateRequest = new Google_Service_Sheets_BatchUpdateSpreadsheetRequest([
        //     'requests' => $requests
        // ]);
        
        // try {
        //     $service->spreadsheets->batchUpdate($spreadsheetId, $batchUpdateRequest);
        //     // echo "Unmerge berhasil! <br>";
        // } catch (Exception $e) {
        //     echo "Gagal melakukan unmerge: " . $e->getMessage() . "<br>";
        // }

        // Insert data baru
        $range = 'Sheet4!A1';
        $valueRange = new Google_Service_Sheets_ValueRange();
        $valueRange->setValues($sheetData);
        
        $response = $service->spreadsheets_values->update(
            $spreadsheetId,
            $range,
            $valueRange,
            ['valueInputOption' => 'USER_ENTERED']
        );
        
        // $url_apps_script = "https://script.google.com/macros/s/AKfycbx5Q_mD0GOZ0iyPlwQx8aGnEAOFiR26QgC4bZOc5Zv14Hdvh95pBneYeBEcgSAFfJvq/exec";
        // // URL Web App kamu
        // // $url_apps_script = "https://script.google.com/macros/s/AKfycbwnMnLU0dK2_bYlCbazLDzrVkEdhsEoiff786hVGRJ-0O3zPmavKcWiARv4jRGsusEK/exec";
        
        // // Inisialisasi cURL
        // $ch = curl_init();
        
        // // Set opsi cURL
        // curl_setopt($ch, CURLOPT_URL, $url_apps_script);
        // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Simpan respon ke dalam variabel, jangan langsung di-print
        // curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // SANGAT PENTING: Ikuti redirect dari Google
        // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Opsional: Abaikan verifikasi SSL lokal jika servermu bermasalah dengan sertifikat
        
        // // Eksekusi cURL
        // $responses = curl_exec($ch);
        
        // // Cek jika ada error pada cURL
        // if(curl_errno($ch)){
        //     // Tangkap pesan error jika cURL gagal (bisa untuk debugging)
        //     $error_msg = curl_error($ch);
        //     error_log("cURL Error saat hit Apps Script: " . $error_msg);
        // }
        
        // // Tutup koneksi cURL
        // curl_close($ch);
        
        // Sekarang $response berisi hasil dari Apps Script, dan terhindar dari nilai 'false' akibat file_get_contents

        // echo json_encode([
        //     "status" => true,
        //     "message" => "Data berhasil dimasukkan ke Google Sheets",
        //     "total_rows" => count($dbData),
        //     "updated_rows" => $response->getUpdatedRows()
        // ]);

    } catch (Exception $e) {
        echo json_encode([
            "status" => false,
            "error" => $e->getMessage()
        ]);
    }
    
}
?>