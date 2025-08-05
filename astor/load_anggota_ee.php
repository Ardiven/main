<?php 
include "connect.php";

// butuh ID astor yang sedang login skrg wkwkwk

$query_id_astor = mysqli_query($con,"SELECT id, jenis_kelamin, id_kelompok FROM astor WHERE nrp='".$_SESSION['username']."'");
$row_id_astor = mysqli_fetch_assoc($query_id_astor); 

$query_id_maba = mysqli_query($con,"SELECT id, jenis_kelamin, nama, nrp,uts FROM maba WHERE id_kelompok=".$row_id_astor['id_kelompok']."");

$queryjumlahanggota = mysqli_query($con,"SELECT count(*) as x FROM maba WHERE id_kelompok=".$row_id_astor['id_kelompok']."");
$rowjumlah = mysqli_fetch_assoc($queryjumlahanggota); 

echo'<br><table id="myTable" class="table" width="100%">
<thead>
<th hidden>ID</th>
<th>Nama</th>
<th>NRP</th>
<th>Nilai UTS</th>
<th hidden>Jumlah</th>
</thead>';

while($row_id_maba = mysqli_fetch_assoc($query_id_maba))
{

echo'
<tr>
<td hidden>'.$row_id_maba['id'].'</td>
<td>'.$row_id_maba['nama'].'</td>
<td>'.$row_id_maba['nrp'].'</td>
<td><input type="number" style="text-align:center;" min="0" max="100" value="'.$row_id_maba['uts'].'"></td>
<td hidden>'.$rowjumlah['x'].'</td>
</tr>';
}
echo '</table>';
echo '
<div class="row">
<div class="col-sm-12 col-md-12 text-center">
<button type="button" id="submit" class="btn btn-primary submit" data-toggle="modal" data-target="#submitnilai">
Submit
</div>
</div>';
?>