<?php
include "connect.php";
if (!isset($_SESSION['username'])) {
	header("location:../../login.php");
} else if ($_SESSION['jenis'] != "astor") {
	header("location:../../login.php?illegal=0");
}

$query_bio = mysqli_query($con, "select nama,isi_biodata,id,handphone,line,tanggal_lahir from astor where nrp='" . $_SESSION['username'] . "'");

$rows = mysqli_fetch_array($query_bio);
$bio = $rows[1];

if ($bio == 0) {
	echo '<script>alert("Silakan mengisi biodata anda sesuai dengan kenyataan")</script>';
}

include "header.php";
$uname = $_SESSION['username'];
$row = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM astor WHERE nrp='$uname'"));
$query_jurusan = mysqli_query($con, "SELECT * FROM jurusan");

?>
<script src="js/jquery.js"></script>
<script src="js/bootstrap.js"></script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Titillium+Web&display=swap" rel="stylesheet">
<style>
	body {
		font-family: 'Titillium Web', sans-serif;
		background-image: url(background/green.png);
	}
	text {
		color: cyan;
	}
	h1 {
		font-weight: bold;
	}
	.submit {
		position: absolute;
		left: 45%;
	}
	.datadiri {}
</style>
<div class="container datadiri">
	<h1>Data Diri</h1>
	<section class="section contact-section" id="next">
		<div class="row">
			<div class="col-md-12" data-aos="fade-up" data-aos-delay="100">

				<form action="#" method="post" class="bg-white p-md-5 p-4 mb-5 border">
					<div class="row">
						<div class="col-md-6 form-group">
							<label class="text-black font-weight-bold" for="nama">Nama Lengkap *</label>
							<input type="text" id="nama" class="form-control " value="<?= $row['nama']; ?>" required />
						</div>
						<div class="col-md-6 form-group">
							<label class="text-black font-weight-bold" for="nrp">NRP *</label>
							<input readonly type="text" id="nrp" class="form-control " value="<?= $row['nrp']; ?>" required />
						</div>
					</div>

					<div class="row">
						<div class="col-md-6 form-group">
							<label class="text-black font-weight-bold" for="jurusan">Program Studi *</label>
							<select required name="jurusan" id="jurusan" class="form-control">
								<?php if (is_null($row['jurusan'])) {
									while ($row_jurusan = mysqli_fetch_assoc($query_jurusan)) {
										echo '<option value="' . $row_jurusan['nama'] . '">' . $row_jurusan['nama'] . '</option>';
									}
								} else {
									while ($row_jurusan = mysqli_fetch_assoc($query_jurusan)) {
										if ($row_jurusan['nama'] == $row['jurusan']) {
											echo '<option selected value="' . $row_jurusan['nama'] . '">' . $row_jurusan['nama'] . '</option>';
										} else {
											echo '<option value="' . $row_jurusan['nama'] . '">' . $row_jurusan['nama'] . '</option>';
										}
									}
								} ?>

							</select>
						</div>
						<div class="col-md-6 form-group">
							<label class="text-black font-weight-bold" for="ipk">IPK * ( Contoh : 3.85 )</label>
							<input type="text" id="ipk" class="form-control " value="<?= $row['ipk']; ?>" required />
						</div>
						
					</div>
				<div class="row">
						<div class="col-md-6 form-group">
							<label for="type" class="font-weight-bold text-black">Gender *</label>
							<div class="field-icon-wrap">
								<div class="icon"><span class="ion-ios-arrow-down"></span></div>
								<select required name="gender" id="gender" class="form-control">
									<?php
									if ($row['jenis_kelamin']) {
										if ($row['jenis_kelamin'] == 'L') {
											echo '
												<option value="L" selected>Laki-laki</option>
												<option value="P">Perempuan</option>
												';
										} else {
											echo '
												<option value="L">Laki-laki</option>
												<option value="P" selected>Perempuan</option>
												';
										}
									} else echo '
											<option hidden value="">Select</option>
										<option value="L">Laki-laki</option>
										<option value="P">Perempuan</option>
										';

									?>

								</select>
							</div>
						</div>
						<div class="col-md-6 form-group">
							<label class="text-black font-weight-bold" for="check_in">Tanggal Lahir *</label>
							<input type="date" id="tgllahir" class="form-control" value="<?= $row['tanggal_lahir']; ?>" required />
						</div>
					</div>
					<div class="row">
					    <div class="col-md-6 form-group">
							<label class="text-black font-weight-bold" for="idline">ID Line *</label>
							<input type="text" id="idline" class="form-control " value="<?= $row['line']; ?>" required />
						</div>
						<div class="col-md-6 form-group">
							<label class="text-black font-weight-bold" for="email">Email Aktif di HP *</label>
							<input type="email" id="email" class="form-control " value="<?= $row['email']; ?>" required />
						</div>
					</div>

					<div class="row">
					    
						<div class="col-md-6 form-group">
							<label class="text-black font-weight-bold" for="phone">Nomor Telepon *</label>
							<input type="text" id="phone" class="form-control " value="<?= $row['handphone']; ?>" required />
						</div>
						<div class="col-md-6 form-group">
							<label class="text-black font-weight-bold" for="hobi">Hobi *</label>
							<input type="text" id="hobi" class="form-control " value="<?= $row['hobi']; ?>" required />
						</div>
					</div>

					<div class="row">
						<div class="col-md-6 form-group">
							<label for="type" class="font-weight-bold text-black">Konsumsi *</label>
							<div class="field-icon-wrap">
								<div class="icon"><span class="ion-ios-arrow-down"></span></div>
								<select name="konsumsi" id="konsumsi" class="form-control" required>
									<?php
									if ($row['status_konsumsi']) {
										if ($row['status_konsumsi'] == 1) {
											echo '
												<option value="1" selected>Normal</option>
												<option value="2">Vegetarian</option>
												<option value="3">Vegan</option>
												';
										} else if ($row['status_konsumsi'] == 2) {
											echo '
												<option value="1">Normal</option>
												<option value="2" selected>Vegetarian</option>
												<option value="3">Vegan</option>
												';
										} else {
											echo '
												<option value="1">Normal</option>
												<option value="2">Vegetarian</option>
												<option value="3" selected>Vegan</option>
												';
										}
									} else echo '
											<option value="1">Normal</option>
										<option value="2">Vegetarian</option>
										<option value="3">Vegan</option>
										';

									?>


								</select>
							</div>
						</div>
						<div class="col-md-6 form-group">
							<label class="text-black font-weight-bold" for="alergi">Alergi *</label>
							<input type="text" id="alergi" class="form-control " value="<?= $row['alergi']; ?>" required />
						</div>
					</div>

					<div class="row">
						<div class="col-md-6 form-group">
							<label class="text-black font-weight-bold" for="organisasi">Kepengurusan LK/Organisasi</label>
							<input type="text" id="organisasi" class="form-control " value="<?= $row['organisasi_lk']; ?>" />
						</div>
						<div class="col-md-6 form-group">
							<label class="text-black font-weight-bold" for="posisi">Posisi Dalam Kepengurusan</label>
							<input type="text" id="posisi" class="form-control " value="<?= $row['pos_organisasi_lk']; ?>" />
						</div>
					</div>

					<div class="row">
						<div class="col-md-12 form-group" style="padding-bottom: 40px;">
    					    <p style="color:red;">* wajib diisi</p>
							<button type="submit" value="Submit" id="save" class="btn btn-primary submit">Submit</button>
						</div>
					</div>
				</form>
				<div class='alert alert-warning'>
					Last update <span id="lastupdate" style="font-weight: bold;">
						<?php
						if ($row['isi_biodata'] == 1) {
							echo $row['last_update_bio'];
						} else {
							echo "-";
						}
						?>

					</span>
				</div>
			</div>
		</div>
