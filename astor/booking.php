<?php
include "connect.php";

$query_bio = mysqli_query($con, "select nama,status_mentor,ganti_pass,isi_biodata,id from mentor where email='" . $_SESSION['username'] . "'");

$rows = mysqli_fetch_array($query_bio);
$bio = $rows[3];

if ($bio == 0) {
    header("location:profile.php");
}


include "header.php";

$query = mysqli_query($con, "SELECT * FROM jadwal WHERE id_mentor=" . $_SESSION['idmentor'] . " AND tipe_ktb=" . $_SESSION['tipe_ktb'] . "");


?>
<!-- <script src="js/jquery.js"></script> -->
<!-- <script src="js/bootstrap.js"></script> -->

<style>
    table,
    th,
    td {
        border: 1px solid black;
        border-collapse: collapse;
    }

    tr {
        text-align: center;
    }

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

    /* Up/Down arrows for incrementing/decrementing the value
    input[type=time]::-webkit-inner-spin-button {} */

    .margin {
        margin-bottom: 10px;

    }
</style>
<div class="container">
    <h1>Booking Astor</h1>
    <button type="button" class="btn btn-primary margin" data-toggle="modal" data-target="#exampleModal">
        Info tentang Booking Astor
    </button>
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Info tentang Booking Astor</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <b>[Disarankan untuk janjian dengan Astor yang hendak dibooking terlebih dahulu.</b><br>
                    Berikut informasi terkait Booking Astor:
                    <ol>
                        <li>Slot semua KTB di set untuk 7 orang (tidak bisa kurang/lebih). Namun bila anak-anak astor lama yang ingin tetap KTB dengan mentornya lebih dari 7 orang, mentor bisa menggunakan fitur booking Astor melebihi kapasitas maksimal 7 orang dan akan diterima di KTB jika dikonfirmasi Astor. Namun bila astor menolak booking dari mentor, slot yang lebih dari 7 itu akan hilang dan astor tidak bisa meminta untuk bergabung kembali.</li>
                        <li>Astor yang di-booking bisa bypass Request dari Mentor.</li>
                        <li>Jika ada Astor yang di-booking maka ada slot KTB yang di-reserve dan hanya bisa diisi oleh Astor yang di-booking. Saat Astor hendak mendaftar KTB, Astor bisa melihat namanya di-booking oleh anda. Namun selama periode pendaftaran KTB Astor (9-15 Agustus 2019), Astor harus tetap harus login untuk mendaftar dan Astor juga bebas memutuskan untuk mendaftar / berpindah ke KTB manapun.</li>
                        <li>Jika Astor memilih jadwal KTB lain maka slot KTB-nya bisa diisi oleh Astor lainnya yang memenuhi Request dari Mentor]</li>
                    </ol>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 form-group">
            <label for="type" class="font-weight-bold text-black">Jadwal</label>

            <div class="field-icon-wrap">
                <div class="icon"><span class="ion-ios-arrow-down"></span></div>
                <select required name="jadwal" id="jadwal" class="form-control">
                    <?php
                    while ($row = mysqli_fetch_assoc($query)) {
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

                        if ($row['gender'] == 0) {
                            $gender = "Semua gender";
                        } else if ($row['gender'] == 1) {
                            $gender = "Laki-laki saja";
                        } else if ($row['gender'] == 2) {
                            $gender = "Perempuan saja";
                        }

                        if ($row['tipe_ktb'] == 1) {
                            $tipe = "EE Grace";
                        } else if ($row['tipe_ktb'] == 2) {
                            $tipe = "EE Life";
                        }

                        echo '
						<option  value="' . $row['id'] . '" selected>' . $hari . ' - ' . $row['waktu'] . '</option>
						';
                    }

                    ?>

                </select>
            </div>
        </div>
    </div>

    <section class="section contact-section" id="next">
        <div class="row">
            <div class="col-md-12" data-aos="fade-up" data-aos-delay="100">
                <div id="result">
                </div>
            </div>
        </div>
    </section>
</div>


