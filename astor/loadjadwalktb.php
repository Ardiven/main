<?php 
include "connect.php";
$_SESSION['jenis'] = 'mentorgrace';
$_SESSION['username'] = 'ardiven.lentera@gmail.com';
$_SESSION['idmentor'] = 5005;
$_SESSION['tipe_ktb'] = 1;

$query = mysqli_query($con,"SELECT * FROM jadwal WHERE id_mentor=".$_SESSION['idmentor']." AND tipe_ktb=".$_SESSION['tipe_ktb'].""); 



echo'<br><table id="myTable" class="table" width="100%">
<thead>
<th hidden>ID</th>
<th>Hari</th>
<th>Waktu</th>
<th>Tipe</th>
<th>Gender</th>
<th>Request Ruang Rutin</th>
<th>Remove</th>
</thead>';

while($row = mysqli_fetch_assoc($query))
{
	if($row['hari']==1)
	{
		$hari = "Senin";
	}
	else if($row['hari']==2)
	{
		$hari = "Selasa";
	}
	else if($row['hari']==3)
	{
		$hari = "Rabu";
	}
	else if($row['hari']==4)
	{
		$hari = "Kamis";
	}
	else if($row['hari']==5)
	{
		$hari = "Jumat";
	} 
	else if($row['hari']==6)
	{
		$hari = "Sabtu";
	}
	else if($row['hari']==7)
	{
		$hari = "Minggu";
	}

	if($row['filter_gender']==0)
	{
		$gender = "Semua gender";
	}
	else if($row['filter_gender']==1)
	{
		$gender = "Laki-laki saja";
	}
	else if($row['filter_gender']==2)
	{
		$gender = "Perempuan saja";
	}

	if($row['tipe_ktb']==1)
	{
		$tipe = "LE Grace";
	}
	else if($row['tipe_ktb']==2)
	{
		$tipe = "LE Life";
	}

	if($row['request_ruang']==1)
	{
		$request_ruangan = "Ya";
	}
	else if($row['request_ruang']==0)
	{
		$request_ruangan = "Tidak";
	}
	echo'
	<tr>
	<td hidden>'.$row['id'].'</td>
	<td>'.$hari.'</td>
	<td>'.$row['waktu'].'</td>
	<td>'.$tipe.'</td>
	<td>'.$gender.'</td>
	<td>'.$request_ruangan.'</td>	
	<td>
		
		<input type="button" id="delete" value="Remove" class="btn btn-danger del" >
		<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel"><strong>Edit Jadwal KTB</strong></h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">X</span>
						</button>
					</div>
					<div class="modal-body">
						<input type="hidden" value="'.$row['id'].'">
						<label for="type" class="font-weight-bold text-black">Hari</label>
						<div class="field-icon-wrap">
							<div class="icon"><span class="ion-ios-arrow-down"></span></div>
							<select name="hari" id="hari" class="form-control" required>
								<option '; 
									if($row['hari'] == 1) echo 'selected '; 
									echo ' value="1">Senin</option>
								<option '; 
									if($row['hari'] == 2) echo 'selected '; 
									echo ' value="2">Selasa</option>
								<option '; 
									if($row['hari'] == 3) echo 'selected '; 
									echo ' value="3">Rabu</option>
								<option '; 
									if($row['hari'] == 4) echo 'selected '; 
									echo ' value="4">Kamis</option>
								<option '; 
									if($row['hari'] == 5) echo 'selected '; 
									echo ' value="5">Jumat</option>
								<option '; 
									if($row['hari'] == 6) echo 'selected '; 
									echo ' value="6">Sabtu</option>
								<option '; 
									if($row['hari'] == 7) echo 'selected '; 
									echo ' value="7">Minggu</option>
							</select>
						</div>
					</div>
				</div>
			</div>
		</div>
	</td>
	</tr>
	';
	// <td><input type="button" class="btn btn-primary" id="edit" value="Edit"></td>
}
echo '</table>';

// <input type="button" id="edit" value="Edit" class="btn btn-info edit" data-toggle="modal" data-target="#exampleModal"> &nbsp;