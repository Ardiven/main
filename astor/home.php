<?php
include "connect.php";
include "header.php";
// echo $_SESSION['username'];
// $_SESSION['jenis'] = 'mentorgrace';
// $_SESSION['username'] = 'ardiven@gmail.com';
$uname = $_SESSION['username'];
?>
<script src="js/jquery.js"></script>
    <script src="js/bootstrap.js"></script>
<script>
    $(document).ready(function() {
        $("#save").click(function(event) { // Ganti "e" menjadi "event"
            event.preventDefault(); // stops the "normal" <form> request, so we can post using ajax instead, below
            var hari = $('#hari').val();
            var time = $('#time').val();
            var jadwal_id = $('#jadwal_id').val();
            $.ajax({
                url: 'update_jadwal.php',
                method: 'POST',
                data: {
                    jadwal_id: jadwal_id,
                    hari: hari,
                    time: time
                },
                success: function(data) {
                    alert(data);
                    window.location.replace("index.php");
                },
                error: function(xhr, status, error) {
                    console.error(error);
                    alert('Error: ' + error);
                }
            });
        });
    });
</script>


<style>
    body {
        background-image: url(background/halftone.png);
        color: black;
    }

    img {
        text-align: center;
    }

    .foto {
        text-align: center;
    }

    .bawah {
        margin-top: 35px;
    }

    .isibiodata {
        margin-bottom: 35px;
    }

    table {
        text-align: center;
    }

    .alerttop {
        margin-top: 20px;
        text-align: center;
    }

    .col-md-12 .alert a {
        display: inline-block;
    }
</style>

