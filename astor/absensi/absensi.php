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
        $output .= "<option  value='" . $row['id'] . "' >" . strtoupper($row['nama']) . "</option>";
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
    <div class="container my-3 sm:pl-8 sm:pr-12 px-2 min-w-screen">
        <div class="">
            <p class="text-8xl font-bold text-[#F7AD1A]">Halo!</p>
            <p class="px-2 text-2xl lg:text-3xl lg:font-bold text-[#6E5A30]">Nama Panjang Astor</p>
            <p class="text-[#6E5A30] px-2">lorem ipsum, quia dolor sit, amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt, ut labore et dolore magnam aliquam quaerat voluptatem. </p>
        </div>
        <form method="POST" enctype="multipart/form-data" id="theForm">
            <div class="text-center my-6">
                <div class="relative inline-block sm:w-[371px] w-full">
                    <select id="sesi" class="text-[#6E5A30] appearance-none w-full h-[37px] bg-white border border-gray-300 px-4 pr-10 py-2 rounded shadow leading-tight focus:outline-none focus:shadow-outline text-center max-h-48 overflow-x-auto">
                        <option hidden selected value="default">Pilih Materi</option>
                        <?php echo getSesi($con); ?>
                    </select>
                    
                    <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-gray-700">
                        ▼
                    </div>
                </div>
            </div>
                <div class="mt-4 overflow-x-auto min-w-full flex justify-center items-center">
                    <table id="maba" class="min-w-max lg:min-h-96 w-full table-auto border-collapse border border-orange-300 text-sm text-left table-auto w-full ">
                        <thead>
                        <tr>
                            <th class="px-2 py-2 lg:text-2xl md:text-xl sm:text-lg text-xs border border-orange-300 bg-[#FEE17F] text-center">No</th>
                            <th class="px-2 py-2 lg:text-2xl md:text-xl sm:text-lg text-xs border border-orange-300 bg-[#F7AD1A] text-center">Nama</th>
                            <th class="px-2 py-2 lg:text-2xl md:text-xl sm:text-lg text-xs border border-orange-300 bg-[#FEE17F] text-center">NRP</th>
                            <th class="px-2 py-2 lg:text-2xl md:text-xl sm:text-lg text-xs border border-orange-300 bg-[#F7AD1A] text-center">Keterangan</th>
                        </tr>
                        </thead>
                        <tbody id="list" class="space-y-6"></tbody>
                    </table>
                </div>

                <div class="font-bold text-md py-4">
                    Upload file max. 2MB format jpg/png/pdf/rar/zip
                </div>

                <div class="mb-4">
                    <div class="upload-box relative bg-gray-300 rounded p-4 min-h-[80px] flex items-center">
                        <span class="text-gray-700 font-medium">Foto Awal LEG</span>
                        <button type="button" class="absolute top-2 right-2 bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm add-file-btn">
                            Add File
                        </button>
                        <input type="file" class="hidden file-input" accept=".jpg,.jpeg,.png,.pdf,.rar,.zip" required>
                        <div class="file-display hidden ml-4 text-sm text-gray-600"></div>
                    </div>
                </div>

                <!-- Foto Akhir LEG -->
                <div class="mb-4">
                    <div class="upload-box relative bg-gray-300 rounded p-4 min-h-[80px] flex items-center">
                        <span class="text-gray-700 font-medium">Foto Akhir LEG</span>
                        <button type="button" class="absolute top-2 right-2 bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm add-file-btn">
                            Add File
                        </button>
                        <input type="file" class="hidden file-input" accept=".jpg,.jpeg,.png,.pdf,.rar,.zip" required>
                        <div class="file-display hidden ml-4 text-sm text-gray-600"></div>
                    </div>
                </div>

                <!-- Foto Awal Susulan LEG -->
                <div class="mb-4">
                    <div class="upload-box relative bg-gray-300 rounded p-4 min-h-[80px] flex items-center">
                        <span class="text-gray-700 font-medium">Foto Awal Susulan LEG</span>
                        <button type="button" class="absolute top-2 right-2 bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm add-file-btn">
                            Add File
                        </button>
                        <input type="file" class="hidden file-input" accept=".jpg,.jpeg,.png,.pdf,.rar,.zip" multiple>
                        <div class="file-display hidden ml-4 text-sm text-gray-600"></div>
                    </div>
                </div>

                <!-- Foto Akhir Susulan LEG -->
                <div class="mb-4">
                    <div class="upload-box relative bg-gray-300 rounded p-4 min-h-[80px] flex items-center">
                        <span class="text-gray-700 font-medium">Foto Akhir Susulan LEG</span>
                        <button type="button" class="absolute top-2 right-2 bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm add-file-btn">
                            Add File
                        </button>
                        <input type="file" class="hidden file-input" accept=".jpg,.jpeg,.png,.pdf,.rar,.zip" multiple>
                        <div class="file-display hidden ml-4 text-sm text-gray-600"></div>
                    </div>
                </div>

                <!-- HTML form fields matching the original -->
                <div class="mb-3">
                    <label for="fileToUploadStart" class="block text-sm font-medium text-gray-700 mb-2">Upload file START (Max 2 MB - jpg / png / rar / zip)</label>
                    <input class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" 
                        type="file" id="fileToUploadStart" name="fileToUploadStart" required>
                    <div id="fileNameStart" class="text-xs text-gray-500 mt-1"></div>
                </div>

                <div class="mb-3">
                    <label for="fileToUploadFinish" class="block text-sm font-medium text-gray-700 mb-2">Upload file FINISH (Max 2 MB - jpg / png / rar / zip)</label>
                    <input class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" 
                        type="file" id="fileToUploadFinish" name="fileToUploadFinish" required>
                    <div id="fileNameFinish" class="text-xs text-gray-500 mt-1"></div>
                </div>

                <div class="mb-3">
                    <label for="fileToUploadSusulanStart" class="block text-sm font-medium text-gray-700 mb-2">Upload file SUSULAN START (Max 2 MB - jpg / png / rar / zip)</label>
                    <input class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" 
                        type="file" id="fileToUploadSusulanStart" name="fileToUploadSusulanStart[]" multiple>
                    <div id="fileNameSusulanStart" class="text-xs text-gray-500 mt-1"></div>
                </div>

                <div class="mb-3">
                    <label for="fileToUploadSusulanFinish" class="block text-sm font-medium text-gray-700 mb-2">Upload file SUSULAN FINISH (Max 2 MB - jpg / png / rar / zip)</label>
                    <input class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" 
                        type="file" id="fileToUploadSusulanFinish" name="fileToUploadSusulanFinish[]" multiple>
                    <div id="fileNameSusulanFinish" class="text-xs text-gray-500 mt-1"></div>
                </div>

                <!-- Warning Message -->
                <div class="text-center text-red-600 my-3">
                    <p>Validasi Presensi hanya satu kali. Mohon diteliti sebelum melakukan validasi.</p>
                </div>

                <!-- Submit Button -->
                <div class="grid">
                    <button type="submit" name="input_data" id="input_data" class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded w-full">
                        Submit
                    </button>
                </div>
            </form>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const uploadBoxes = document.querySelectorAll('.upload-box');
                
                uploadBoxes.forEach((box, index) => {
                    const addFileBtn = box.querySelector('.add-file-btn');
                    const fileInput = box.querySelector('.file-input');
                    const fileDisplay = box.querySelector('.file-display');
                    
                    // Add File button click
                    addFileBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        fileInput.click();
                    });
                    
                    // File input change
                    fileInput.addEventListener('change', function(e) {
                        const files = Array.from(e.target.files);
                        
                        if (files.length > 0) {
                            // Validate file size
                            const invalidFiles = files.filter(file => file.size > 2 * 1024 * 1024);
                            if (invalidFiles.length > 0) {
                                alert('Beberapa file melebihi batas 2MB');
                                return;
                            }
                            
                            // Display file names
                            if (files.length === 1) {
                                fileDisplay.textContent = `Selected: ${files[0].name}`;
                            } else {
                                fileDisplay.textContent = `Selected: ${files.length} files`;
                            }
                            fileDisplay.classList.remove('hidden');
                        } else {
                            fileDisplay.classList.add('hidden');
                        }
                    });
                });

                // Form submission
                document.getElementById('uploadForm').addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    // Get all required file inputs (first two are required)
                    const requiredInputs = document.querySelectorAll('.file-input[required]');
                    let allRequiredFilled = true;
                    
                    requiredInputs.forEach(input => {
                        if (!input.files || input.files.length === 0) {
                            allRequiredFilled = false;
                        }
                    });

                    if (!allRequiredFilled) {
                        alert('Mohon upload semua file yang diperlukan!');
                        return;
                    }

                    // Show loading state
                    const submitBtn = document.getElementById('input_data');
                    submitBtn.textContent = 'Uploading...';
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-50');
                    
                    // Simulate upload
                    setTimeout(() => {
                        alert('File berhasil diupload!');
                        submitBtn.textContent = 'Submit';
                        submitBtn.disabled = false;
                        submitBtn.classList.remove('opacity-50');
                    }, 2000);
                });

                // Handle the original form inputs as well
                const originalInputs = ['fileToUploadStart', 'fileToUploadFinish', 'fileToUploadSusulanStart', 'fileToUploadSusulanFinish'];
                
                originalInputs.forEach(inputId => {
                    const input = document.getElementById(inputId);
                    const nameDiv = document.getElementById('fileName' + inputId.replace('fileToUpload', ''));
                    
                    if (input && nameDiv) {
                        input.addEventListener('change', function(e) {
                            const files = Array.from(e.target.files);
                            if (files.length > 0) {
                                if (files.length === 1) {
                                    nameDiv.textContent = files[0].name;
                                } else {
                                    nameDiv.textContent = `${files.length} files selected`;
                                }
                            } else {
                                nameDiv.textContent = '';
                            }
                        });
                    }
                });
            });
        </script>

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