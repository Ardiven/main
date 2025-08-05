<?php
require "../../connect.php";
//tambahan
header('Content-Type: application/json');

$output = "";
$qry = mysqli_query($con, "SELECT * FROM absen_eeg WHERE id_kelompok = " . $_POST['kelompok'] . " AND materi = " . $_POST['sesi']);
if (mysqli_num_rows($qry) == 0) {

	$i = 1;
	$query = mysqli_query($con, "SELECT * FROM maba WHERE id_kelompok = " . $_POST['kelompok'] . " ORDER BY nrp");
	while ($row = mysqli_fetch_assoc($query)) {
		$output .= '<tr class="">
		<td class ="text-xl text-center border-r border-l border-orange-300 px-4 py-4">' . $i++ . '</td>
		<td id="nama" class ="text-xl border-r border-l border-orange-300 px-4 py-4">' . $row["nama"] . '</td>
		<td id="nrp" class ="text-xl border-r border-l border-orange-300 px-4 py-4">' . $row["nrp"] . '</td>
		<td class ="text-xl border-r border-l border-orange-300 px-4 py-4">
		<div class="flex justify-center items-center">
			<div class="flex justify-center items-center bg-[#FCDD79] py-1 px-2 rounded w-fit">
				<select name="' . $row["nrp"] . '" class="form-control">
				<option value="Hadir">Hadir</option>
				<option value="Susulan">Susulan</option>
				<option value="Tidak Hadir">Tidak Hadir</option>
				<option value="Keluar">Keluar</option>
				</select>
			</div>
		</div>
		</td>
		
		</tr>';
	}
	$show = json_encode(array('a' => $output, 'b' => 'insert'));
	echo $show;
} else {
	$i = 1;
	$query = mysqli_query($con, "SELECT * FROM maba WHERE id_kelompok = " . $_POST['kelompok'] . " ORDER BY nrp");
	while ($row = mysqli_fetch_assoc($query)) {
		$absen = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM absen_eeg WHERE nrp_maba = '" . $row['nrp'] . "' AND materi = " . $_POST['sesi']));
		$output .= '<tr>
		<td class ="text-2xl text-center border-r border-l border-orange-300 px-4 py-4">' . $i++ . '</td>
		<td id="nama" class ="text-2xl border-r border-l border-orange-300 px-4 py-4">' . $row["nama"] . '</td>
		<td id="nrp" class ="text-2xl border-r border-l border-orange-300 px-4 py-4">' . $row["nrp"] . '</td>
		<td class ="text-2xl border-r border-l border-orange-300 px-4 py-4 text-center">' . $absen["status"] . '</td>
		</tr>';
	}

	// $absen = mysqli_fetch_assoc(mysqli_query($con2, "SELECT * FROM comment WHERE id_kelompok = ".$_POST['kelompok']." AND materi = ".$_POST['sesi']));
	// $output .='<tr>
	// <td> Berita Acara Sekret: </td>
	// <td colspan=3>'.$absen["comment"].'</td>
	// </tr>';

	$output .= '<tr>
			</tr>';
	$show = json_encode(array('a' => $output, 'b' => 'show'));
	echo $show;
}
