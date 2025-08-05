<?php
    session_start();
    include_once __DIR__ . '/../connect.php';
    
// if (!isset($_SESSION['id_kelompok'])){
//         $id_kelompok = null;
//         // header("location: ../index.php?stat=3");
//     }else{
//         $id_kelompok = $_SESSION['id_kelompok'];
//     }
    // $username = $_SESSION['username'];
    $id_kelompok = $_SESSION['id_kelompok'];
    $sql = "select id, nrp from astor WHERE id_kelompok = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $id_kelompok);
    $stmt->execute();
    $hasil = $stmt->get_result();
    // if ($hasil->num_rows ==1){
    // $astor_id1 = $hasil->fetch_assoc();
    // } else {
    //   $data = [];
    //   while ($row = $hasil->fetch_assoc()) {
    //       $data[] = $row; // Tambahkan setiap row ke array
    //   }
    //   if (isset($data[0])) {
    //     $astor_id1 = $data[0]; // Row pertama
    // }
    // if (isset($data[1])) {
    //     $astor_id2 = $data[1]; // Row kedua
    // }
    // // print_r($astor_id1);
    // // print_r($astor_id2);
    // }
    
    function encodeNRP($nrp) {
    $secret_key = "your_secret_key"; // Kunci rahasia untuk keamanan
    return base64_encode($nrp . $secret_key); // Gabungkan `nrp` dengan kunci rahasia, lalu encode
    }




    if (isset($_GET['nrp'])) {
        $tts = base64_decode($_GET['nrp']);
        $nrp = str_replace('secret', '', $tts);
        
        // Ambil data soal berdasarkan NRP
        $sql = "SELECT q.id, q.teks_soal, e.jawaban_essay 
                FROM question_le13 q 
                JOIN essay_results e ON q.id = e.id_soal 
                WHERE e.nrp = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("s", $nrp); // Menggunakan variabel $nrp sebagai parameter
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $result = null; // Tidak ada NRP, soal kosong
    }
    // $offset = 0;
    // $limit = 1;
    // if($astor_id1['id'] == 1){
    //     //nambahin 1128
    //   $limit = 7;
    //   $offset = 0;
    // }elseif($astor_id1['id'] == 44){
    //   $limit = 7;
    //   $offset = (43*8)-1;
    // }elseif ($astor_id1['id'] > 44){
    //   $limit = 7;
    //   $offset = (43*8)+(($astor_id1['id']-44)*7)-1;
    // }else{
    //   $limit = 8;
    //   $offset = (($astor_id1['id']-1)*$limit)-1;
    // }



    
    // Ambil data semua mahasiswa baru
    // if ($astor_id1 ==1){
    //     $query = "SELECT * FROM maba WHERE id <=7 OR id = 1128 ORDER BY id";
    //     $stmt = $con->prepare($query);
    //     $stmt->bind_param("ii", $limit, $offset);
    //     $stmt->execute();
    //     $maba = $stmt->get_result();
    // }else{
    //     $query = "SELECT * FROM maba ORDER BY id LIMIT ? OFFSET ?";
    //     $stmt = $con->prepare($query);
    //     $stmt->bind_param("ii", $limit, $offset);
    //     $stmt->execute();
    //     $maba = $stmt->get_result();
    // }
    $query = "SELECT * FROM maba WHERE id_kelompok = ?";
        $stmt = $con->prepare($query);
        $stmt->bind_param("i", $id_kelompok);
        $stmt->execute();
        $maba = $stmt->get_result();
    // Ambil nama mahasiswa berdasarkan NRP
    $nama = "SELECT * FROM maba WHERE nrp=?";
    $stmt = $con->prepare($nama);
    $stmt->bind_param("s", $nrp);
    $stmt->execute();
    $hasil = $stmt->get_result();
    $nama_maba = $hasil->fetch_assoc();

    $query = "SELECT id, teks_soal FROM question_le13";
    $stmt = $con->prepare($query);
    $stmt->execute();
    $hasil = $stmt->get_result();
    

    

    
    // Proses Penyimpanan Nilai
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['nilai'])) {
        foreach ($_POST['nilai'] as $id_soal => $nilai) {
            date_default_timezone_set("Asia/Jakarta");
            $waktu = date('Y-m-d H:i:s');          
            $nilai = intval($nilai); // Pastikan nilai berupa integer
            $stmt = $con->prepare("INSERT INTO nilai_leg (nrp,`id_kelompok`, id_soal,`nama`, nilai, response, nrp_penilai) VALUES (?,?,?, ?, ?, ?, ?)");
            $stmt->bind_param("siisiss", $nrp,$id_kelompok, $id_soal,$nama_maba['nama'], $nilai, $waktu, $username);
            $stmt->execute();     
        }
    
        // Redirect untuk menghindari re-submission form
        header("Location: ?nrp=".base64_encode($nrp));
        exit;
    }
    $cek = $con->prepare("SELECT * FROM nilai_leg WHERE nrp = ? and id_soal <=5 ORDER BY id_soal");
    $cek->bind_param("s", $nrp); // Mengikat parameter
    $cek->execute();
    $cek_result = $cek->get_result(); // Mendapatkan hasil eksekusi query

    