<script>
    $(document).ready(function() {
        load_data();

        // $('#exampleModal').on('shown.bs.modal', function () {
        // 	$('#myInput').trigger('focus')
        // })
        // $("#result").on('click', '#book', function(){
        // 	var currentRow=$(this).closest("tr");
        // 	var id=currentRow.find("td:eq(0)").text();
        // 	var nama=currentRow.find("td:eq(1)").text();
        // 	$("#id").val(id);
        // 	$("#nama").val(nama);
        // });
        $("#jadwal").on('change', function() {
            load_data();
        });

        $("#result").on('click', '#book', function() {
            var currentRow = $(this).closest("tr");
            var id = currentRow.find("td:eq(0)").text();
            var nama = currentRow.find("td:eq(2)").text();
            var id_jadwal = $('#jadwal').val();
            if (confirm("Konfirmasi booking astor atas nama " + nama)) {
                $.ajax({
                    url: "book_astor.php",
                    type: "POST",
                    data: {
                        id: id,
                        id_jadwal: id_jadwal,
                        nama: nama,
                    },
                    success: function(result) {
                        alert(result);
                        load_data();
                    }
                })
            } else {

            }
        });

        $("#result").on('click', '#remove', function() {
            var currentRow = $(this).closest("tr");
            var id = currentRow.find("td:eq(0)").text();
            var nama = currentRow.find("td:eq(2)").text();
            var id_jadwal = $('#jadwal').val();
            if (confirm("Konfirmasi remove booking astor atas nama " + nama)) {
                $.ajax({
                    url: "remove_book_astor.php",
                    type: "POST",
                    data: {
                        id: id,
                        id_jadwal: id_jadwal,
                        nama: nama,
                    },
                    success: function(result) {
                        alert(result);
                        load_data();
                    }
                })
            } else {

            }
        });

        // function show_data(){
        // 	// alert("load bung");
        // 	var id_jadwal=$('#jadwal').val();
        // 	$.ajax({
        // 		url : "load_astor.php",
        // 		type : "POST",
        // 		data:{
        // 				id_jadwal: id_jadwal,
        // 			},
        // 		success : function(result){
        // 			$("#result").html(result);
        // 			$('#myTable').DataTable().destroy();
        // 			$('#myTable').DataTable({
        // 				"scrollX": true,
        // 				dom: 'Bfrtip',
        // 				buttons: [
        // 		      // 'copy', 'csv', 'excel', 'pdf', 'print'
        // 		      ]
        // 		  });
        // 		}
        // 	});
        // }

        function load_data() {
            // alert("load bung");
            var id_jadwal = $('#jadwal').val();
            $.ajax({
                url: "load_astor.php",
                type: "POST",
                data: {
                    id_jadwal: id_jadwal,
                },
                success: function(result) {
                    $("#result").html(result);
                    $('#myTable').DataTable().destroy();
                    $('#myTable').DataTable({
                        "scrollX": true,
                        dom: 'Bfrtip',
                        buttons: [
                            // 'copy', 'csv', 'excel', 'pdf', 'print'
                        ]
                    });
                }
            });
        }

        //alert("SAVE");
        // $("#saves").click(function(){
        // 	var id= $("#id").val();
        // 	var nama= $("#nama").val();
        // 	$.ajax({
        // 		url : "save_admin.php",
        // 		type : "POST",
        // 		data:{
        // 			id:id,
        // 			nama: nama,
        // 			spesialis: spesialis
        // 		},
        // 		success : function(result){
        // 			$("#id").val("");
        // 			$("#result").html(result);
        // 			load_data();
        // 			$("#nama").val("");
        // 		}
        // 	})
        // });

        // $("#update").click(function(){
        // 	var id= $("#id").val();
        // 	var nama= $("#nama").val();
        // 	$.ajax({
        // 		url : "update_admin.php",
        // 		type : "POST",
        // 		data:{
        // 			id: id,
        // 			nama: nama
        // 		},
        // 		success : function(result){
        // 			$("#result").html(result);
        // 			load_data();
        // 			$("#nama").val("");
        // 			$("#id").val("");
        // 		}
        // 	})
        // });

    });
</script>