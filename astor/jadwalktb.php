<?php
include "connect.php";

if (!isset($_SESSION['username'])) {
    header("location:../../login.php");
} else if ($_SESSION['jenis'] != "astor") {
    header("location:../../login.php?illegal=0");
}

//  
// $query = mysqli_query($con,"SELECT count(*) as x FROM jadwal WHERE id_mentor=".$_SESSION['idmentor']." AND tipe_ktb=".$_SESSION['tipe_ktb'].""); 
// $row = mysqli_fetch_assoc($query);

// if($_POST['pass']==1){

// }
// else{
// 	if($row['x']>=1){
// 		header("location:lihatjadwalktb.php");	
// 	}
// }
// 

$query_bio = mysqli_query($con, "select nama,isi_biodata,id,handphone,line,tanggal_lahir from astor where nrp='" . $_SESSION['username'] . "'");

$rows = mysqli_fetch_array($query_bio);
$nama = $row[0];
$bio = $row[1];
$idastor = $row[2];
$handphone = $row[3];
$line = $row[4];
$tanggal_lahir = $row[5];

if ($bio == 0) {
    header("location:profile.php");
}


include "header.php";

?>
<script src="js/jquery.js"></script>
<script src="js/bootstrap.js"></script>

<style>
    input[type=time] {
        border: none;
        color: #2a2c2d;
        font-size: 14px;
        font-family: helvetica;
        width: 200px;
    }

    /* Wrapper around the hour, minute, second, and am/pm fields as well as 
the up and down buttons and the 'X' button */
    input[type=time]::-webkit-datetime-edit-fields-wrapper {
        display: flex;
    }

    /* The space between the fields - between hour and minute, the minute and 
second, second and am/pm */
    input[type=time]::-webkit-datetime-edit-text {
        padding: 0px 4px;
        line-height: 2px;
    }

    /* The naming convention for the hour, minute, second, and am/pm field is
`-webkit-datetime-edit-{field}-field` */

    /* Hour */
    input[type=time]::-webkit-datetime-edit-hour-field {
        /*background-color: #F58634;*/
        border-style: solid;
        border-width: 0.5px;
        border-color: grey;
        border-radius: 0%;
        padding: 0px 13px;
    }

    /* Minute */
    input[type=time]::-webkit-datetime-edit-minute-field {
        border-style: solid;
        border-width: 0.5px;
        border-color: grey;
        border-radius: 0%;
        padding: 0px 13px;
    }

    /* AM/PM */
    input[type=time]::-webkit-datetime-edit-ampm-field {
        border-style: solid;
        border-width: 0.5px;
        border-color: grey;
        border-radius: 0%;
        padding: 0px 13px;
    }

    /* 'X' button for resetting/clearing time */
    input[type=time]::-webkit-clear-button {
        display: none;
    }

    /* Up/Down arrows for incrementing/decrementing the value */
    /* input[type=time]::-webkit-inner-spin-button {} */

    .small {
        margin-top: 10px;
    }

    #save {
        margin-top: 10px;
    }
</style>

