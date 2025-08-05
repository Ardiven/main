<?php
if (!isset($_SESSION)) {
    session_start();
}
include "connect.php";
if (!isset($_SESSION['username'])) {
    header("location:../../login.php");
} else if ($_SESSION['jenis'] != "astor") {
    header("location:../../login.php?illegal=0");
}

$username = $_SESSION['username'];

$jurusan = substr($username, 0, 1);
// if ($username != 'c14230245' and $username != 'c14210129' and $username!='077312'){
//     header("location: maintaint.html");
//     exit;
// }

?>
<!DOCTYPE html>
<html>

<head>
    <title>HOPES</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel='icon' href='images/logo.png' type='images/logo.png' sizes='16x16'>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.16/css/jquery.dataTables.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/fixedcolumns/3.3.1/css/fixedColumns.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.flash.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.print.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>

    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/fixedcolumns/3.3.1/js/dataTables.fixedColumns.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Titillium+Web&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Titillium Web', sans-serif;
        }
        th {
            text-align: center;
        }
        .navbar {
            padding: 15px;
            width: 100%;
            background-image: url(background/green.png);
        }
        .nav {
            padding-left: 0px;
        }
        .form-group {
            text-align: left;
        }
        .form-control {
            transition: all 0.75s ease;
        }
        #totalNilai {
            transition: all 1s ease;
        }
        .form-control::-webkit-input-placeholder {
            /* WebKit, Blink, Edge */
            color: #888;
        }
        .form-control:-moz-placeholder {
            /* Mozilla Firefox 4 to 18 */
            color: #888;
        }
        .form-control::-moz-placeholder {
            /* Mozilla Firefox 19+ */
            color: #888;
        }
        .form-control:-ms-input-placeholder {
            /* Internet Explorer 10-11 */
            color: #888;
        }
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            margin: 0;
        }
    </style>
    <script src="js/bootstrap.min.js"></script>
    <link href="fontawesome-free-5.10.1-web/fontawesome-free-5.10.1-web/css/all.css" rel="stylesheet">
    <!--load all styles -->
    <!-- <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet"> -->
</head>

<body>
    <nav class="navbar navbar-default navbar-fixed-top" role="navigation">
        <div class="container top">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar" style="background-color:white;">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="index.php">
                    <img class='img-responsive' src="images/logo.png" style="width:50px; transform: translate(-25px, -12.5px);">
                </a>
            </div>
            <div id="navbar" class="navbar-collapse collapse">
                <ul class="nav navbar-nav">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="profile.php">Biodata</a></li>
                    <?php if ($jurusan != 'g'){
                      echo '<li><a href="daftar_ktb.php">Daftar KTB</a></li>';
                    } ?>
                    <!-- yg ini jgn diunhide -->
                    <!--<li><a href="daftar_ktb.php">Daftar KTB</a></li>-->
                    
                    <!-- kalo udh bole daftar ktb, ini diunhide juga, krn pgsd juga boleh liat ini, tp g bole akses daftar ktb -->
                    <!--<li><a href="informasi_astor.php">Informasi KTB</a></li>-->
                    <!--<li><a href="absensi/absensi.php">Presensi LEG</a></li>-->
                    <!--<li><a href="absensi/assessment.php">Assessment</a></li>-->
                    <!--<li><a href="penilaian_refleksi.php">Penilaian Refleksi</a></li>-->
                    <!--<li><a href="penilaian_leg.php">Penilaian LEG</a></li>-->
                    <?php if($username=='c14210129' or $username=="077312" or $username=='e12220164' or $username=="a11220003" or $username=='c14230245'){
                        echo '<li><a href="master/ktb_master.php">Master Data KTB</a></li>';
                    } ?>
                    <?php if($username=='c14230245' or $username=="e12220244" or $username == 'h14230044'){
                        echo '<li><a href="absensi/absensi.php">Presensi LEG</a></li>';
                        echo '<li><a href="absensi/assessment.php">Assessment</a></li>';
                    } ?>
                </ul>
                <ul class="nav navbar-nav navbar-right">
                    <li><a href="logout.php">Log Out</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div style='margin-bottom:75px;'>
    </div>