<?php
include "connect.php";

if ($_SESSION['isi_bio'] == 0) {
    header("location: index.php");
}

if (!isset($_SESSION['username'])) {
    header("location:../../login.php");
} else if ($_SESSION['jenis'] != "astor") {
    header("location:../../login.php?illegal=0");
}

// $query = mysqli_query($con,"SELECT count(*) as x FROM jadwal WHERE nrp=".$_SESSION['nrp'].""); 
// $row = mysqli_fetch_assoc($query);

// if($row['x']==0){
// 	header("location:jadwalktb.php");	
// }
include "header.php";

?>
<!-- <script src="js/jquery.js"></script> -->
<!-- <script src="js/bootstrap.js"></script> -->

<style>
    * {
        background-image: url(background/green.png);
    }

    body {
        font-size: 18px;
    }

    .background {
        background-image: url(background/green.png);
    }

    h1 {
        font-weight: bold;
    }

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
input[type=time]::-webkit-inner-spin-button {
} */

    .footer {
        margin-top: 20px;
        padding-bottom: 20px;
        text-align: center;
    }
</style>
<div class="container">
    <h1>Daftar KTB</h1>
    <section class="section contact-section" id="next">
        <div class="row">
            <div class="col-md-12" data-aos="fade-up" data-aos-delay="100">
                <div id="result">
                </div>
            </div>
        </div>
    </section>

    <div class="footer">
        Created by WebDev - Tim Petra Sinergi
    </div>
    <?php
    // include "footer.php";
    ?>

    <!-- <form action="jadwalktb.php" method="POST">
	<div class="row">
		<div class="col-md-12 form-group">
			<input type="hidden" name="pass" value="1">
			<button type="submit" value="Submit" id="save" class="btn btn-primary submit">Tambah Jadwal KTB</button>
		</div>
	</div>
</div>
</form> -->
    <div class="background">
        <script>
            $(document).ready(function() {
                load_data();

                // $("#result").on('click', '#edit', function(){
                // 	var currentRow=$(this).closest("tr");
                // 	var id=currentRow.find("td:eq(0)").text();
                // 	var nama=currentRow.find("td:eq(1)").text();
                // 	$("#id").val(id);
                // 	$("#nama").val(nama);
                // });

                $("#result").on('click', '#daftar', function() {
                    var currentRow = $(this).closest("tr");
                    var id_jadwal_ktb = currentRow.find("td:eq(0)").text();
                    var hari = currentRow.find("td:eq(1)").text();
                    var waktu = currentRow.find("td:eq(2)").text();
                    if (confirm("Konfirmasi daftar KTB Hari " + hari + ", Jam " + waktu)) {
                        $.ajax({
                            url: "ajax_daftar_ktb.php",
                            type: "POST",
                            data: {
                                id_jadwal_ktb: id_jadwal_ktb,
                            },
                            success: function(result) {
                                alert("Berhasil daftar KTB");
                                show_data();
                                window.location.replace("index.php");
                            }
                        })
                    }
                });

                function show_data() {
                    // alert("load bung");
                    $.ajax({
                        url: "dummyProses.php",
                        type: "POST",
                        success: function(result) {
                            $("#result").html(result);
                            $('#myTable').DataTable().destroy();
                            $('#myTable').dataTable({
                                "aaSorting": [
                                    [6, "asc"]
                                ],
                                "scrollX": true,
                                'columnDefs': [{
                                    'targets': [0],
                                    /* column index */
                                    'orderable': false,
                                    /* true or false */
                                    "width": "10%",
                                    "targets": 3,
                                }]
                            });
                        }
                    });
                }


                function load_data() {
                    // alert("load bung");
                    $.ajax({
                        url: "dummyProses.php",
                        type: "POST",
                        success: function(result) {
                            $("#result").append(result);
                            $('#myTable').dataTable({
                                "aaSorting": [
                                    [10, "asc"]
                                ],
                                dom: 'Bfrtip',
                                buttons: [
                                    'copy', 'csv', 'excel', 'pdf', 'print'
                                ],
                                "scrollX": true,
                                'columnDefs': [{
                                    'targets': [0],
                                    /* column index */
                                    'orderable': false,
                                    /* true or false */
                                    "width": "10%",
                                    "targets": 3,
                                }]
                            });
                        }
                    });
                }


            });
        </script>
    </div>