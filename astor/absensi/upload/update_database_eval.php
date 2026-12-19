<?php
header('Content-Type: application/json');
require 'vendor/autoload.php';
require '../../../connect.php'; // atau include file koneksi database yang sudah diatur

function presensi($con){
    try {
        // Google Sheets setup
        putenv('GOOGLE_APPLICATION_CREDENTIALS=' . __DIR__ . '/service-account-credentials.json');

        $client = new Google_Client();
        $client->useApplicationDefaultCredentials();
        $client->setScopes(['https://www.googleapis.com/auth/spreadsheets']); // Ubah ke read-write

        $service = new Google_Service_Sheets($client);
        $spreadsheetId = '1dtmGqhFwHKkyENdQv1lZnAg1rx_Bu7OZjJ7hvkEhGEc';

        // Gunakan koneksi yang sudah ada (misalnya variable $conn atau $pdo)
        // Sesuaikan dengan nama variable koneksi Anda
        
        // Jika pakai mysqli:
        if (isset($con)) {
            $result = $con->query("SELECT * FROM absen_leg25 ORDER BY id");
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

function assessment($con){
     try {
        // Google Sheets setup
        putenv('GOOGLE_APPLICATION_CREDENTIALS=' . __DIR__ . '/service-account-credentials.json');

        $client = new Google_Client();
        $client->useApplicationDefaultCredentials();
        $client->setScopes(['https://www.googleapis.com/auth/spreadsheets']); // Ubah ke read-write

        $service = new Google_Service_Sheets($client);
        $spreadsheetId = '1qqbQF7pNQaZNbh936nEdXxMu3BddWbxalx8KLPiqhZE';

        // Gunakan koneksi yang sudah ada (misalnya variable $conn atau $pdo)
        // Sesuaikan dengan nama variable koneksi Anda
        
        // Jika pakai mysqli:
        if (isset($con)) {
            $result = $con->query("SELECT * FROM assessment_leg ORDER BY id");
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

if (isset($_POST['action']) && $_POST['action'] == 'presensi') {
    presensi($con);
} elseif (isset($_POST['action']) && $_POST['action'] == 'assessment') {
    assessment($con);
}
?>