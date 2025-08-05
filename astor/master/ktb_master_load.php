<?php
include "../connect.php";

// butuh ID astor yang sedang login skrg wkwkwk
$query_id_astor = mysqli_query($con, "SELECT id, jenis_kelamin,id_jadwal_ktb FROM astor WHERE nrp='" . $_SESSION['username'] . "'");
$row_id_astor = mysqli_fetch_assoc($query_id_astor);

$query =  mysqli_query($con, "SELECT 
    j.id,
    j.id_mentor,
    j.tipe_ktb,
    j.hari,
    j.waktu,
    j.kapasitas,
    j.status,
    j.filter_gender,
    j.catatan,
    j.request_ruang,
    j.show_table,
    COALESCE(b.booking_count, 0),
    COALESCE(a.astor_count, 0),
    (kapasitas - COALESCE(b.booking_count, 0) - COALESCE(a.astor_count, 0)) AS sisa_kapasitas
FROM 
    jadwal j
LEFT JOIN 
    (SELECT id_jadwal, COUNT(*) AS booking_count FROM booking where status = 0 GROUP BY id_jadwal) b ON j.id = b.id_jadwal
LEFT JOIN 
    (SELECT id_jadwal_ktb, COUNT(*) AS astor_count FROM astor GROUP BY id_jadwal_ktb) a ON j.id = a.id_jadwal_ktb 
WHERE j.tipe_ktb=1 AND j.status=1
GROUP BY j.id
ORDER BY
    j.hari ASC,
    j.waktu ASC,
    sisa_kapasitas DESC;");

// $$query_hitung_booking = mysqli_query($con,"SELECT count(*) FROM booking WHERE id_jadwal="); 



echo '<br><table id="myTable" class="table" width="100%">
<thead>
<th hidden>ID</th>
<th>Jadwal KTB</th>
<th>Mentor</th>
<th>Details</th>
<th>Kapasitas</th>
<th>Anggota KTB</th>
</thead>';

while ($row = mysqli_fetch_assoc($query)) {
    // hitung yang kena booking saja, kalau confirmed atau rejected ga dihitung
    $query_mentor = mysqli_query($con, "SELECT * FROM mentor m JOIN jadwal j ON m.id=j.id_mentor WHERE j.id=" . $row['id'] . "");
    $row_mentor = mysqli_fetch_assoc($query_mentor);

    // hitung yang kena booking saja, kalau confirmed atau rejected ga dihitung
    $query_hitung_booking_saja = mysqli_query($con, "SELECT count(*) as x FROM booking WHERE id_jadwal=" . $row['id'] . " AND status=0");
    $row_hitung_book = mysqli_fetch_assoc($query_hitung_booking_saja);

    // hitung yang confirmed di tabel astor
    $query_hitung_confirmed = mysqli_query($con, "SELECT count(*) as x FROM astor WHERE id_jadwal_ktb=" . $row['id'] . "");
    $row_hitung_confirm = mysqli_fetch_assoc($query_hitung_confirmed);

    $sisa = $row['kapasitas'] - $row_hitung_book['x'] - $row_hitung_confirm['x'];
    if ($sisa < 0) {
        $sisa = 0;
    }
    $jumlah_anggota = $row['kapasitas'] - $sisa;
    $list_castor_ktb = "";

    // daftar tanpa booking
    $query_astor_confirm = mysqli_query($con, "SELECT a.nrp as nrp, a.nama as nama_astor, a.id_jadwal_ktb as id_ktb FROM astor a LEFT JOIN booking b ON a.id=b.id_astor WHERE id_jadwal_ktb=" . $row['id'] . " AND b.id IS NULL");
    while ($row_astor_confirm = mysqli_fetch_assoc($query_astor_confirm)) {
        if ($row_astor_confirm['id_ktb'] == $row['id']) {
            if($row_astor_confirm['nrp'][0]=="G"){
                $list_castor_ktb = $list_castor_ktb . "<i class='fas fa-check-square' style='font-size:14px'></i> <b style='font-size:15px'>".$row_astor_confirm['nama_astor']."</b> <span style='font-size:10px;'>(" .$row_astor_confirm['nrp'].") [FKIP]</span><br>";
            }else{
                $list_castor_ktb = $list_castor_ktb . "<i class='fas fa-check-square' style='font-size:14px'></i> <b style='font-size:15px'>".$row_astor_confirm['nama_astor']."</b> <span style='font-size:10px;'>(" .$row_astor_confirm['nrp'].") [daftar sendiri]</span><br>";
            }
        }
    }
    
    // daftar tapi sebenarnya dia sudah dibooking tapi dia tolak bookingan itu -_-
    $query_astor_yang_masuk = mysqli_query($con, "SELECT a.id as id_astor, a.nrp as nrp, a.nama as nama_astor, a.id_jadwal_ktb as id_ktb FROM astor a WHERE a.id_jadwal_ktb=" . $row['id'] . "");
    while ($row_astor_yang_masuk = mysqli_fetch_assoc($query_astor_yang_masuk)) {
        $query_special_case_cek_status = mysqli_query($con, "SELECT count(*) as x FROM booking WHERE id_jadwal<>" . $row['id'] . " AND id_astor=" . $row_astor_yang_masuk['id_astor'] . " AND status=2");
        $row_special_case_cek_status = mysqli_fetch_assoc($query_special_case_cek_status);

        if ($row_special_case_cek_status['x'] > 0) {
            $query_special_case = mysqli_query($con, "SELECT count(*) as x FROM booking WHERE id_astor=" . $row_astor_yang_masuk['id_astor'] . " AND status=1");
            $row_special_case = mysqli_fetch_assoc($query_special_case);
            if ($row_special_case['x'] == 0) {
                $list_castor_ktb = $list_castor_ktb . "<i class='fas fa-check-square'></i> <b>" . $row_astor_yang_masuk['nrp'] . " - " . $row_astor_yang_masuk['nama_astor'] . "</b> - [confirmed without booked by mentor]<br>";
            }
        }
    }

    $query_count_astor_terima_book = mysqli_query($con, "SELECT count(*) as x FROM astor a LEFT JOIN booking b ON a.id=b.id_astor WHERE id_jadwal_ktb=" . $row['id'] . " AND b.status=1");
    $row_count_astor_terima_book = mysqli_fetch_assoc($query_count_astor_terima_book);
    if ($row_count_astor_terima_book['x'] >= 1) {
    } else {
        // udh dibook tapi daftar lain :(
        $query_astor_ke_lain_hati = mysqli_query($con, "SELECT a.nrp as nrp, a.nama as nama_astor, a.id_jadwal_ktb as id_ktb FROM astor a LEFT JOIN booking b ON a.id=b.id_astor WHERE id_jadwal_ktb=" . $row['id'] . " AND b.status=2");

        while ($row_astor_lain_hati = mysqli_fetch_assoc($query_astor_ke_lain_hati)) {
            if ($row_astor_lain_hati['id_ktb'] == $row['id']) {
                $list_castor_ktb = $list_castor_ktb . "<i class='fas fa-check-square'></i> <b>" . $row_astor_lain_hati['nrp'] . " - " . $row_astor_lain_hati['nama_astor'] . "</b> - [confirmed without booked by mentor]<br>";
                break; // supaya ga double printnya. Karena kalau dia dibook 2 kali tapi ditolak dua-duanya, nanti keprint dua kali, padahal harusnya satu kali saja. Jadi saya break di sini kalau udh ketemu
            }
        }
    }

    // ini info buat yang udh dibooking ya (bukan yang daftar tanpa dibooking)
    $query_astor_booking = mysqli_query($con, "SELECT a.nrp as nrp, a.nama as nama_astor, a.id_jadwal_ktb as id_ktb FROM booking b JOIN astor a ON b.id_astor=a.id WHERE id_jadwal=" . $row['id'] . "");

    while ($row_astor_booking = mysqli_fetch_assoc($query_astor_booking)) {
        if ($row_astor_booking['id_ktb'] == $row['id']) {
            $list_castor_ktb = $list_castor_ktb . "<i class='fas fa-check-square' style='font-size:14px'></i> <b style='font-size:15px'>".$row_astor_booking['nama_astor']."</b> <span style='font-size:10px;'>(".$row_astor_booking['nrp'].") [booked; confirmed]</span><br>";
        } else if ($row_astor_booking['id_ktb'] != 0 && $row_astor_booking['id_ktb'] != $row['id']) {
            // $list_castor_ktb = $list_castor_ktb."<b>".$row_astor_booking['nama_astor']."</b> - [booked] [rejected]<br>";
        } else {
            $list_castor_ktb = $list_castor_ktb . "<b style='font-size:15px'>".$row_astor_booking['nama_astor']."</b> <span style='font-size:10px;'>(".$row_astor_booking['nrp'].") [booked; waiting for confirmation]</span><br>";
        }
    }

    if ($row['hari'] == 1) {
        $hari = "Senin";
    } else if ($row['hari'] == 2) {
        $hari = "Selasa";
    } else if ($row['hari'] == 3) {
        $hari = "Rabu";
    } else if ($row['hari'] == 4) {
        $hari = "Kamis";
    } else if ($row['hari'] == 5) {
        $hari = "Jumat";
    } else if ($row['hari'] == 6) {
        $hari = "Sabtu";
    } else if ($row['hari'] == 7) {
        $hari = "Minggu";
    }
    $isi_tabel="<tr>
    <td hidden>" . $row['id'] . "</td>
    <td>" . $hari . "<br>" . $row['waktu'] . "</td>
    <td>" . $row_mentor['nama']." (".$row_mentor['jenis_kelamin'].")" . "</td>
    <td style='text-align:left; font-size:15px'>" . "• Interest: ".$row_mentor['interest']."<br>"
        . "• Jurusan: ".$row_mentor['jurusan']."<br>"
        . "• Pekerjaan: ".$row_mentor['pekerjaan'];
    if($row_mentor['kriteria']<>""){
        $isi_tabel = $isi_tabel."<br>• Kriteria KTB: ".$row_mentor['kriteria'];
    }
    $isi_tabel=$isi_tabel."</td>
        <td>" . "Max: ".$row['kapasitas']."<br>"
            . "Sisa: ". $sisa . '</td>
        <td style="text-align:left">' . $list_castor_ktb . "</td>";
    echo $isi_tabel;
}

$query_belum_daftar = mysqli_query($con,"SELECT nrp, nama FROM astor WHERE id_jadwal_ktb=0");
$list_castor_belum_daftar = "";
$jumlah_belum_daftar = 0;
while($row_belum_daftar=mysqli_fetch_assoc($query_belum_daftar)){
    if($row_belum_daftar['nrp']!="c14230245" and $row_belum_daftar['nrp']!="c14230203" and $row_belum_daftar['nrp']!="c14210129" and $row_belum_daftar['nrp']!="077312" and $row_belum_daftar['nrp']!="user-castor")
    $list_castor_belum_daftar = $list_castor_belum_daftar."<b style='font-size:15px'>".$row_belum_daftar['nama']."</b> <span style='font-size:10px;'>(".$row_belum_daftar['nrp'].")<br></span>";
    $jumlah_belum_daftar+=1;
}
echo "<tr>
    <td hidden>0</td>
    <td>-</td>
    <td>-</td>
    <td>Belum daftar KTB/belum confirm booking</td>
    <td>Total: ".$jumlah_belum_daftar."</td>
    <td style='text-align:left'>" . $list_castor_belum_daftar . "</td>";
echo '</table>';
