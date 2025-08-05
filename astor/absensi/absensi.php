<?php
require "../../connect.php";
include "../../header.php";
if (!isset($_SESSION)) {
    session_start();
}
$_SESSION['id_kelompok'] = 1;
$_SESSION['username'] = 'c14230245';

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
        $output .= "<option  value='" . $row['id'] . "' dir='ltr'>" . strtoupper($row['nama']) . "</option>";
    }
    return $output;
}
?>
<html>



<body>
    <?php //include('assets/tablestyle.php'); 
    ?>
    <!-- Modal -->
    <!-- <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modalLabel">Modal Title</h4>
            </div>
            <div id="isi" class="modal-body"> -->
                <!-- Modal content -->
            <!-- </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
            </div>
            </div>
        </div>
    </div> -->

    <!-- Form Section -->
    <div class="container my-3 px-8 min-w-screen">
        <div class="">
            <p class="text-8xl font-bold text-[#F7AD1A]">Halo!</p>
            <p class="px-2 text-2xl lg:text-3xl lg:font-bold text-[#6E5A30]">Nama Panjang Astor</p>
            <p class="text-[#6E5A30] px-2">lorem ipsum, quia dolor sit, amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt, ut labore et dolore magnam aliquam quaerat voluptatem. </p>
        </div>
        <form method="POST" enctype="multipart/form-data" id="theForm">
        
        <div class="text-center my-6">
            <div class="relative inline-block w-[371px]">
                <select id="sesi" class="text-[#6E5A30] block appearance-none w-full h-[37px] bg-white border border-gray-300 px-4 pr-10 py-2 rounded shadow leading-tight focus:outline-none focus:shadow-outline text-center">
                    <option hidden selected value="default">Pilih Materi</option>
                    <?php echo getSesi($con); ?>
                </select>

                <!-- Icon panah di ujung kanan -->
                <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-gray-700">
                    ▼
                </div>
            </div>
        </div>

        <!-- <script>
            const select = document.getElementById("sesi");

            function updateBackground() {
                if (select.value === "default") {
                select.classList.remove("bg-white");
                select.classList.add("bg-red-500", "text-white");
                } else {
                select.classList.remove("bg-red-500", "text-white");
                select.classList.add("bg-white", "text-black");
                }
            }

            // Set saat load
            updateBackground();

            // Update saat berubah
            select.addEventListener("change", updateBackground);
            </script> -->


        <div class="mt-4 overflow-x-auto min-w-full flex justify-center items-center">
            <table id="maba" class="min-w-max lg:min-h-96 w-full table-auto border-collapse border border-orange-300 text-sm text-left table-auto w-full ">
                <thead>
                <tr>
                    <th class="px-4 py-2 text-2xl border border-orange-300 bg-[#FEE17F] text-center">No</th>
                    <th class="px-4 py-2 text-2xl border border-orange-300 bg-[#F7AD1A] text-center">Nama</th>
                    <th class="px-4 py-2 text-2xl border border-orange-300 bg-[#FEE17F] text-center">NRP</th>
                    <th class="px-4 py-2 text-2xl border border-orange-300 bg-[#F7AD1A] text-center">Keterangan</th>
                </tr>
                </thead>
                <tbody id="list" class="space-y-6"></tbody>
            </table>
            </div>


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