</style>
<div class="container">
    <h1>Jadwal KTB Anda</h1>
    <section class="section contact-section" id="next">
        <div class="row">
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                <form action="#" method="post" class="bg-white p-md-5 p-4 mb-5 border">

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="type" class="font-weight-bold text-black">Hari</label>
                            <div class="field-icon-wrap">
                                <div class="icon"><span class="ion-ios-arrow-down"></span></div>
                                <select name="hari" id="hari" class="form-control" required>
                                    <option value="1">Senin</option>
                                    <option value="2">Selasa</option>
                                    <option value="3">Rabu</option>
                                    <option value="4">Kamis</option>
                                    <option value="5">Jumat</option>
                                    <option value="6">Sabtu</option>
                                    <option value="7">Minggu</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <div class="field-icon-wrap">
                                <label for="type" class="font-weight-bold text-black">Pilih waktu KTB:</label>
                                <div class="icon"><span class="ion-ios-arrow-down"></span></div>
                                <input type="time" name="time" id="time" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="type" class="font-weight-bold text-black">Gender</label>
                            <div class="field-icon-wrap">
                                <div class="icon"><span class="ion-ios-arrow-down"></span></div>
                                <select name="filter_gender" id="filter_gender" class="form-control" required>
                                    <option value="0">Semua gender</option>
                                    <option value="1">Laki-laki saja</option>
                                    <option value="2">Perempuan saja</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="text-black font-weight-bold" for="catatan">Request Ruang KTB Rutin</label><br>
                            <input type="radio" id="request_1" name="request_ruang" value="1"> Ya<br>
                            <input type="radio" id="request_2" name="request_ruang" value="0"> Tidak<br>
                        </div>
                    </div>

                    <button type="button" class="btn btn-success margin small" data-toggle="modal" data-target="#exampleModal">
                        Info Ruang KTB
                    </button>
                    <!-- Modal -->
                    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Info Ruang KTB</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <ol>
                                        <li>Jika Request Ruang KTB Rutin, maka ruangan akan dipinjamkan selama satu semester. Jika sewaktu-waktu ada pertemuan yang tidak memakai ruangan, Mentor harap menginformasikan H-1 hari KTB ke OA TPS untuk dicancel pembukaan ruangannya di hari itu.
                                        </li>
                                        <li>Jika tidak Request Ruang KTB Rutin, Mentor tetap bisa meminjam ruangan KTB untuk minggu-minggu tertentu dengan menginformasikan H-1 hari KTB ke OA TPS].</li>
                                    </ol>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 form-group">
                            <button type="submit" value="Submit" id="save" class="btn btn-primary submit">Submit</button>
                        </div>
                    </div>

                </form>
            </div>

            <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="row">
                    <div class="col-md-12">
                        <div class='alert alert-success'>
                            <b>Setelah 8 Agustus, jadwal tidak bisa diubah lagi. Disarankan tidak memilih jadwal KTB di hari dan jam Briefing EEG dan PASTOR.</b><br> Jika terjadi:<br>
                            <ol>
                                <li> Jadwal KTB bertabrakan dengan jadwal Briefing, pastikan Astor bisa menghadiri Briefing EEG di salah satu hari lainnya. Briefing diadakan dua kali per minggu.</li>
                                <li>Jadwal KTB bertabrakan dengan jadwal PASTOR, usahakanlah untuk ganti hari KTB khusus di minggu PASTOR diadakan.</li>
                                Berikut kami sertakan jadwal kegiatan Astor 2019, untuk antisipasi jadwal:<br>
                                <b>Briefing EEG :</b> Setiap Senin & Rabu (17.45-19.00)<br>
                                <b>Pastor :</b> Selasa, 3 September, Selasa 24 September, Jumat 18 Oktober, 2019 (17.00-19.30)<br>
                                <b>BW :</b> Jumat, 25 dan Sabtu, 26 Oktober 2019<br>
                                <b>EE 13 :</b> Jumat, 29 November 2019<br>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>


<script>
    $(document).ready(function() {
        // alert("READYYY");
        $("#request_2").prop("checked", true);
        $("#save").click(function(e) {
            var valid = this.form.checkValidity(); // for demonstration purposes only, will always b "true" here, in this case, since HTML5 validation will block this "click" event if form invalid (i.e. if "required" field "foo" is empty)
            if (valid) {
                event.preventDefault(); // stops the "normal" <form> request, so we can post using ajax instead, below
                var hari = $('#hari').val();
                var time = $('#time').val();
                var filter_gender = $('#filter_gender').val();
                var request_ruang = $("input[name='request_ruang']:checked").val();
                $.ajax({
                    url: 'add_jadwal_ktb.php',
                    method: 'POST',
                    data: {
                        hari: hari,
                        time: time,
                        filter_gender: filter_gender,
                        request_ruang: request_ruang,
                    },
                    success: function(data) {
                        alert(data);
                        window.location.replace("lihatjadwalktb.php");
                        // alert(data.a);
                        // $('#name').val('');
                        // $('#phone').val('');
                        // $('#email').val('');
                    }
                });
            }
        });
    });
</script>