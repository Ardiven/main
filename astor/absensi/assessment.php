<?php
require "../connect.php";
include "header.php";
if (!isset($_SESSION)) {
    session_start();
}

// CEK KELOMPOK WGG
if (!isset($_SESSION['id_kelompok'])) {
    header('location: ../index.php?stat=3');
} else if ($_SESSION['id_kelompok'] == 0) {
    header('location: ../home.php?stat=1');
}


function getSesi($con)
{
    $output = '';
    $getSesi = mysqli_query($con, "SELECT * FROM `jadwal_materi_eeg` WHERE status > 0");
    while ($row = mysqli_fetch_assoc($getSesi)) {
        $output .= "<option value='" . $row['id'] . "'>" . strtoupper($row['nama']) . "</option>";
    }
    return $output;
}
?>
<html>

<head>
    <title>Assessment</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script> -->

    <!-- <script src="ckeditor/ckeditor.js"></script> -->

    <script>
        $(document).ready(function() {

            $('#maba').prop('hidden', true);
            $('#input_data').prop('hidden', true);
            //tambahan
            $('#done').prop('hidden', true);
            $('#sectable').prop('hidden', true);
            $('#formastor').prop('hidden', true);

            $('#sesi').change(function() {
                $('#maba').prop('hidden', false);
                $('#input_data').prop('hidden', false);
                //tambahan
                $('#sectable').prop('hidden', false);

                var sesi = $(this).val();
                var kelompok = <?= $_SESSION['id_kelompok']; ?>;
                var dataku = "kelompok=" + kelompok + "&sesi=" + sesi;
                // alert(kelompok);
                // alert(sesi);
                $.ajax({
                    url: 'assessment_ajax.php',
                    type: 'POST',
                    data: dataku,
                    success: function(result) {
                        //tambahan pake dot(.) karena pake json
                        
                        if (result.b == "show") {
                            $('#sectable').prop('hidden', true);
                            $('#formastor').prop('hidden', true);
                            $('#done').prop('hidden', false);
                            
                        } else {
                            $('#done').prop('hidden', true);
                            $('#sectable').prop('hidden', false);
                            $('#formastor').prop('hidden', false);
                            
                        }
                        // $('#list').html(result.a);
                        
                    },
                    error: function() {
                        alert('error');
                        //tambahan
                        $('#sectable').prop('hidden', true);
                    }
                });
            });
        });
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Titillium+Web&display=swap" rel="stylesheet">
    <style>
        /* * {
            background-image: url(../background/green.png);
        } */
        body {
            font-family: 'Titillium Web', sans-serif;
            background-image: url(../background/green.png);
        }
        h1 {
            font-weight: bold;
        }
        .container2 {
            /*width: 70vw;*/
            margin-left: 15px;
            margin-right: 15px;
            height: 450px;
            /*background-color: #03254c;*/
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td,th {
            padding: 6px;
            border: 1px solid #ccc;
            text-align: left;
        }
        textarea {
            width: 100%;
            border-collapse: collapse;
        }
        #sesi {
            margin-top: 10px;
            margin-bottom: 10px;
        }
        #maba {
            margin-top: 10px;
        }
        .form-group {
            font-weight: normal;
        }
        .redfont {
            font-weight: bold;
            color: #8A171A;
        }
        input[type="range"] {
            width: 50vw;
            height: 6px;
            -webkit-appearance: none;
            background-color: black;
            border-radius: 6px;
            outline: none;
            margin-top: 60px;
        }
        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            height: 30px;
            width: 30px;
            background-color: black;
            border-radius: 50%;
            box-shadow: 8px 10px 9px rgba(0, 0, 0, 0.1);
        }
        .material-icons {
            font-size: 130px;
            color: #3fcad8;
        }
        @media only screen and (max-width: 760px),
        (min-device-width: 768px) and (max-device-width: 1024px) {
            table,thead,tbody,th,td,tr,textarea {
                display: block;
            }
            thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }
            tr {
                border: 1px solid black;
            }
            td {
                border: none;
                border-bottom: 1px solid #eee;
                position: relative;
                padding-left: 50%;
            }
            td:before {
                position: absolute;
                top: 6px;
                left: 6px;
                width: 45%;
                padding-right: 10px;
                white-space: nowrap;
            }
            textarea {
                border: none;
                border-bottom: 1px solid #eee;
                position: relative;
            }
            #nama {
                font-weight: bold;
                color: #8A171A;
            }
        }
    </style>
