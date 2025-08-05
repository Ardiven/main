<?php
// header("location: sorry.php");
include "connect.php";

if (!isset($_SESSION['nrp'])) {
  header("Location: login.php");
}

$queryTim = mysqli_query($con, "SELECT * FROM divisi");
$queryPendaftar = mysqli_query($con, "SELECT * FROM pendaftar WHERE nrp='" . $_SESSION['nrp'] . "'");
$queryRegistrasi = mysqli_query($con, "SELECT * FROM registrasi WHERE nrp='" . $_SESSION['nrp'] . "'");
$sudahIsiForm = mysqli_num_rows($queryRegistrasi);
$rowPendaftar = mysqli_fetch_assoc($queryPendaftar);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Tim Petra Sinergi</title>
  <meta content="" name="descriptison">
  <meta content="" name="keywords">
  <link rel="shortcut icon" href="../../images/logo white text.png" />

  <!-- Favicons -->
  <!-- <link href="assets/img/favicon.png" rel="icon"> -->
  <!-- <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon"> -->

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/icofont/icofont.min.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/owl.carousel/assets/owl.carousel.min.css" rel="stylesheet">
  <link href="assets/vendor/venobox/venobox.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Appland - v2.0.0
  * Template URL: https://bootstrapmade.com/free-bootstrap-app-landing-page-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>
