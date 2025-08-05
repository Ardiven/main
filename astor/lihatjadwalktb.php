<?php
include "connect.php";

if (!isset($_SESSION['username'])) {
    header("location:../../login.php");
} else if ($_SESSION['jenis'] != "astor") {
    header("location:../../login.php?illegal=0");
}

$query = mysqli_query($con, "SELECT count(*) as x FROM jadwal WHERE id_mentor=" . $_SESSION['idmentor'] . " AND tipe_ktb=" . $_SESSION['tipe_ktb'] . "");
$row = mysqli_fetch_assoc($query);

if ($row['x'] == 0) {
    header("location:jadwalktb.php");
}
include "header.php";

?>
<!-- <script src="js/jquery.js"></script> -->
<script src="js/bootstrap.js"></script>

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

    /* Up/Down arrows for incrementing/decrementing the value */
    input[type=time]::-webkit-inner-spin-button {}
</style>
<div class="container">
    <h1>Lihat Jadwal KTB Anda</h1>
    <section class="section contact-section" id="next">
        <div class="row">
            <div class="col-md-12" data-aos="fade-up" data-aos-delay="100">
                <div id="result">
                </div>
            </div>
        </div>
    </section>

    <form action="jadwalktb.php" method="POST">
        <div class="row">
            <div class="col-md-12 form-group">
                <input type="hidden" name="pass" value="1">
                <button type="submit" value="Submit" id="save" class="btn btn-primary submit">Tambah Jadwal KTB</button>
            </div>
        </div>
    </form>

</div>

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

        $("#result").on('click', '#delete', function() {
            var currentRow = $(this).closest("tr");
            var id = currentRow.find("td:eq(0)").text();
            $.ajax({
                url: "delete_jadwal_ktb.php",
                type: "POST",
                data: {
                    id: id,
                },
                success: function(result) {
                    alert("Data berhasil dihapus");
                    show_data();
                }
            })

        });

        function show_data() {
            // alert("load bung");
            $.ajax({
                url: "load_jadwal_ktb.php",
                type: "POST",
                success: function(result) {
                    $("#result").html(result);
                    $('#myTable').DataTable().destroy();
                    $('#myTable').DataTable();
                }
            });
        }


        function load_data() {
            // alert("load bung");
            $.ajax({
                url: "load_jadwal_ktb.php",
                type: "POST",
                success: function(result) {
                    $("#result").append(result);
                    $('#myTable').dataTable({
                        "scrollX": true,
                        'columnDefs': [{
                            'targets': [0],
                            /* column index */
                            'orderable': false,
                            /* true or false */
                        }]
                    });
                }
            });
        }
// 
    //     alert("SAVE");
    //     $("#saves").click(function(){
    //     	var id= $("#id").val();
    //     	var nama= $("#nama").val();
    //     	$.ajax({
    //     		url : "save_admin.php",
    //     		type : "POST",
    //     		data:{
    //     			id:id,
    //     			nama: nama,
    //     			spesialis: spesialis
    //     		},
    //     		success : function(result){
    //     			$("#id").val("");
    //     			$("#result").html(result);
    //     			load_data();
    //     			$("#nama").val("");
    //     		}
    //     	})
    //     });

    //     $("#update").click(function(){
    //     	var id= $("#id").val();
    //     	var nama= $("#nama").val();
    //     	$.ajax({
    //     		url : "update_admin.php",
    //     		type : "POST",
    //     		data:{
    //     			id: id,
    //     			nama: nama
    //     		},
    //     		success : function(result){
    //     			$("#result").html(result);
    //     			load_data();
    //     			$("#nama").val("");
    //     			$("#id").val("");
    //     		}
    //     	})
    //     });

    // });
// 
</script>