?>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body{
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
    .list-group, .list-group-item{
      background-image: url(background/green.png);
    }
    a, .nav-link, .success{
      color: black;
    }
    .list-group-item a:hover{
        color:white;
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
            <a class="nav-link" href="penilaian_leg.php">Penilaian LEG</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="logout.php">Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <h2 class="text-center">Penilaian Ujian</h2>
  <div class="container my-4">
    <div class="row">
      <!-- Sidebar: Mahasiswa Baru -->
      <div class="col-md-4">
        <h3>Mahasiswa Baru</h3>
        <ul class="list-group">
        <?php
          $encoded_nrp = encodeNRP($nrp);
          $index = 1;
          //print_r($maba);
          while ($row = $maba->fetch_assoc()){
            // print_r($row);
            
              echo "<li class='list-group-item'>";
              echo "<a href=?nrp=".base64_encode($row['nrp'] . 'secret')." class='text-decoration-none'>";
              echo $row['nama'];
              echo "</a>";
              echo "</li>";
              $index += 1;
            }

            // if (isset($data[1])) {
            //   if($astor_id2['id'] == 1){
            //   $limit = 7;
            //   $offset = 0;
            // }elseif($astor_id2['id'] == 44){
            //   $limit = 7;
            //   $offset = (43*8)-1;
            // }elseif ($astor_id2['id'] > 44){
            //   $limit = 7;
            //   $offset = (43*8)+(($astor_id2['id']-44)*7)-1;
            // }else{
            //   $limit = 8;
            //   $offset = (($astor_id2['id']-1)*$limit)-1;
            // }
            // $query = "SELECT * FROM maba ORDER BY id LIMIT ? OFFSET ?";
            // $stmt = $con->prepare($query);
            // $stmt->bind_param("ii", $limit, $offset);
            // $stmt->execute();
            // $maba = $stmt->get_result();
            // while ($row = $maba->fetch_assoc()){
            // //   print_r($row);
              
            //     echo "<li class='list-group-item'>";
            //     echo "<a href=?nrp=".base64_encode($row['nrp'] . 'secret')." class='text-decoration-none'>mahasiswa ke-";
            //     echo $index;
            //     echo "</a>";
            //     echo "</li>";
            //     $index += 1;
            //   }
            // }
            ?>
        </ul>
      </div>

      <!-- Main Section: Soal dan Jawaban -->
      <div class="col-md-8">
        <form id="penilaianForm" action="#" method="POST">
          <?php if ($cek_result->num_rows > 0&& $cek_result->num_rows >=5): ?>
            <?php while ($row = $cek_result->fetch_assoc()): ?>
              <?php if ($row['id_soal'] <6): ?>
                <p class="success"><?php echo "Nilai ".$row['id_soal'].": ".$row['nilai']?></p>
              <?php endif; ?>
            <?php endwhile; ?>
            <br>
            <?php echo "" ?>
          <?php endif; //else: ?>
            <?php $query = ("SELECT jawaban FROM jawaban_todo_leg11 WHERE lower(nrp) = lower(?)");
              $stmt = $con->prepare($query);
              $stmt->bind_param("s", $nrp);
              $stmt->execute();
              $result_todo = $stmt->get_result();
            ?>
            <?php while ($soal = $hasil->fetch_assoc()):?>
              <?php
              $soal_id = $soal['id'];
              $query = "SELECT jawaban_essay from essay_results WHERE id_soal = ? and nrp = ?";
              $stm = $con->prepare($query);
              $stm->bind_param("is", $soal_id, $nrp);
              $stm->execute();
              $result_essay = $stm->get_result();
              $hasil_essay = $result_essay->fetch_assoc();
              $jawaban_essay = $result_essay->num_rows > 0 ? $hasil_essay['jawaban_essay'] : '---';
              $nilai_max = $soal['id'] == 3? 20:15
              ?>
                <section id="soal<?php echo $soal['id']; ?>" class="mb-4">
                    <h4>UAS No. <?php echo $soal['id']; ?></h4>
                    <p><strong>Soal:</strong> <?php echo $soal['teks_soal']; ?></p>
                    <p><strong>Jawaban:</strong> <?php echo $jawaban_essay; ?></p>
                    <!--<div class="mb-3">-->
                    <!--    <label for="nilai<?php //echo $row['id']; ?>" class="form-label">Masukkan Nilai(max <?php //echo $nilai_max;?> poin):</label>-->
                    <!--    <input type="number" class="form-control" id="nilai<?php //echo $soal['id']; ?>" name="nilai[<?php //echo $soal['id']; ?>]" min="0" max="<?php //echo $nilai_max?>" required>-->
                    <!--</div>-->
                </section>
            <?php endwhile; ?>
            <?php
              $query = ("SELECT jawaban FROM jawaban_todo_leg11 WHERE nrp = ? and no_soal = 1");
              $stmt = $con->prepare($query);
              $stmt->bind_param("s", $nrp);
              $stmt->execute();
              $result_todo = $stmt->get_result();
              $row_todo = $result_todo->fetch_assoc();

              $query = ("SELECT * FROM nilai_leg WHERE nrp = ? and (id_soal = 4 or id_soal = 5)");
              $stmt = $con->prepare($query);
              $stmt->bind_param("s", $nrp);
              $stmt->execute();
              $result_uts = $stmt->get_result();
              $row_uts = $result_uts->fetch_assoc();
            //   if($result_uts->num_rows == 0):
            ?>
                  
            <?php
              $query = ("SELECT jawaban FROM jawaban_todo_leg11 WHERE nrp = ? and no_soal = 1");
              $stmt = $con->prepare($query);
              $stmt->bind_param("s", $nrp);
              $stmt->execute();
              $result_todo = $stmt->get_result();
              $row_todo = $result_todo->fetch_assoc();
            ?>
            <section id="soal<?php echo $row['id']; ?>" class="mb-4">
                <h4>UTS No. 1</h4>
                <p><strong>Soal:</strong> Coba sebutkan, makna relasi yang menurutmu paling baik untuk diikuti, dan paling menjawab pergumulan relasimu. (Jawab sesuai dengan pemahaman dan perspektif teman-teman ya)</p>
                <p><strong>Jawaban:</strong> <?php $hasil = $result_todo-> num_rows >0? $row_todo['jawaban']:''; echo $hasil; ?></p>
                <!--<div class="mb-3">-->
                <!--    <label for="nilai4" class="form-label">Masukkan Nilai(max 15 poin):</label>-->
                <!--    <input type="number" class="form-control" id="nilai4" name="nilai[4]" min="0" max="15" required>-->
                <!--</div>-->
            </section>
            <?php
              $query = ("SELECT jawaban FROM jawaban_todo_leg11 WHERE nrp = ? and no_soal = 2");
              $stmt = $con->prepare($query);
              $stmt->bind_param("s", $nrp);
              $stmt->execute();
              $result_todo = $stmt->get_result();
              $row_todo = $result_todo->fetch_assoc();
            ?>
            <section id="soal<?php echo $row['id']; ?>" class="mb-4">
                <h4>UTS No. 2</h4>
                <p><strong>Soal:</strong> Apa masalah/kekurangan yang kamu temukan dalam makna relasi yang kamu pilih di atas?</p>
                <p><strong>Jawaban:</strong> <?php $hasil = $result_todo-> num_rows >0? $row_todo['jawaban']:''; echo $hasil; ?></p>
                <!--<div class="mb-3">-->
                <!--    <label for="nilai5" class="form-label">Masukkan Nilai(max 15 poin):</label>-->
                <!--    <input type="number" class="form-control" id="nilai5" name="nilai[5]" min="0" max="15" required>-->
                <!--</div>-->
            </section>
            <!--<?php //else: ?>-->
            <!--  <section id="" class="mb-4">-->
            <!--    <p style="color:red;">*UTS Sudah Dinilai</p>-->
            <!--  </section>-->
            <!--<?php //endif;?>-->
            <div class="text-end">
                <!--<button type="submit" class="btn btn-success">Simpan Semua Nilai</button>-->
            </div>
          <?php //endif; ?>
        </form>
      </div>
    </div>
  </div>


  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>