<style type="text/css">
  .masthead {
    margin-top: 70px;
    height: 100vh;
    min-height: 500px;
    background-image: url('img/icampmedium.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;

  }

  .icon {
    display: block;
    margin: auto;
    padding-bottom: 10px;
  }

  .white {
    font-size: 3rem;
    color: white;
  }

  .daftar {
    background: #47536e;
    /*display: inline-block;*/
    padding: 6px 30px;
    border-radius: 20px;
    color: #fff;
    transition: none;
    font-size: 14px;
    font-weight: 400;
    font-family: "Raleway", sans-serif;
    transition: 0.3s;
  }

  .submit {
    background: #47536e;
    /*display: inline-block;*/
    padding: 6px 30px;
    border-radius: 20px;
    border: 0px solid #58B9FA;
    color: #fff;
    transition: none;
    font-size: 14px;
    font-weight: 400;
    font-family: "Raleway", sans-serif;
    transition: 0.3s;
  }

  /* FORM */

  *,
  *:before,
  *:after {
    -moz-box-sizing: border-box;
    -webkit-box-sizing: border-box;
    box-sizing: border-box;
  }

  form {
    /*max-width: 300px;*/
    /*margin: 10px auto;*/
    /*padding: 10px 20px;*/
    /*background: #f4f7f8;*/
    /*border-radius: 8px;*/
  }

  h1 {
    margin: 0 0 30px 0;
    text-align: center;
  }

  input[type="text"],
  input[type="password"],
  input[type="date"],
  input[type="datetime"],
  input[type="email"],
  input[type="number"],
  input[type="search"],
  input[type="tel"],
  input[type="time"],
  input[type="url"],
  textarea,
  select {
    background: rgba(255, 255, 255, 0.1);
    border: none;
    font-size: 16px;
    height: auto;
    margin: 0;
    outline: 0;
    padding: 15px;
    width: 100%;
    background-color: #e8eeef;
    color: #8a97a0;
    box-shadow: 0 1px 0 rgba(0, 0, 0, 0.03) inset;
    margin-bottom: 30px;
  }

  input[type="radio"],
  input[type="checkbox"] {
    margin: 0 4px 8px 0;
  }

  select {
    padding: 6px;
    height: 32px;
    border-radius: 2px;
  }

  /*button {
  padding: 19px 39px 18px 39px;
  color: #FFF;
  background-color: #4bc970;
  font-size: 18px;
  text-align: center;
  font-style: normal;
  border-radius: 5px;
  width: 100%;
  border: 1px solid #3ac162;
  border-width: 1px 1px 3px;
  box-shadow: 0 -1px 0 rgba(255, 255, 255, 0.1) inset;
  margin-bottom: 10px;
}*/

  fieldset {
    margin-bottom: 30px;
    border: none;
  }

  legend {
    font-size: 1.4em;
    margin-bottom: 10px;
  }

  label {
    display: block;
    margin-bottom: 8px;
  }

  label.light {
    font-weight: 300;
    display: inline;
  }

  .number {
    background-color: #5fcf80;
    color: #fff;
    height: 30px;
    width: 30px;
    display: inline-block;
    font-size: 0.8em;
    margin-right: 4px;
    line-height: 30px;
    text-align: center;
    text-shadow: 0 1px 0 rgba(255, 255, 255, 0.2);
    border-radius: 100%;
  }

  @media screen and (min-width: 480px) {
    form {
      max-width: 480px;
    }
  }
</style>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top">
    <div class="container d-flex">

      <div class="logo mr-auto">
        <h1 class="text-light"><a href="index.html"><img src="../../images/logo white text.png" height="120" width="40" />Tim Petra Sinergi</a></h1>
        <!-- Uncomment below if you prefer to use an image logo -->
        <!-- <a href="index.html"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->
      </div>

      <nav class="nav-menu d-none d-lg-block">
        <ul>
          <li class="active"><a href="index.php">Home</a></li>
          <?php if ($_SESSION['nrp']) {
            echo ' <li class="active"><a href="logout.php">Logout</a></li>';
          } ?>
          <li class="get-started"><a href="http://tps.petra.ac.id/login.php">Login To TPS</a></li>
        </ul>
      </nav><!-- .nav-menu -->

    </div>
  </header><!-- End Header -->
  <br><br>
  <main id="main">

    <!-- ======= App Features Section ======= -->
    <section id="features" class="features">
      <div class="container">

        <?php if ($sudahIsiForm = 0) : ?>

          <div class="section-title">
            <h2>Form Pendaftaran</h2>
            <p>Klik link di bawah ini untuk mengisi form pendaftaran</p><br>
            <a target="_blank" href="../openrec/registration.php" class="daftar">Click here</a>
          </div>

        <?php else :
          $rowRegistrasi = mysqli_fetch_assoc($queryRegistrasi);
        ?>
          <div class="section-title">
            <h2>Jadwal Wawancara</h2>

            <!-- Cek sudah ada pewawancara atau blm -->
            <?php
            // Kalau sudah punya
            if ($rowPendaftar['pewawancara']) {
              $rowPewawancara = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM pewawancara WHERE id = " . $rowPendaftar['pewawancara'] . ""));
              $rowTim = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM divisi WHERE id = " . $rowPendaftar['tim'] . ""));
              $timestamp = strtotime($rowPendaftar['tanggal_wawancara']);
              $day = date('l', $timestamp);
            ?>

              <p>Anda akan diwawancarai oleh <strong><?php echo $rowPewawancara['namasamaran']; ?></strong>
                <br>
                <br>
                Nama pendaftar: <strong><?php echo $rowPendaftar['nama']; ?></strong>
                <br>
                NRP pendaftar: <strong><?php echo $rowPendaftar['nrp']; ?></strong>
                <br>
                Tanggal wawancara: <strong><?php echo $rowPendaftar['tanggal_wawancara'] . " (" . $day . ")"; ?></strong>
                <br>
                Tim yang anda pilih: <strong><?php echo $rowTim['nama']; ?></strong>
                <br>
                <br>
                Terima kasih. Anda akan dikontak oleh Tim Petra Sinergi untuk kelanjutannya<br><br>
                <strong>Jika anda mengalami masalah, hubungi OA TPS (LINE) di bawah ini<br><br>
                  <a href="https://line.me/R/ti/p/@szg5752d" class="daftar">Contact Us</a></strong>
              </p>


            <?php } else { ?>

              <p>Setelah selesai mengisi form pendaftaran, silahkan isi data berikut untuk mendapatkan jadwal wawancara anda</p><br>
              <!-- <a download href="file/CV Open Recruitment Tim Petra Sinergi 2020.docx" class="daftar">Download</a> -->
          </div>

          <div class="row">
            <div class="col-md-6 offset-md-3 col-sm-12">

              <fieldset>
                <form method="POST" action="insertdata.php">
                  <label for="nama">Nama</label>
                  <input required readonly type="text" id="nama" name="nama" value="<?php echo $_SESSION['nama']; ?>">
                  <label for="nrp">NRP</label>
                  <input required readonly type="text" id="nrp" name="nrp" value="<?php echo $_SESSION['nrp']; ?>">
                  <label for="idline">ID Line</label>
                  <input type="text" id="idline" name="idline" value="<?= $rowRegistrasi['id_line']; ?>" required="">
                  <label for="date">Tanggal Wawancara</label>
                  <input required type="date" id="date" name="date" min="2021-03-16" max="2021-04-16">
                  <label for="pilih">Tim yang anda pilih</label>
                  <select id="tim" name="tim" required>
                    <?php
                    $i = 1;
                    while ($rowTim = mysqli_fetch_assoc($queryTim)) {
                      if ($i == 1) {
                        echo '<optgroup style="font-weight:bold;" label="Creative Ministry">';
                      } else if ($i == 3) {
                        echo '</optgroup>';
                        echo '<optgroup label="Community Maintain">';
                      } else if ($i == 3) {
                        echo '</optgroup>';
                        echo '<optgroup label="Community Maintain">';
                      } else if ($i == 6) {
                        echo '</optgroup>';
                        echo '<optgroup label="Event Management">';
                      } else if ($i == 7) {
                        echo '</optgroup>';
                        echo '<optgroup label="Office">';
                      }


                      echo '<option style="text-align: left;" value="' . $i . '">' . $rowTim['nama'] . '</option>';
                      if ($i == 11) {
                        echo '</optgroup>';
                      }
                      $i++;
                    }
                    ?>
                    <!-- <optgroup label="Creative Ministry">
                <option value="frontend_developer">Tim Atmosphere Building</option>
                <option value="php_developer">PHP Developer</option>
                <option value="python_developer">Python Developer</option>
                <option value="rails_developer">Rails Developer</option>
                <option value="web_designer">Web Designer</option>
                <option value="wordpress_developer">Wordpress Developer</option>
            </optgroup>
            <optgroup label="Mobile">
                <option value="android_developer">Android Developer</option>
                <option value="ios_developer">iOS Developer</option>
                <option value="mobile_designer">Mobile Designer</option>
            </optgroup>
            <optgroup label="Business">
                <option value="business_owner">Business Owner</option>
                <option value="freelancer">Freelancer</option>
            </optgroup> -->
                  </select>
                  <div class="section-title">
                    <input class="submit" type="submit" name="">
                </form>
            </div>

            </fieldset>
          </div>
      </div>

    <?php } ?>
  <?php endif; ?>
  </div>
    </section><!-- End App Features Section -->


  </main><!-- End #main -->

  <?php
  include "footer.php";
  ?>

  <a href="#" class="back-to-top"><i class="icofont-simple-up"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/jquery/jquery.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/jquery.easing/jquery.easing.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/owl.carousel/owl.carousel.min.js"></script>
  <script src="assets/vendor/venobox/venobox.min.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>
  <script type="text/javascript">
    $('#submit').prop("disabled", true);
    $('input:checkbox').click(function() {
      if ($(this).is(':checked')) {
        $('#submit').prop("disabled", false);
      } else {
        if ($('.checks').filter(':checked').length < 1) {
          $('#submit').attr('disabled', true);
        }
      }
    });
  </script>
</body>

</html>