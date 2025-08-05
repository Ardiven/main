<?php
// Koneksi ke database
include_once __DIR__ . '/../connect.php';

// Ambil data mahasiswa

// $id_kelompok = $_SESSION['id_kelompok'];
if (!isset($_SESSION['id_kelompok'])){
    $id_kelompok = null;
    header("location: ../index.php?stat=3");
}else{
    $id_kelompok = $_SESSION['id_kelompok'];
}
$_SESSION['id_kelompok'] = $id_kelompok;
$sql = "SELECT id, nrp, nama FROM maba where id_kelompok = $id_kelompok";
$result = $con->query($sql);

$query = "SELECT * FROM nilai_leg WHERE id_kelompok = $id_kelompok and (id_soal = 6 or id_soal = 7)";
$cek = $con->query($query);



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penilaian LEG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body, form{
      background-image: url(background/green.png);
    }
    
    .navbar {
            padding: 15px;
            width: 100%;
            background-image: url(background/green.png);
        }
    .nav {
        padding-left: 0px;
    }
    
    a, .nav-link, .success{
      color: black;
    }
    .list-group-item a:hover{
        color:white;
    }
    table {
    background-image: url('background/your_image.png'); /* Ganti dengan path gambar Anda */
    background-size: cover; /* Agar gambar menyesuaikan ukuran tabel */
    background-repeat: no-repeat; /* Mencegah pengulangan gambar */
}

    td,th {
        padding: 6px;
        border: 1px solid #ccc;
        text-align: left;
    }
  </style>
</head>
<body>
      <!-- Header -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">
        <img src="images/logo.png" alt="Logo" style="width:50px; transform: translate(-25px, -12.5px);">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="penilaian_ujian.php">Penilaian Refleksi</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="logout.php">Logout</a>
          </li>
        </ul>
      </div>
      <span class="navbar-text text-white">
        Penilaian LEG
      </span>
    </div>
  </nav>    
    <div class="container mt-4">
        <h2 class="text-center mb-4">Input Nilai Mahasiswa</h2>
        <form action="penilaian_leg_ajax.php" method="post">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>NRP</th>
                        <th>Name</th>
                        <th>Keaktifan(maks 10 poin)</th>
                        <th>Progress(maks 10 poin)</th>
                    </tr>
                </thead>
                <tbody>
                    
                        <?php $i = 1; while($row = $result->fetch_assoc()):
                          $tes = $row['nrp'];
                          $query = "SELECT * FROM nilai_leg WHERE nrp = '$tes' and (id_soal = 6 or id_soal = 7)";
                          $cek = $con->query($query);
                        ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td><?= $row['nrp']; ?></td>
                            <td><?= $row['nama']; ?></td>
                            <?php if ($cek->num_rows == 0): 
                                $col = $cek->fetch_assoc();
                                ?>
                                <td>
                                    <input type="number" class="form-control" name="soal1[<?= $row['nrp']; ?>]" value="" min="0" max="10" required>
                                </td>
                                <td>
                                    <input type="number" class="form-control" name="soal2[<?= $row['nrp']; ?>]" value="" min="0" max="10" required>
                                </td>

                            <?php else:
                                $soal = 6;
                                $sql = "SELECT * FROM nilai_leg WHERE nrp =? and id_soal =?";
                                $stmt = $con->prepare($sql);    
                                $stmt->bind_param("si",  $row['nrp'], $soal);
                                $stmt->execute();
                                $hasil = $stmt->get_result();
                                $nilai = $hasil->fetch_assoc();
                                
                                ?>
                                <td  class="text-center"><?php echo $nilai['nilai']?></td>
                                <?php
                                $soal = 7;
                                $sql = "SELECT * FROM nilai_leg WHERE nrp =? and id_soal =?";
                                $stmt = $con->prepare($sql);    
                                $stmt->bind_param("si",  $row['nrp'], $soal);
                                $stmt->execute();
                                $hasil = $stmt->get_result();
                                $nilai = $hasil->fetch_assoc();
                                
                                ?>
                                <td  class="text-center"><?php echo $nilai['nilai']?></td>
                                
                            <?php endif; ?>
                        </tr>
                        <?php endwhile; ?>
                    
                </tbody>
            </table>
            <?php if ($cek->num_rows == 0): ?>
            <button type="submit" class="btn btn-primary">Submit</button>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>