</div>

<script>
	$(document).ready(function() {
		// alert("READYYY");
		$("#save").click(function(e) {
			var conf = confirm('Apakah kamu yakin? Pastikan jurusan dan lain-lain sudah benar.');
			if (conf) {
				var valid = this.form.checkValidity(); // for demonstration purposes only, will always b "true" here, in this case, since HTML5 validation will block this "click" event if form invalid (i.e. if "required" field "foo" is empty)
				if (valid) {
					event.preventDefault(); // stops the "normal" <form> request, so we can post using ajax instead, below
					var nama = $('#nama').val();
					var handphone = $('#phone').val();
					var idline = $('#idline').val();
					var nrp = $('#nrp').val();
					var gender = $('#gender').val();
					var hobi = $('#hobi').val();
					var organisasi = $('#organisasi').val();
					var email = $('#email').val();
					var posisi = $('#posisi').val();
					var tgllahir = $('#tgllahir').val();
					var konsumsi = $('#konsumsi').val();
					var alergi = $('#alergi').val();
					var jurusan = $('#jurusan').val();
					var ipk = $('#ipk').val();
					$.ajax({
						url: 'update_profile.php',
						method: 'POST',
						data: {
							nama: nama,
							handphone: handphone,
							idline: idline,
							nrp: nrp,
							jurusan: jurusan,
							gender: gender,
							hobi: hobi,
							email: email,
							organisasi: organisasi,
							posisi: posisi,
							tgllahir: tgllahir,
							alergi: alergi,
							konsumsi: konsumsi,
							ipk: ipk,
						},
						success: function(data) {
							alert(data.a);

							// alert(data.a);
							$('#lastupdate').text(data.b);
							window.location.replace("index.php");
							// $('#phone').val('');
							// $('#email').val('');
						}
					});
				}
			}
		});
	});
</script>