<div class="container">

    <?php
    $jumlahtabel = 0;
    // if(!isset($_SESSION['username'])){
    //     header("location: ../../login.php");
    // }

    $hex = md5($uname);
    $con1 = $con;
    $query_bio = mysqli_query($con1, "select * from astor where nrp='$uname'");

    $row = mysqli_fetch_array($query_bio);
    $nama = $row[0];
    $status = $row[1];
    $pass = $row[2];
    $bio = $row[3];
    $idmentor = $row[4];
    $handphone = $row[5];
    $line = $row[6];
    $tanggal_lahir = $row[7];
    $link_drive_wawancara = $row[8];
    $link_drive_tulis = $row[9];
    $_SESSION['idmentor'] = $idmentor;

    // if ($_SESSION['jenis'] == "mentorgrace") {
    //     $status_mentor = "Grace";
    //     $_SESSION['tipe_ktb'] = 1;
    // } else if ($_SESSION['jenis'] == "mentorlife") {
    //     $status_mentor = "Life";
    //     $_SESSION['tipe_ktb'] = 2;
    // }


    echo "
    <div class='alert alert-success alerttop'>
    <strong>Hello, $nama ! | Email : " . $_SESSION['username'] . " |  Status Mentor : $status_mentor </strong>
    </div>";

    if ($_SESSION['tipe_ktb'] == 1) {
        $query_jadwal_mentor = mysqli_query($con1, "SELECT * FROM jadwal WHERE id_mentor=" . $idmentor . " AND tipe_ktb=" . $_SESSION['tipe_ktb']);
        while ($row_jadwal_mentor = mysqli_fetch_assoc($query_jadwal_mentor)) {
            $jumlahtabel = $jumlahtabel + 1;
            if ($row_jadwal_mentor['hari'] == 1) {
                $hari = "Senin";
            } else if ($row_jadwal_mentor['hari'] == 2) {
                $hari = "Selasa";
            } else if ($row_jadwal_mentor['hari'] == 3) {
                $hari = "Rabu";
            } else if ($row_jadwal_mentor['hari'] == 4) {
                $hari = "Kamis";
            } else if ($row_jadwal_mentor['hari'] == 5) {
                $hari = "Jumat";
            } else if ($row_jadwal_mentor['hari'] == 6) {
                $hari = "Sabtu";
            } else if ($row_jadwal_mentor['hari'] == 7) {
                $hari = "Minggu";
            }
            $query_get_astor = mysqli_query($con1, "SELECT * FROM astor WHERE id_jadwal_ktb=" . $row_jadwal_mentor['id'] . " and masih_ada = 1");
    
            echo '<strong><h3>KTB: ' . $hari . " - " . $row_jadwal_mentor['waktu'] . "</h3></strong> 
            (anggota di bawah ini adalah yang sudah konfirmasi booking)
            <br>*scroll tabel kiri kanan untuk lihat info lainnya<br><br>";
            // echo '<button type="button" class="btn btn-success margin small" data-toggle="modal" data-target="#exampleModal' . $row_jadwal_mentor['id'] . '" >Edit Jadwal</button>
            // <br><br>';
    
            $days = [
                "senin" => 1,
                "selasa" => 2,
                "rabu" => 3,
                "kamis" => 4,
                "jumat" => 5,
                "sabtu" => 6,
                "minggu" => 7
            ];
    
            echo '
            <!-- Modal -->
            <div class="modal fade" id="exampleModal' . $row_jadwal_mentor['id'] . '" tabindex="-1" aria-labelledby="exampleModalLabel' . $row_jadwal_mentor['id'] . '" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel' . $row_jadwal_mentor['id'] . '">Edit Waktu KTB</h5>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <input type="hidden" name="jadwal_id" id="jadwal_id" value="' . $row_jadwal_mentor['id'] . '" >
                                    <label class="text-black font-weight-bold" for="hari">Hari</label>
                                    <select id="hari" name="hari" class="form-control">
                                        ';
                                        // Dynamically generate options with selected attribute based on $row_jadwal_mentor['waktu']
                                        foreach ($days as $day => $value) {
                                            $selected = $value == $row_jadwal_mentor['waktu'] ? 'selected' : '';
                                            echo '<option value="' . $value . '" ' . $selected . '>' . ucfirst($day) . '</option>';
                                        }
                                        echo '
                                    </select>
                                </div>
                                <div class="col-md-6 form-group">
                                        <div class="field-icon-wrap">
                                            <label for="type" class="font-weight-bold text-black">Pilih waktu KTB:</label>
                                            <div class="icon"><span class="ion-ios-arrow-down"></span></div>
                                            <div class="timeSet">
                                                <input type="time" name="time" id="time" value="' . $row_jadwal_mentor['waktu'] . '" class="form-control" style="width:auto">
                                            </div>
                                        </div>
                                    </div>
                                
                            </div>
                        </div>
                        <div class="modal-footer d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary" id="save" name="save">Save</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>';
      
            echo '<table id="myTable' . $jumlahtabel . '" class="table" width="100%">
        <thead>
            <tr>
                <th hidden>ID</th>
                <th hidden>ID Jadwal</th>
                <th>NRP</th>
                <th>Nama</th>
                <th>Program Studi</th>
                <th>Gender</th>
                <th>Biodata</th>
            </tr>
        </thead>
        <tbody>';

while ($row_astor_fix = mysqli_fetch_assoc($query_get_astor)) {
    if ($row_astor_fix['jenis_kelamin']) {
        $gender = ($row_astor_fix['jenis_kelamin'] == 'L') ? "Laki-Laki" : "Perempuan";
    } else {
        $gender = "";
    }

    if ($row_astor_fix['status_konsumsi']) {
        $konsum = ($row_astor_fix['status_konsumsi'] == 1) ? "Normal" : (($row_astor_fix['status_konsumsi'] == 2) ? "Vegetarian" : "Vegan");
    } else {
        $konsum = "";
    }

    echo '
    <tr>
        <td hidden>' . $row['id'] . '</td>
        <td hidden class="id_jadwal">' . $row_jadwal_mentor['id'] . '</td>
        <td class="nrp_astor">' . $row_astor_fix['nrp'] . '</td>
        <td>' . $row_astor_fix['nama'] . '</td>
        <td>' . $row_astor_fix['jurusan'] . '</td>
        <td>' . $gender . '</td>
        <td>
            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#exampleModal' . $row_astor_fix['nrp'] . '">Klik di sini</button>

            <!-- Modal -->
            <div class="modal fade" id="exampleModal' . $row_astor_fix['nrp'] . '" tabindex="-1" aria-labelledby="exampleModalLabel' . $row_astor_fix['nrp'] . '" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel' . $row_astor_fix['nrp'] . '">' . $row_astor_fix['nama'] . '</h5>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="text-black font-weight-bold" for="nama">Nama Lengkap</label>
                                    <input readonly type="text" id="nama" class="form-control" value="' . $row_astor_fix['nama'] . '" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="text-black font-weight-bold" for="nrp">NRP</label>
                                    <input readonly type="text" id="nrp" class="form-control" value="' . $row_astor_fix['nrp'] . '" />
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="text-black font-weight-bold" for="jurusan">Program Studi</label>
                                    <input readonly type="text" id="jurusan" class="form-control" value="' . $row_astor_fix['jurusan'] . '" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="text-black font-weight-bold" for="idline">ID Line</label>
                                    <input readonly type="text" id="idline" class="form-control" value="' .  $row_astor_fix['line'] . '" />
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="text-black font-weight-bold" for="phone">Nomor Telepon</label>
                                    <input readonly type="text" id="phone" class="form-control" value="' . $row_astor_fix['handphone'] . '" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="text-black font-weight-bold" for="email">Email Aktif di HP</label>
                                    <input readonly type="email" id="email" class="form-control" value="' . $row_astor_fix['email'] . '" />
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="text-black font-weight-bold" for="hobi">Hobi</label>
                                    <input readonly type="text" id="hobi" class="form-control" value="' . $row_astor_fix['hobi'] . '" />
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="gender" class="font-weight-bold text-black">Gender</label>
                                    <input readonly type="text" id="gender" class="form-control" value="' . $gender . '" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="text-black font-weight-bold" for="tgllahir">Tanggal Lahir</label>
                                    <input readonly type="date" id="tgllahir" class="form-control" value="' . $row_astor_fix['tanggal_lahir'] . '" />
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="konsumsi" class="font-weight-bold text-black">Konsumsi</label>
                                    <input readonly type="text" id="konsumsi" class="form-control" value="' . $konsum . '" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="text-black font-weight-bold" for="alergi">Alergi</label>
                                    <input readonly type="text" id="alergi" class="form-control" value="' . $row_astor_fix['alergi'] . '" />
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="text-black font-weight-bold" for="organisasi">Kepengurusan LK/Organisasi</label>
                                    <input readonly type="text" id="organisasi" class="form-control" value="' . $row_astor_fix['organisasi_lk'] . '" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="text-black font-weight-bold" for="posisi">Posisi Dalam Kepengurusan</label>
                                    <input readonly type="text" id="posisi" class="form-control" value="' . $row_astor_fix['pos_organisasi_lk'] . '" />
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </td>
    </tr>';
}

echo '</tbody>
    </table><br>';
// echo "<a type='button' class='btn btn-primary' href='" . $row_jadwal_mentor['link_drive_tulis'] . "' target='_blank'>Hasil Tes Tulis</a><br><br>";
// echo "<a type='button' class='btn btn-primary' href='" . $row_jadwal_mentor['link_drive_wawancara'] . "' target='_blank'>Hasil Tes Wawancara</a><br>";
// echo "<hr style='border: 1px solid black;'>";
        }
    }
