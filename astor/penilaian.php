<?php 
include "connect.php";

if($_SESSION['isi_bio']==0)
{
	header("location: index.php");
}

if($_SESSION['username']!="m22416035" && $_SESSION['username']!="c14170104" && $_SESSION['username']!="d11170383" && $_SESSION['username']!="m22416018")
{
	header("location: index.php");
}

if (!isset($_SESSION['username'])) {	
	header("location:../../login.php");		
}
else if ($_SESSION['jenis'] != "astor") {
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
table, th, td {
	border: 1px solid black;
	border-collapse: collapse;
}
tr{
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
input[type=time]::-webkit-inner-spin-button {
}

.submit{
	text-align: center;
	margin-top: 10px;
}

.footer{
	margin-top: 20px;
	padding-bottom: 20px;
	text-align: center;
}

</style>
<div class="container">
	<h1>Penilaian EEG</h1>
	<section class="section contact-section" id="next">
		<form>
			<div class="row">
				<div class="col-md-12" data-aos="fade-up" data-aos-delay="100">
					<div id="result">
					</div>
				</div>
			</div>
		</form>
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

<script>
	$(document).ready(function(){
		load_data();

		// $("#result").on('click', '#edit', function(){
		// 	var currentRow=$(this).closest("tr");
		// 	var id=currentRow.find("td:eq(0)").text();
		// 	var nama=currentRow.find("td:eq(1)").text();
		// 	$("#id").val(id);
		// 	$("#nama").val(nama);
		// });

		$("#result").on('click', '#submit', function(){
			var table = document.getElementById('myTable');
			var jumlah = $('#myTable').find("tr:eq(1)").find("td:eq(4)").html();
			var suksessemua = true;
			// alert(jumlah);
			for (var i = 1; i <= jumlah; i++) {
				var nrp = $('#myTable').find("tr:eq("+i+")").find("td:eq(2) ").html();
				var nilai = $('#myTable').find("tr:eq("+i+")").find("td:eq(3) input[type='number']").val();
				if(nilai!="" && nilai>=0 && nilai <= 100){
					$.ajax({
						url : "ajax_input_nilai.php",
						type : "POST",
						data:{
							nrp: nrp,
							nilai: nilai,
						},
						success : function(result){
							show_data();
						},
						error: function(xhr, status, error) {
							suksessemua = false;
						}
					})
				}
			}
			if(suksessemua){
				alert("Berhasil update nilai");	
				show_data();
			}
		});

		function show_data(){
			// alert("load bung");
			$.ajax({
				url : "load_anggota_ee.php",
				type : "POST",
				success : function(result){
					$("#result").html(result);
					$('#myTable').DataTable().destroy();
					$('#myTable').dataTable( {
						"aaSorting": [[0, "asc"]],
						"scrollX": true,
						"pageLength": 25,
						"lengthChange": false,
						"pagingType": "simple",
						"bPaginate": false,
						'columnDefs': [ {
							'targets': [0], /* column index */
							'orderable': false, /* true or false */
							"width": "10%", "targets": 2,
						}]
					});
				}
			});
		}


		function load_data(){
			// alert("load bung");
			$.ajax({
				url : "load_anggota_ee.php",
				type : "POST",
				success : function(result){
					$("#result").append(result);
					$('#myTable').dataTable( {
						"aaSorting": [[0, "asc"]],
						"scrollX": true,
						"pageLength": 25,
						"lengthChange": false,
						"pagingType": "simple",
						"bPaginate": false,
						'columnDefs': [ {
							'targets': [0], /* column index */
							'orderable': false, /* true or false */
							"width": "10%", "targets": 2,
						}]
					});
				}
			});
		}

		
	});
</script>