</head>
<body>
    <?php //include('assets/tablestyle.php'); 
    ?>
    <div class="container">
        <h1>Self Assessment</h1>
        <form action="assessment_submit.php" method="POST" onSubmit="return confirm('Apakah validasi anda sudah benar?')">
            <div class="row my-3">
                <div class="col-md-12 col-sm-12 my-3">
                    <select class="form-control" id="sesi" name="sesi">
                        <option hidden>Pilih Materi</option>
                        <?php echo getSesi($con); ?>
                    </select>
                </div>
                <div class="col-md-12 col-sm-12 my-2">

                    <div id="done" class="card" style="border: solid; border-color: black; border-width: 0.2px; padding: 10px; margin-bottom: 15px;">
                        <h4>Anda sudah mengisi Self Assessment di materi ini</h4>
                    </div>

                    <div id="formastor" class="card" style="border: solid; border-color: black; border-width: 0.2px; padding: 10px; margin-bottom: 15px;">
                        <div class="card-body">
                            <form>
                                <div class="row">
                                    <div class="container2" style="margin-bottom: -45px; padding-top: -30px;">
                                        <div class="text-center" style="margin-top: -100px; padding-bottom: 30px;">
                                            <h2>Halo, bagaimana perasaanmu di materi ini? &#128512;</h2>
                                        </div>
                                        <i class="material-icons" id="emoji">
                                            sentiment_satisfied
                                        </i>
                                        <!-- <span style='font-size:150px;'>&#128512;</span> -->
                                        <input type="range" min="0" max="4" value="2" id="slidermood" name="slidermood" required>
                                    </div>

                                    <div class="col-md-12" style="margin-bottom: 50px;">
                                        <div class="form-group">
                                            <label for="formGroupExampleInput">Gimana nih LE hari ini? Mau cerita?</label>
                                            <textarea class="form-control" id="ceritadeep" name="ceritadeep"></textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <span class="redfont">
                                            <h4><strong>Persiapan Pribadi</strong></h4>
                                        </span><br>

                                        <div class="form-group">
                                            <label for="formGroupExampleInput">1. Saya merasa telah mempersiapkan diri dengan baik (Penilaian : 1-4)</label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="radiopribadi1" id="pribadi1_1" value="1" required>
                                                <label class="form-check-label" for="pribadi1_1">1 (Kurang Baik)</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="radiopribadi1" id="pribadi1_2" value="2" required>
                                                <label class="form-check-label" for="pribadi1_2">2</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="radiopribadi1" id="pribadi1_3" value="3" required>
                                                <label class="form-check-label" for="pribadi1_3">3</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="radiopribadi1" id="pribadi1_4" value="4" required>
                                                <label class="form-check-label" for="pribadi1_4">4 (Sangat Baik)</label>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="formGroupExampleInput">2. Berapa lama persiapan pribadi? (selain briefing dan KTB) <i>jawaban dalam menit</i></label>
                                            <input type="number" class="form-control" id="pribadi2" name="pribadi2" placeholder="Dalam menit" required>
                                        </div>

                                        <br><span class="redfont">
                                            <h4><strong>Diskusi Kelompok</strong></h4>
                                        </span><br>

                                        <div class="form-group">
                                            <label for="formGroupExampleInput">1. Saya merasa sudah menyampaikan materi dengan komunikatif (Penilaian : 1-4)</label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="radiokelompok1" id="kelompok1_1" value="1" required>
                                                <label class="form-check-label" for="kelompok1_1">1</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="radiokelompok1" id="kelompok1_2" value="2" required>
                                                <label class="form-check-label" for="kelompok1_2">2</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="radiokelompok1" id="kelompok1_3" value="3" required>
                                                <label class="form-check-label" for="kelompok1_3">3</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="radiokelompok1" id="kelompok1_4" value="4" required>
                                                <label class="form-check-label" for="kelompok1_4">4</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="formGroupExampleInput">2. Menurut saya kelompok <?= $_SESSION['nama_kelompok']; ?> terlibat dalam diskusi secara aktif dan konstruktif (Penilaian : 1-4)</label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="radiokelompok2" id="kelompok2_1" value="1" required>
                                                <label class="form-check-label" for="kelompok2_1">1</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="radiokelompok2" id="kelompok2_2" value="2" required>
                                                <label class="form-check-label" for="kelompok2_2">2</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="radiokelompok2" id="kelompok2_3" value="3" required>
                                                <label class="form-check-label" for="kelompok2_3">3</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="radiokelompok2" id="kelompok2_4" value="4" required>
                                                <label class="form-check-label" for="kelompok2_4">4</label>
                                            </div>
                                        </div>

                                        <br><span class="redfont">
                                            <h4><strong>Performa</strong></h4>
                                        </span><br>

                                        <div class="form-group">
                                            <label for="formGroupExampleInput">1. Saya merasa tujuan materi LE hari ini tercapai (Penilaian : 1-4)</label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="radioperforma1" id="performa1_1" value="1" required>
                                                <label class="form-check-label" for="performa1_1">1</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="radioperforma1" id="performa1_2" value="2" required>
                                                <label class="form-check-label" for="performa1_2">2</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="radioperforma1" id="performa1_3" value="3" required>
                                                <label class="form-check-label" for="performa1_3">3</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="radioperforma1" id="performa1_4" value="4" required>
                                                <label class="form-check-label" for="performa1_4">4</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="formGroupExampleInput">2. Saya merasa sudah menyampaikan materi LE sesuai dengan tujuannya (Penilaian : 1-4)</label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="radioperforma2" id="performa2_1" value="1" required>
                                                <label class="form-check-label" for="performa2_1">1</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="radioperforma2" id="performa2_2" value="2" required>
                                                <label class="form-check-label" for="performa2_2">2</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="radioperforma2" id="performa2_3" value="3" required>
                                                <label class="form-check-label" for="performa2_3">3</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="radioperforma2" id="performa2_4" value="4" required>
                                                <label class="form-check-label" for="performa2_4">4</label>
                                            </div>
                                        </div>

                                        <br><span class="redfont">
                                            <h4><strong>Kesulitan / masalah yang dihadapi</strong></h4>
                                        </span><br>

                                        <div class="form-group">
                                            <label for="formGroupExampleInput">1. Kesulitan yang dialami:</label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="inlineCheckbox1" value="check1">
                                                <label class="form-check-label" for="inlineCheckbox1">a. Fasilitas ruangan</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="inlineCheckbox2" value="check2">
                                                <label class="form-check-label" for="inlineCheckbox2">b. Ice breaker</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="inlineCheckbox3" value="check3">
                                                <label class="form-check-label" for="inlineCheckbox3">c. Interaksi dengan maba</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="inlineCheckbox4" value="check4">
                                                <label class="form-check-label" for="inlineCheckbox4">d. Membawakan materi LE</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="inlineCheckbox5" value="check5">
                                                <label class="form-check-label" for="inlineCheckbox5">e. Susah membangun diskusi</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="inlineCheckbox6" value="check6">
                                                <label class="form-check-label" for="inlineCheckbox6">f. Tidak diperhatikan maba</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="inlineCheckbox7" value="check7">
                                                <label class="form-check-label" for="inlineCheckbox7">g. Susah memutar video (jika ada)</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="inlineCheckbox8" value="check8">
                                                <label class="form-check-label" for="inlineCheckbox8">h. Yang lainnya</label>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="formGroupExampleInput">2. Ceritakan kesulitan yang kamu alami selama melaksanakan LE hari ini (Essay) (tidak wajib)</label>
                                            <textarea class="form-control" id="kesulitan2" name="kesulitan2"></textarea required>
                                        </div>
                                        
                                        <!--<div class="form-group">-->
                                        <!--    <label for="formGroupExampleInput">3. Apakah ada kekhawatiran tertentu untuk LE kedepannya?</label>-->
                                        <!--    <textarea class="form-control" id="kesulitan3" name="kesulitan3"></textarea>-->
                                        <!--</div>-->
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>


                    <table id="sectable" class="table table-dark table-bordered">
                        <tbody>
                            <!-- <tr>
							<td> Berita Acara Sekret: </td><td colspan=3><textarea name="comment" id="comment" rows="6" cols="140"></textarea></td>
						</tr>
						<tr>
							<td> Berita Acara Keamanan: </td><td colspan=3><textarea name="berita_acara" id="berita_acara" rows="6" cols="140"></textarea></td>
						</tr> -->

                            <tr>
                                <td colspan="4">
                                    <div class="text-center">
                                        <p style="color:red">Validasi Assessment hanya 1x. Mohon diteliti sebelum melakukan validasi</p>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="4">
                                    <div class="text-center">
                                        <input type="submit" name="input_data" id="input_data" class="btn btn-info btn-block" value="Submit" />
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </form>
    </div>
</body>
</head>
<script>
    var slider = document.getElementById("slidermood");
    var emoji = document.getElementById("emoji");
    var emoticons = ["mood_bad",
        "sentiment_very_dissatisfied",
        "sentiment_satisfied",
        "sentiment_satisfied_alt",
        "sentiment_very_satisfied"
    ];

    slider.oninput = function() {
        emoji.innerHTML = emoticons[slider.value];
    }
    // CKEDITOR.replace('comment');
    // CKEDITOR.replace('berita_acara');
</script>

</html>