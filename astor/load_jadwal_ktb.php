<?php
include "connect.php";
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// echo 'haloo';


// butuh ID astor yang sedang login skrg wkwkwk
$query_id_astor = mysqli_query($con, "SELECT id, jenis_kelamin,id_jadwal_ktb FROM astor WHERE nrp='" . $_SESSION['username'] . "'");
$row_id_astor = mysqli_fetch_assoc($query_id_astor);

// (id_mentor != ) -> buat ngehide mentor pgsd :), kalo g butuh hide aja. sama-sama

if ($row_id_astor['jenis_kelamin'] == 'L') {
    // $query = mysqli_query($con, "SELECT * FROM jadwal WHERE ((tipe_ktb=1 AND filter_gender=0) OR (tipe_ktb=1 AND filter_gender=2)) AND (show_table=1) 
    //         AND ((id_mentor != 72) AND (id_mentor != 75) AND (id_mentor != 132) AND (id_mentor !=133) AND (id_mentor !=134) AND (id_mentor !=135) AND (id_mentor !=136) AND (id_mentor !=137)) 
    //         order by hari") ;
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
WHERE
   (tipe_ktb=1) AND (filter_gender=0 OR filter_gender=1) AND (j.show_table = 1) AND ((kapasitas - COALESCE(b.booking_count, 0) - COALESCE(a.astor_count, 0)) > 0)
GROUP BY j.id
ORDER BY
    j.hari ASC,
    j.waktu ASC,
    sisa_kapasitas DESC;");

} else {
    // $query = mysqli_query($con, "SELECT ij.d_mentor, j.tipe_ktb, j.hari, j.waktu, j.kapasitas, j.status, j.filter_gender, j.catatan, j.request_ruang, j.show_table, (j.kapasitas - COUNT(b.*) - COUNT(a*) FROM jadwal j JOIN booking b ON j.id = b.id_jadwal JOIN astor a ON j.id = a.id_ WHERE ((tipe_ktb=1 AND filter_gender=0) OR (tipe_ktb=1 AND filter_gender=2)) AND (show_table=1) 
    //         AND ((id_mentor != 72) AND (id_mentor != 75) AND (id_mentor != 132) AND (id_mentor !=133) AND (id_mentor !=134) AND (id_mentor !=135) AND (id_mentor !=136) AND (id_mentor !=137)) 
    //         order by hari");
    $query = mysqli_query($con, "SELECT 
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
WHERE
   (tipe_ktb=1) AND (filter_gender=0 OR filter_gender=2) AND (j.show_table = 1) AND ((kapasitas - COALESCE(b.booking_count, 0) - COALESCE(a.astor_count, 0)) > 0)
GROUP BY j.id
ORDER BY
    j.hari ASC,
    j.waktu ASC,
    sisa_kapasitas DESC;");
}
// $$query_hitung_booking = mysqli_query($con,"SELECT count(*) FROM booking WHERE id_jadwal="); 



echo '<br><table id="myTable" class="table" width="100%">
<thead>
<th hidden>ID</th>
<th>Hari</th>
<th>Waktu</th>
<th>Jenis Kelamin Mentor</th>
<th>Interest Mentor</th>
<th>Jurusan Mentor<br><span style="color:salmon; font-size:1rem;">(tidak harus sama dengan astor)</span></th>
<th>Pekerjaan</th>
<th>Kriteria</th>
<th>Kapasitas Tersisa</th>
<th>Anggota</th>
<th>Action</th>
<th hidden>hidden hari</th>
</thead>';

while ($row = mysqli_fetch_assoc($query)) {
    // hitung yang kena booking saja, kalau confirmed atau rejected ga dihitung
    $query_gender_mentor = mysqli_query($con, "SELECT * FROM mentor m JOIN jadwal j ON m.id=j.id_mentor WHERE j.id=" . $row['id'] . "");
    $row_gender_mentor = mysqli_fetch_assoc($query_gender_mentor);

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
    $modal_isi = "";

    // daftar tanpa booking
    $query_astor_confirm = mysqli_query($con, "SELECT a.nama as nama_astor, a.id_jadwal_ktb as id_ktb FROM astor a LEFT JOIN booking b ON a.id=b.id_astor WHERE id_jadwal_ktb=" . $row['id'] . " AND b.id IS NULL");

    while ($row_astor_confirm = mysqli_fetch_assoc($query_astor_confirm)) {
        if ($row_astor_confirm['id_ktb'] == $row['id']) {
            $modal_isi = $modal_isi . "<i class='fas fa-check-square'></i> <b>" . $row_astor_confirm['nama_astor'] . "</b> - [confirmed without booked by mentor]<br>";
        }
    }

    // daftar tapi sebenarnya dia sudah dibooking tapi dia tolak bookingan itu -_-
    $query_astor_yang_masuk = mysqli_query($con, "SELECT a.id as id_astor, a.nama as nama_astor, a.id_jadwal_ktb as id_ktb FROM astor a WHERE a.id_jadwal_ktb=" . $row['id'] . "");
    while ($row_astor_yang_masuk = mysqli_fetch_assoc($query_astor_yang_masuk)) {
        $query_special_case_cek_status = mysqli_query($con, "SELECT count(*) as x FROM booking WHERE id_jadwal<>" . $row['id'] . " AND id_astor=" . $row_astor_yang_masuk['id_astor'] . " AND status=2");
        $row_special_case_cek_status = mysqli_fetch_assoc($query_special_case_cek_status);

        if ($row_special_case_cek_status['x'] > 0) {
            $query_special_case = mysqli_query($con, "SELECT count(*) as x FROM booking WHERE id_astor=" . $row_astor_yang_masuk['id_astor'] . " AND status=1");
            $row_special_case = mysqli_fetch_assoc($query_special_case);
            if ($row_special_case['x'] == 0) {
                $modal_isi = $modal_isi . "<i class='fas fa-check-square'></i> <b>" . $row_astor_yang_masuk['nama_astor'] . "</b> - [confirmed without booked by mentor]<br>";
            }
        }
    }

    $query_count_astor_terima_book = mysqli_query($con, "SELECT count(*) as x FROM astor a LEFT JOIN booking b ON a.id=b.id_astor WHERE id_jadwal_ktb=" . $row['id'] . " AND b.status=1");
    $row_count_astor_terima_book = mysqli_fetch_assoc($query_count_astor_terima_book);
    if ($row_count_astor_terima_book['x'] >= 1) {
    } else {
        // udh dibook tapi daftar lain :(
        $query_astor_ke_lain_hati = mysqli_query($con, "SELECT a.nama as nama_astor, a.id_jadwal_ktb as id_ktb FROM astor a LEFT JOIN booking b ON a.id=b.id_astor WHERE id_jadwal_ktb=" . $row['id'] . " AND b.status=2");

        while ($row_astor_lain_hati = mysqli_fetch_assoc($query_astor_ke_lain_hati)) {
            if ($row_astor_lain_hati['id_ktb'] == $row['id']) {
                $modal_isi = $modal_isi . "<i class='fas fa-check-square'></i> <b>" . $row_astor_lain_hati['nama_astor'] . "</b> - [confirmed without booked by mentor]<br>";
                break; // supaya ga double printnya. Karena kalau dia dibook 2 kali tapi ditolak dua-duanya, nanti keprint dua kali, padahal harusnya satu kali saja. Jadi saya break di sini kalau udh ketemu
            }
        }
    }

    // ini info buat yang udh dibooking ya (bukan yang daftar tanpa dibooking)
    $query_astor_booking = mysqli_query($con, "SELECT a.nama as nama_astor, a.id_jadwal_ktb as id_ktb FROM booking b JOIN astor a ON b.id_astor=a.id WHERE id_jadwal=" . $row['id'] . "");

    while ($row_astor_booking = mysqli_fetch_assoc($query_astor_booking)) {
        if ($row_astor_booking['id_ktb'] == $row['id']) {
            $modal_isi = "" . $modal_isi . "<i class='fas fa-check-square'></i> <b>" . $row_astor_booking['nama_astor'] . "</b> - [booked] [confirmed]<br>";
        } else if ($row_astor_booking['id_ktb'] != 0 && $row_astor_booking['id_ktb'] != $row['id']) {
            // $modal_isi = $modal_isi."<b>".$row_astor_booking['nama_astor']."</b> - [booked] [rejected]<br>";
        } else {
            $modal_isi = $modal_isi . "<b>" . $row_astor_booking['nama_astor'] . "</b> - [booked] [waiting for confirmation]<br>";
        }
    }

    // ini buat permudah dalam buat MODAL aja, jadi dimasukkan ke dalam variabel modal_main gituuuu
    $modal_main_1 = '	<!-- Modal -->
<div class="modal fade" id="exampleModal' . $row['id'] . '" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title" id="exampleModalLabel">Anggota</h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
<span aria-hidden="true">&times;</span>
</button>
</div>
<div class="modal-body">
';

    $modal_main_2 = '</div>
<div class="modal-footer">
<button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
</div>
</div>
</div>
</div>';

    echo $modal_main_1 . $modal_isi . $modal_main_2;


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

    echo '
<tr>
<td hidden>' . $row['id'] . '</td>
<td>' . $hari . '</td>
<td>' . $row['waktu'] . '</td>
<td>' . $row_gender_mentor['jenis_kelamin'] . '</td>
<td>' . $row_gender_mentor['interest'] . '</td>
<td>' . $row_gender_mentor['jurusan'] . '</td>
<td>' . $row_gender_mentor['pekerjaan'] . '</td>
<td>' . $row_gender_mentor['kriteria'] . '</td>
<td>' . $sisa . '</td>
<td><button type="button" class="btn btn-success margin" data-toggle="modal" data-target="#exampleModal' . $row['id'] . '">
Lihat Anggota
</button></td>';
    if ($sisa == 0) {
        $query_cek_book = mysqli_query($con, "SELECT count(*) as x FROM booking WHERE id_jadwal=" . $row['id'] . " AND id_astor=" . $row_id_astor['id'] . "");
        $row_cek_diri = mysqli_fetch_assoc($query_cek_book);
        if ($row_cek_diri['x'] > 0) {
            if ($row_id_astor['id_jadwal_ktb'] == $row['id']) {
                echo '<td><input type="button" disabled id="daftar" value="Daftar" class="btn btn-primary del" ></td>
			';
            } else {
                echo '<td><input type="button" id="daftar" value="Confirm" class="btn btn-warning del" ></td>
			';
            }
        } else {
            echo '
		<td><input disabled type="button" id="daftar" value="Daftar" class="btn btn-secondary del" ></td>
		
		';
        }
    }
//     if ($jumlah_anggota == 5){
//          echo '
// 		<td><input disabled type="button" id="daftar" value="Daftar" class="btn btn-secondary del" ></td>';
//     }
    else {
        echo '
	<td><input type="button" id="daftar" value="Daftar" class="btn btn-primary del" ></td>
	
	';
    }

    echo '<td hidden>' . $row['hari'] . '</td></tr>';
}
echo '</table>';
