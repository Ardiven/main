<?php
include "connect.php";
// echo $_SESSION['username'];
// $idJadwalKTB = mysqli_query($con, "select id_jadwal_ktb from astor where nrp='" . $_SESSION['username'] . "'");
// echo $idJadwalKTB;
$query = mysqli_query($con, "SELECT * FROM astor WHERE id>0 AND id_jadwal_ktb != 0 AND id_jadwal_ktb = (select id_jadwal_ktb from astor where nrp='" . $_SESSION['username'] . "')");



echo '<table id="myTable" class="table" width="100%">
<thead>
<th hidden>ID</th>
<th>NRP</th>
        <th>Nama</th>
        <th>Gender</th>
        <th>Program Studi</th>
        <th>ID Line</th>
        <th>Tangal Lahir</th>

</thead>';


while ($row = mysqli_fetch_assoc($query)) {

	// $queryJadwal = mysqli_query($con,"SELECT * FROM jadwal WHERE id_mentor=".$_SESSION['idmentor']." AND tipe_ktb=".$_SESSION['tipe_ktb'].""); 
	// while($rowJadwal = mysqli_fetch_assoc($queryJadwal)){
	$queryBook = mysqli_query($con, "SELECT count(*) as x FROM booking WHERE id_astor=" . $row['id'] . "");
	$rowBook = mysqli_fetch_assoc($queryBook);
	if ($rowBook['x'] >= 1) {
		echo '
				<tr>
				<td hidden>' . $row['id'] . '</td>
				<td>' . $row['nrp'] . '</td>
				<td>' . $row['nama'] . '</td>				
				<td>' . $row['jenis_kelamin'] . '</td>
				<td>' . $row['jurusan'] . '</td>
    <td>' . $row['line'] . '</td>
    <td>' . $row['tanggal_lahir'] . '</td>
				</tr>
				';
	} else {
		echo '
				<tr>
				<td hidden>' . $row['id'] . '</td>
				<td>' . $row['nrp'] . '</td>
				<td>' . $row['nama'] . '</td>
				<td>' . $row['jenis_kelamin'] . '</td>
				<td>' . $row['jurusan'] . '</td>
    <td>' . $row['line'] . '</td>
    <td>' . $row['tanggal_lahir'] . '</td>
				</tr>
				';
	}
}
echo '</table>';