// if ($_SESSION['tipe_ktb'] == 2) {
//     $query_jadwal_mentor = mysqli_query($con1, "SELECT * FROM jadwal WHERE id_mentor=" . $idmentor . " AND tipe_ktb=" . $_SESSION['tipe_ktb']);
//         while ($row_jadwal_mentor = mysqli_fetch_assoc($query_jadwal_mentor)) {
//             $jumlahtabel = $jumlahtabel + 1;
//             if ($row_jadwal_mentor['hari'] == 1) {
//                 $hari = "Senin";
//             } else if ($row_jadwal_mentor['hari'] == 2) {
//                 $hari = "Selasa";
//             } else if ($row_jadwal_mentor['hari'] == 3) {
//                 $hari = "Rabu";
//             } else if ($row_jadwal_mentor['hari'] == 4) {
//                 $hari = "Kamis";
//             } else if ($row_jadwal_mentor['hari'] == 5) {
//                 $hari = "Jumat";
//             } else if ($row_jadwal_mentor['hari'] == 6) {
//                 $hari = "Sabtu";
//             } else if ($row_jadwal_mentor['hari'] == 7) {
//                 $hari = "Minggu";
//             }
//  $query_get_astor = mysqli_query($con1, "SELECT * FROM eelife WHERE id_jadwal_ktb=" . $row_jadwal_mentor['id']);


