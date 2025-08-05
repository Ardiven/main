<?php
require "../../connect.php";
include "../../header.php";
if (!isset($_SESSION)) {
    session_start();
}

echo $_SESSION['username'];
$_SESSION['id_kelompok'] = 1;

// CEK KELOMPOK WGG
// if (!isset($_SESSION['id_kelompok'])) {
//     header('location: ../index.php?stat=3');
// } else if ($_SESSION['id_kelompok'] == 0) {
//     header('location: ../home.php?stat=1');
// }


function getSesi($con)
{
    $output = '';
    $getSesi = mysqli_query($con, "SELECT * FROM `jadwal_materi_eeg` WHERE status >0");
    while ($row = mysqli_fetch_assoc($getSesi)) {
        $output .= "<option value='" . $row['id'] . "'>" . strtoupper($row['nama']) . "</option>";
    }
    return $output;
}
?>
<html>



<body>
    <?php //include('assets/tablestyle.php'); 
    ?>
    <!-- Modal -->
    <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modalLabel">Modal Title</h4>
            </div>
            <div id="isi" class="modal-body">
                <!-- Modal content -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
            </div>
            </div>
        </div>
    </div>

    <!-- Form Section -->
    <div class="container my-5">
        <h1 class="mb-4">Presensi LEG</h1>
        <form method="POST" enctype="multipart/form-data" id="theForm">
            <div class="mb-3">
                <select class="form-select" id="sesi" name="sesi" required>
                    <option hidden selected>Pilih Materi</option>
                    <?php echo getSesi($con); ?>
                </select>
            </div>

            <table id="maba" class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>NRP</th>
                        <th>Name</th>
                        <th>Kehadiran</th>
                    </tr>
                </thead>
                <tbody id="list"></tbody>
            </table>

            <div class="mb-3">
                <label for="fileToUploadStart" class="form-label">Upload file START (Max 2 MB - jpg / png / rar / zip)</label>
                <input class="form-control" type="file" id="fileToUploadStart" name="fileToUploadStart" required>
                <div id="fileNameStart" class="form-text mt-1"></div>
            </div>

            <div class="mb-3">
                <label for="fileToUploadFinish" class="form-label">Upload file FINISH (Max 2 MB - jpg / png / rar / zip)</label>
                <input class="form-control" type="file" id="fileToUploadFinish" name="fileToUploadFinish" required>
                <div id="fileNameFinish" class="form-text mt-1"></div>
            </div>

            <div class="mb-3">
                <label for="fileToUploadSusulanStart" class="form-label">Upload file SUSULAN START (Max 2 MB - jpg / png / rar / zip)</label>
                <input class="form-control" type="file" id="fileToUploadSusulanStart" name="fileToUploadSusulanStart[]" multiple>
                <div id="fileNameSusulanStart" class="form-text mt-1"></div>
            </div>

            <div class="mb-3">
                <label for="fileToUploadSusulanFinish" class="form-label">Upload file SUSULAN FINISH (Max 2 MB - jpg / png / rar / zip)</label>
                <input class="form-control" type="file" id="fileToUploadSusulanFinish" name="fileToUploadSusulanFinish[]" multiple>
                <div id="fileNameSusulanFinish" class="form-text mt-1"></div>
            </div>

            <div class="text-center text-danger my-3">
                <p>Validasi Presensi hanya satu kali. Mohon diteliti sebelum melakukan validasi.</p>
            </div>

            <div class="d-grid">
                <button type="submit" name="input_data" id="input_data" class="btn btn-info">Submit</button>
            </div>
        </form>
    </div>
</body>
<script>
    $(document).ready(function() {
        var ajaxCall;
        // var isiResponse;
        // var functionCompleted;
        const regis = function(formData) {
            if (ajaxCall != null) ajaxCall.abort();

            ajaxCall = $.ajax({
                url: "absensi_submit.php",
                type: 'POST',
                data: formData,
                success: function(res) {
                    console.log(formData);
                    alert(res);
                    if (res == "Pengisian presensi berhasil!"){
                        document.location.href = 'assessment.php';
                    
                    } else {
                        $("#input_data").html("Submit");
                        $("#input_data").css("pointer-events", "visible");
                    
                    }

                },
                error: function(res) {
                    console.log(res)
                    document.location.href = 'absensi.php';
                },
                cache: false,
                contentType: false,
                processData: false
            });
        }

        $("#theForm").submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            var c = confirm("Apakah validasi anda sudah benar?");
            if (c) {
                $("#input_data").html("Submitting...");
                $("#input_data").css("pointer-events", "none");
                regis(formData);
            }
        });

        $('#maba').prop('hidden', true);
        $('#input_data').prop('hidden', true);
        //tambahan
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
            $.ajax({
                url: 'absensi_ajax.php',
                type: 'POST',
                data: dataku,
                // console.log(dataku);
                success: function(result) {
                    //tambahan pake dot(.) karena pake json
                    if (result.b == "show") {
                        $('#sectable').prop('hidden', true);
                        // $('#formastor').prop('hidden', true);
                    } else {
                        $('#sectable').prop('hidden', false);
                        // $('#formastor').prop('hidden', false);
                    }
                    $('#list').html(result.a);
                },
                error: function(res) {
                    alert(res.statusText);
                
                    //tambahan
                    $('#sectable').prop('hidden', true);
                }
            });
        });
    });
        $functionCompleted = true;
</script>
<script>
        // var functionCompleted = <?php echo $functionCompleted ? 'true' : 'false'; ?>;
        // if (functionCompleted) {
        //     console.log("masuk")
        //     $(document).ready(function () {
        //         $("#isi").append("<p><?php echo $isiResponse; ?></p>")
        //         $("#myModal").modal("show");
        //     });
        // }
    $(".custom-file-input").on("change", function() {
        var fileName = $(this).val().split("\\").pop();
        fileName = '<br><ul class="list-group"><li class="list-group-item" style="background:rgba(0,0,0,.5); color:white">' + fileName + '</li></ul>';
        $(this).siblings(".custom-file-label").addClass("selected").html("Choose other file");
        $(this).parent().next().html(fileName);
    });

    $("#fileToUploadSusulanStart").on("change", function() {
        var input = document.getElementById('fileToUploadSusulanStart');
        var output = document.getElementById('fileNameSusulanStart');
        var children = "";
        for (var i = 0; i < input.files.length; ++i) {
            children += '<li class="list-group-item" style="background:rgba(0,0,0,.5); color:white">' + input.files.item(i).name + '</li>';
        }
        output.innerHTML = '<br><ul class="list-group">' + children + '</ul>';
        $(this).siblings(".custom-file-label").addClass("selected").html("Choose other files");
    });

    $("#fileToUploadSusulanFinish").on("change", function() {
        var input = document.getElementById('fileToUploadSusulanFinish');
        var output = document.getElementById('fileNameSusulanFinish');
        var children = "";
        for (var i = 0; i < input.files.length; ++i) {
            children += '<li class="list-group-item" style="background:rgba(0,0,0,.5); color:white">' + input.files.item(i).name + '</li>';
        }
        output.innerHTML = '<br><ul class="list-group">' + children + '</ul>';
        $(this).siblings(".custom-file-label").addClass("selected").html("Choose other files");
    });



    // CKEDITOR.replace('comment');
    // CKEDITOR.replace('berita_acara');
</script>

</html>