<?php
include "connect.php";
include "header.php";
$username = $_SESSION['username'];
$kodejurusan = substr($username, 0, 1);



?>
<!-- <script src="js/jquery.js"></script>
    <script src="js/bootstrap.js"></script> -->

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Titillium+Web&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Titillium Web', sans-serif;
		background-image: url(background/green.png);
    }
    img {
        text-align: center;
    }
    .foto {
        text-align: center;
    }
    .bawah {
        margin-top: 35px;
    }
    .isibiodata {
        margin-top: 5px;
    }
    .topalert {
        margin-top: 9px;
    }
    .alert {
        text-align: center;
    }
</style>
<div class="container">
    <?php
    if(!isset($_SESSION['username'])){
         header("location: ../../login.php");
         exit;
    }
    $uname = $_SESSION['username'];
    $hex = md5($uname);
    $con1 = mysqli_connect("localhost", "tps_tps", "dbTPS@UKP", "tps_tps");
    $query_bio = mysqli_query($con1, "SELECT nama, isi_biodata, id, handphone, line, tanggal_lahir, id_jadwal_ktb, id_kelompok FROM astor where nrp='$uname'");
    $row = mysqli_fetch_array($query_bio);
    $nama = $row[0];
    $bio = $row[1];
    $idastor = $row[2];
    $handphone = $row[3];
    $line = $row[4];
    $tanggal_lahir = $row[5];
    $jadwal_ktb = $row[6];
    $kelompok = $row[7];
    
    $_SESSION['idastor'] = $idastor;
    $_SESSION['isi_bio'] = $bio;
    echo "
    <div class='alert alert-warning topalert'>
    <strong>Hello, $nama! | NRP: " . $_SESSION['username'] . " </strong><br>
    </div>";
    if ($kelompok){
    $query_kelompok = mysqli_query($con1, "SELECT id, nama FROM kelompok where id=" . $kelompok . "");
    $row_kelompok = mysqli_fetch_array($query_kelompok);

    $_SESSION['nama_kelompok'] = $row_kelompok['nama'];
    $_SESSION['id_kelompok'] = $row_kelompok['id'];
    }

    // if ($_SESSION['jenis'] == "astor") {
    //     $status_astor = "Astor";
    //     $_SESSION['tipe_ktb'] = 1;
    // }
    
    if ($bio == 0) {
        echo "
            <div class='alert alert-warning'>
            <strong>Welcome, Castor!<br>Yuk isi biodata dulu!</strong><br>" .
            "<a type='button' class='btn btn-default isibiodata' href='profile.php'>Isi Biodata</a>".
            "<br><p><br>Setelah mengisi biodata, kamu bisa mendaftar KTB!😆</p></div>" ;
    } else {
        if ($jadwal_ktb == 0) {
            $query_book = mysqli_query($con1, "SELECT count(*) as x FROM booking WHERE id_astor=" . $idastor . "");
            $row_book = mysqli_fetch_array($query_book);
            if ($row_book['x'] > 0) {
                echo "
               <div class='alert alert-warning'>
               
               <strong>Anda dibooking oleh mentor dengan jadwal KTB:<br><br></strong>
               ";
                $query_hasil_book = mysqli_query($con1, "SELECT * FROM booking WHERE id_astor=" . $idastor . "");

                while ($row_hasil_book = mysqli_fetch_assoc($query_hasil_book)){
                    echo '
                    <form action="notajax_daftar_ktb.php" method="POST">
                    <div class="alert alert-warning" role="alert">';
                    $query_book_ktb = mysqli_query($con1, "SELECT * FROM jadwal WHERE id=" . $row_hasil_book['id_jadwal'] . "");
                    $row_book_ktb = mysqli_fetch_array($query_book_ktb);
                    $query_mentor = mysqli_query($con1, "SELECT * FROM mentor WHERE id=" . $row_book_ktb['id_mentor'] . "");
                    $row_mentor = mysqli_fetch_array($query_mentor);
                    if ($row_book_ktb['hari'] == 1) {
                        $hari = "Senin";
                    } else if ($row_book_ktb['hari'] == 2) {
                        $hari = "Selasa";
                    } else if ($row_book_ktb['hari'] == 3) {
                        $hari = "Rabu";
                    } else if ($row_book_ktb['hari'] == 4) {
                        $hari = "Kamis";
                    } else if ($row_book_ktb['hari'] == 5) {
                        $hari = "Jumat";
                    } else if ($row_book_ktb['hari'] == 6) {
                        $hari = "Sabtu";
                    } else if ($row_book_ktb['hari'] == 7) {
                        $hari = "Minggu";
                    }
                    echo "
                    <input type='hidden' id='id_jadwal_ktb' name='id_jadwal_ktb' value='" . $row_book_ktb['id'] . "'>
                    Hari: " . $hari . "<br>
                    Waktu: " . $row_book_ktb['waktu'] . "<br><br>
                    <input type='submit' value='Daftar Jadwal Ini' class='btn btn-warning del' > ";
                if ($kodejurusan != 'g'){
                    echo " <a href='daftar_ktb.php' class='btn btn-primary'>Lihat Jadwal Lain</a>";
                }
                echo "</div></form>";
                }
                echo "</div>";
            } else {
                echo "<div class='alert alert-warning'><strong>Yuk daftar KTB!</strong><br>".
            "<a type='button' class='btn btn-default isibiodata' href='daftar_ktb.php'>Daftar KTB</a></div>";
            }
        } else {
            $query_ktb = mysqli_query($con1, "SELECT * FROM jadwal WHERE id=" . $jadwal_ktb);
            $row_ktb = mysqli_fetch_array($query_ktb);

            if ($row_ktb['hari'] == 1) {
                $hari = "Senin";
            } else if ($row_ktb['hari'] == 2) {
                $hari = "Selasa";
            } else if ($row_ktb['hari'] == 3) {
                $hari = "Rabu";
            } else if ($row_ktb['hari'] == 4) {
                $hari = "Kamis";
            } else if ($row_ktb['hari'] == 5) {
                $hari = "Jumat";
            } else if ($row_ktb['hari'] == 6) {
                $hari = "Sabtu";
            } else if ($row_ktb['hari'] == 7) {
                $hari = "Minggu";
            }

            echo "
        <div class='alert alert-warning'>
        <strong>Jadwal KTB Anda<br>
        Hari: " . $hari . " <i class='fas fa-check-square'></i> <br>
        Waktu: " . $row_ktb['waktu'] . " <i class='fas fa-check-square'></i> <br>
        Status: Confirmed <i class='fas fa-check-square'></i> <br>
        </div>";
        }
    }
    ?>
    <div class='alert alert-warning bawah'>
        <strong>Castor yang terkasih, yuk add OA TPS agar mesra koordinasi kita ke depan!<br>
            <a href="https://line.me/R/ti/p/@szg5752d">Add Official Account</a>
        </strong><br><br>
        <img src="images/OA TPS.jpg" height="150px" height="150px">
        <div class="col-md-12">
            
        </div>
    </div>
</div>
</body>

<?php
include "footer.php";
?>