//             echo '<strong><h3>KTB: ' . $hari . " - " . $row_jadwal_mentor['waktu'] . "</h3></strong> 
//             (anggota di bawah ini adalah yang sudah konfirmasi booking)
//         <br>*scroll tabel kiri kanan untuk lihat info lainnya<br><br>
//                     <button type='button' class='btn btn-success margin small' data-bs-toggle='modal' data-bs-target='#exampleModal" . $row_jadwal_mentor['id'] . "' >Edit Jadwal</button>
//         <br><br>";
//         $days = [
//             "senin" => 1,
//             "selasa" => 2,
//             "rabu" => 3,
//             "kamis" => 4,
//             "jumat" => 5,
//             "sabtu" => 6,
//             "minggu" => 7
//         ];
//  echo '
// <!-- Modal -->
// <div class="modal fade" id="exampleModal' . $row_jadwal_mentor['id'] . '" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel' . $row_jadwal_mentor['id'] . '" aria-hidden="true">
//     <div class="modal-dialog" role="document">
//         <div class="modal-content">
//             <div class="modal-header">
//                 <h5 class="modal-title" id="exampleModalLabel' . $row_jadwal_mentor['id'] . '">Edit Waktu KTB</h5>
//             </div>
//             <div class="modal-body">
//                 <div class="row">
//                     <div class="col-md-6 form-group">
//                      <input type="hidden" name="jadwal_id" id ="jadwal_id" value=" ' . $row_jadwal_mentor['id'] . '" >
//                         <label class="text-black font-weight-bold" for="hari">Hari</label>
//                         <select id="hari" name="hari" class="form-control">';
//                     // Dynamically generate options with selected attribute based on $row_jadwal_mentor['waktu']
//                     foreach ($days as $day => $value) {
//                         $selected = $value == $row_jadwal_mentor['waktu'] ? 'selected' : '';
//                         echo '<option value="' . $value . '" ' . $selected . '>' . ucfirst($day) . '</option>';
//                     }
//                     echo '</select>
//                     </div>
//                     <div class="row">
//                         <div class="col-md-6 form-group">
//                             <div class="field-icon-wrap">
//                                 <label for="type" class="font-weight-bold text-black">Pilih waktu KTB:</label>
//                                 <div class="icon"><span class="ion-ios-arrow-down"></span></div>
//                                 <div class="timeSet">
//                                     <input type="time" name="time" id="time" value="' . $row_jadwal_mentor['waktu'] . '" class="form-control" style="width:auto">
//                                 </div>
//                             </div>
//                         </div>
//                     </div>
//                 </div>
//             </div>
//             <div class="modal-footer d-flex justify-content-between">
//                 <button type="submit" class="btn btn-primary" id="save" name="save">Save</button>
//                 <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
//             </div>
//         </div>
//     </div>
// </div>';
//             echo '<table id="myTable' . $jumlahtabel . '" class="table" width="100%">
//         <thead>
//         <th hidden>ID</th>
//         <th hidden>ID Jadwal</th>
//         <th>NRP</th>
//         <th>Nama</th>
//         <th>Program Studi</th>
//         <th>Gender</th>
//         <th>Biodata</th>
//         </thead>';

