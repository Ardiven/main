<?php
if (!isset($_SESSION)) {
    session_start();
}
include "../connect.php";
if (!isset($_SESSION['username'])) {
    header("location:../../../login.php");
} else if ($_SESSION['jenis'] != "astor") {
    header("location:../../../login.php?illegal=0");
}


// include "connect.php";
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
    <link rel='icon' href='../images/logo.png' type='images/logo.png' sizes='16x16'>

   <!-- Bootstrap 5.3.1 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">

    <!-- Custom Style -->
    <link href="../css/style.css" rel="stylesheet">

    <!-- jQuery (v3.6.0 - stable and compatible) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap Bundle JS (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-p5iZe3jVRtQO9hXOwupx5aFBpGp7R+4O6w5hDJxJ4BRwOnhXcQTRF/5S+XgJvZbs" crossorigin="anonymous"></script>

    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/fixedcolumns/4.3.0/css/fixedColumns.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">

    <!-- DataTables JS & Plugins -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/fixedcolumns/4.3.0/js/dataTables.fixedColumns.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>


    <style>
        /* body {
            background-image: url(background/green.png);
        } */
        th {
            text-align: center;
        }

        /* #content {
            position: relative;
            padding: 5px;
        } */

        /* #content .navbar-fixed-top {
            position: absolute;
        } */

        .navbar {
            /* padding: 15px; */
            width: 100%;
            background-image: url(../background/green.png);
        }

        /* .top {} */

        .nav {
            padding: 5px;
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
    <!-- <script src="js/bootstrap.min.js"></script> -->
    <link href="../fontawesome-free-5.10.1-web/fontawesome-free-5.10.1-web/css/all.css" rel="stylesheet">
    <!--load all styles -->
    <!-- <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet"> -->
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <img src="../images/logo.png" alt="Logo" class="img-fluid" style="width:50px; transform: translate(-25px, -12.5px);">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
      aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation" style="background-color:white;">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="../profile.php">Biodata</a></li>
        <li class="nav-item"><a class="nav-link" href="../daftar_ktb.php">Daftar KTB</a></li>
        <!--
        <li class="nav-item"><a class="nav-link" href="../informasi_astor.php">Informasi KTB</a></li>
        <li class="nav-item"><a class="nav-link" href="absensi.php">Presensi LEG</a></li>
        <li class="nav-item"><a class="nav-link" href="assessment.php">Assessment</a></li>
        -->
      </ul>
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="logout.php">Log Out</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Spacer agar tidak ketutupan navbar -->
<div style="margin-bottom:75px;"></div>