//             while ($row_astor_fix = mysqli_fetch_assoc($query_get_astor)) {
//                 if ($row_astor_fix['jenis_kelamin']) {
// 					if ($row_astor_fix['jenis_kelamin'] == 'L') {
// 						$gender = "Laki-Laki";
// 					} else {
// 						$gender = "Perempuan";
// 					}
// 				} else {
// 					$gender = "";
// 				}
// 				if ($row_astor_fix['status_konsumsi']) {
// 					if ($row_astor_fix['status_konsumsi'] == 1) {
// 						$konsum = "Normal";
// 					} else if ($row_astor_fix['status_konsumsi'] == 2) {
// 						$konsum = "Vegetarian";
// 					} else {
// 						$konsum = "Vegan";
// 					}
// 				} else {
// 					$konsum = "";
// 				}
//                 echo '
//                 <tr>
//                 <td hidden>' . $row['id'] . '</td>
//                 <td hidden class="id_jadwal">' . $row_jadwal_mentor['id'] . '</td>
//                 <td class="nrp_astor" >' . $row_astor_fix['nrp'] . '</td>
//                 <td>' . $row_astor_fix['nama'] . '</td>
//                 <td>' . $row_astor_fix['jurusan'] . '</td>
//                 <td>' . $row_astor_fix['jenis_kelamin'] . '</td>
//                 <td><button type="button" class="btn btn-success margin small" data-bs-toggle="modal" data-bs-target="#exampleModal' . $row_astor_fix['nrp'] . '">klik di sini</button>
//                 	<!-- Modal -->
//                     <div class="modal fade" id="exampleModal' . $row_astor_fix['nrp'] . '" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel' . $row_astor_fix['nrp'] . '" aria-hidden="true">
//                     	<div class="modal-dialog" role="document">
//                     		<div class="modal-content">
//                     			<div class="modal-header">
//                     				<h5 class="modal-title" id="exampleModalLabel' . $row_astor_fix['nrp'] . '">' . $row_astor_fix['nama'] . '</h5>
                    				
//                     			</div>
//                     			<div class="modal-body">
//             				        <div class="row">
//                  						<div class="col-md-6 form-group">
//                  							<label class="text-black font-weight-bold" for="nama">Nama Lengkap</label>
//                  							<input readonly type="text" id="nama" class="form-control" value="' . $row_astor_fix['nama'] . '" />
//                 						</div>
//                  						<div class="col-md-6 form-group">
//                  							<label class="text-black font-weight-bold" for="nrp">NRP</label>
//                  							<input readonly type="text" id="nrp" class="form-control" value="' . $row_astor_fix['nrp'] . '" />
//                  						</div>
//                  					</div>
//                  					<div class="row">
//                  						<div class="col-md-6 form-group">
//                  							<label class="text-black font-weight-bold" for="jurusan">Program Studi</label>
//                      						<input readonly type="text" id="jurusan" class="form-control" value="' . $row_astor_fix['jurusan'] . '" />
//                 						</div>
//                  						<div class="col-md-6 form-group">
//                  							<label class="text-black font-weight-bold" for="idline">ID Line</label>
//                  							<input readonly type="text" id="idline" class="form-control" value="' .  $row_astor_fix['line'] . '" />
//                  						</div>
//                  					</div>
//                  					<div class="row">
//                  						<div class="col-md-6 form-group">
//                  							<label class="text-black font-weight-bold" for="phone">Nomor Telepon</label>
//                  							<input readonly type="text" id="phone" class="form-control " value="'. $row_astor_fix['handphone'].'" />
//                  						</div>
//                  						<div class="col-md-6 form-group">
//                  							<label class="text-black font-weight-bold" for="email">Email Aktif di HP</label>
//                  							<input readonly type="email" id="email" class="form-control " value="'. $row_astor_fix['email'].'" />
//                  						</div>
//                  					</div>
                 					
//                     				<div class="row">
// 										<div class="col-md-12 form-group">
// 											<label class="text-black font-weight-bold" for="hobi">Hobi</label>
// 											<input readonly type="text" id="hobi" class="form-control " value="'. $row_astor_fix['hobi'].'" />
// 										</div>
// 									</div>
									
// 									<div class="row">
// 										<div class="col-md-6 form-group">
// 											<label for="type" class="font-weight-bold text-black">Gender</label>
// 											<input readonly type="text" id="gender" class="form-control " value="'.$gender.'" />
// 										</div>
// 										<div class="col-md-6 form-group">
// 											<label class="text-black font-weight-bold" for="check_in">Tanggal Lahir</label>
// 											<input readonly type="date" id="tgllahir" class="form-control" value="'.$row_astor_fix['tanggal_lahir'].'" />
// 										</div>
// 									</div>
									
// 									<div class="row">
// 										<div class="col-md-6 form-group">
// 											<label for="type" class="font-weight-bold text-black">Konsumsi</label>
// 											<input readonly type="text" id="konsumsi" class="form-control " value="'.$konsum.'" />
// 										</div>
// 										<div class="col-md-6 form-group">
// 											<label class="text-black font-weight-bold" for="alergi">Alergi</label>
// 											<input readonly type="text" id="alergi" class="form-control " value="'.$row_astor_fix['alergi'].'" />
// 										</div>
// 									</div>
									
//                     			</div>
//                     			<div class="modal-footer">
//                     				<button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
//                     			</div>
//                     		</div>
//                     	</div>
//                     </div>
//                 </td></tr>';
//                 // <td> <button class="btn btn-danger btn_remove">X</button> </td> </tr>';
//             }
//             echo '</table><br>';
            // echo $row_astor_fix['link_drive_tulis'];

             echo "<a type='button' class='btn btn-success' href='".$link_drive_tulis."'>Hasil Tes Tulis dan Wawancara</a><br><br></center>";

//             // echo "<a type='button' class='btn btn-primary' href='".$row_jadwal_mentor['link_drive_wawancara']."'>Hasil Tes Wawancara</a><br></center>";
//             echo "<a type='button' class='btn btn-primary' href='".$link_drive_tulis."'>Hasil Tes Tulis</a><br><br></center>";
//             echo "<a type='button' class='btn btn-primary' href='".$link_drive_wawancara."'>Hasil Tes Wawancara</a><br></center>";
//             echo "<hr style='border: 1px solid black';>";

//         }
//     }

    if ($pass == 0) {
        echo "<center><h2>Silahkan ganti password anda terlebih dahulu</h2>";
        echo "<a type='button' class='btn btn-default' href='gantipass.php'>Ganti Password</a></center><br>";
    } else {
    }
    ?>
        <br>
    <?php
    
    if ($bio == 0) {
        echo "<center><h2>Silahkan isi biodata terlebih dahulu (baru akses isi jadwal KTB anda akan dibuka)</h2>";
        echo "<a type='button' class='btn btn-default isibiodata' href='profile.php'>Isi Biodata</a></center>";
    } else {
    }
    ?>

</div>

<script>
    $(document).ready(function() {
        let ajaxCall;
        // $('#myTable').dataTable( {
        //                         "scrollX": true,
        //                         'columnDefs': [ {
        //                             'targets': [0], /* column index */
        //                             'orderable': false, /* true or false */
        //                         }]
        //                     });
        <?php
        for ($i = 1; $i <= $jumlahtabel; $i++) {
            echo "$('#myTable" . $i . "').dataTable( {
                        'scrollX': true,
                        'columnDefs': [ {
                            'targets': [0],
                            'orderable': false,
                        }]
                    });";
        }

        ?>

        $(".btn_remove").click(function() {
            const tr_element = $(this).parent().parent();
            const nrp = tr_element.find(".nrp_astor").text();
            const id_jadwal = tr_element.find(".id_jadwal").text();
            const id_mentor = <?= $idmentor; ?>;

            console.log(id_jadwal);

            if (ajaxCall != null) ajaxCall.abort();

            var proceed = confirm("Astor tidak akan lagi menjadi anggota KTB. Lanjutkan?");
            if (proceed) {

                $(this).html("...");
                ajaxCall = $.ajax({
                    url: "js/removeAstor.php",
                    // dataType: "json",
                    type: "post",
                    data: {
                        nrp: nrp,
                        id_mentor: id_mentor,
                        id_jadwal: id_jadwal,
                    },
                    success: function(res) {
                        tr_element.remove();
                    },
                    error: function(res) {
                        alert("Terjadi kesalahan.");
                    }
                });

            }


        });

    });
</script>

<?php include "footer.php"; ?>