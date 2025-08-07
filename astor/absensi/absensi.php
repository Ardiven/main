<?php
require "../../connect.php";
include "../../header.php";
if (!isset($_SESSION)) {
    session_start();
}
$_SESSION['id_kelompok'] = 1;
$_SESSION['username'] = 'c14230245';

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
    <!-- Form Section -->
    <div class="container mx-auto my-3 px-4 sm:px-8 lg:px-12 max-w-full">
        <div class="mb-6">
            <p class="text-4xl sm:text-6xl lg:text-8xl font-bold text-[#F7AD1A] break-words">Halo!</p>
            <p class="px-2 text-xl sm:text-2xl lg:text-3xl lg:font-bold text-[#6E5A30] break-words">Nama Panjang Astor</p>
            <p class="text-[#6E5A30] px-2 break-words">lorem ipsum, quia dolor sit, amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt, ut labore et dolore magnam aliquam quaerat voluptatem.</p>
        </div>
        
        <form method="POST" enctype="multipart/form-data" id="theForm">
            <div class="text-center my-6">
                <div class="relative inline-block w-full max-w-[371px]">
                    <select id="sesi" class="text-[#6E5A30] appearance-none w-full h-[37px] bg-white border border-gray-300 px-4 pr-10 py-2 rounded shadow leading-tight focus:outline-none focus:shadow-outline text-center">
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

            <div class="font-bold text-sm md:text-base py-4">
                Upload file max. 2MB format jpg/png/pdf/rar/zip
            </div>

            <!-- Upload sections -->
            <div class="mb-4">
                <div class="upload-box relative bg-gray-300 rounded p-4 min-h-[80px] flex flex-col sm:flex-row items-start sm:items-center">
                    <span class="text-gray-700 font-medium mb-2 sm:mb-0 flex-1">Foto Awal LEG</span>
                    <button type="button" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm add-file-btn">
                        Add File
                    </button>
                    <input type="file" class="hidden file-input" accept=".jpg,.jpeg,.png,.pdf,.rar,.zip" required>
                    <div class="file-display hidden mt-2 sm:mt-0 sm:ml-4 text-sm text-gray-600 break-all"></div>
                </div>
            </div>

            <div class="mb-4">
                <div class="upload-box relative bg-gray-300 rounded p-4 min-h-[80px] flex flex-col sm:flex-row items-start sm:items-center">
                    <span class="text-gray-700 font-medium mb-2 sm:mb-0 flex-1">Foto Akhir LEG</span>
                    <button type="button" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm add-file-btn">
                        Add File
                    </button>
                    <input type="file" class="hidden file-input" accept=".jpg,.jpeg,.png,.pdf,.rar,.zip" required>
                    <div class="file-display hidden mt-2 sm:mt-0 sm:ml-4 text-sm text-gray-600 break-all"></div>
                </div>
            </div>

            <div class="mb-4">
                <div class="upload-box relative bg-gray-300 rounded p-4 min-h-[80px] flex flex-col sm:flex-row items-start sm:items-center">
                    <span class="text-gray-700 font-medium mb-2 sm:mb-0 flex-1">Foto Awal Susulan LEG</span>
                    <button type="button" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm add-file-btn">
                        Add File
                    </button>
                    <input type="file" class="hidden file-input" accept=".jpg,.jpeg,.png,.pdf,.rar,.zip" multiple>
                    <div class="file-display hidden mt-2 sm:mt-0 sm:ml-4 text-sm text-gray-600 break-all"></div>
                </div>
            </div>

            <div class="mb-4">
                <div class="upload-box relative bg-gray-300 rounded p-4 min-h-[80px] flex flex-col sm:flex-row items-start sm:items-center">
                    <span class="text-gray-700 font-medium mb-2 sm:mb-0 flex-1">Foto Akhir Susulan LEG</span>
                    <button type="button" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm add-file-btn">
                        Add File
                    </button>
                    <input type="file" class="hidden file-input" accept=".jpg,.jpeg,.png,.pdf,.rar,.zip" multiple>
                    <div class="file-display hidden mt-2 sm:mt-0 sm:ml-4 text-sm text-gray-600 break-all"></div>
                </div>
            </div>
            
            <!-- Submit Button -->
            <div class="flex justify-center py-8">
                <button type="submit" name="input_data" id="input_data" class="bg-[#F7AD1A] text-white font-semibold py-4 px-4 rounded-xl w-full max-w-[367px] text-xl sm:text-3xl">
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
                
                addFileBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    fileInput.click();
                });
                
                fileInput.addEventListener('change', function(e) {
                    const files = Array.from(e.target.files);
                    
                    if (files.length > 0) {
                        const invalidFiles = files.filter(file => file.size > 2 * 1024 * 1024);
                        if (invalidFiles.length > 0) {
                            alert('Beberapa file melebihi batas 2MB');
                            return;
                        }
                        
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
        });
    </script>

    <script>
        $(document).ready(function() {
            var ajaxCall;
            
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
            $('#sectable').prop('hidden', true);
            $('#formastor').prop('hidden', true);

            $('#sesi').change(function() {
                $('#maba').prop('hidden', false);
                $('#input_data').prop('hidden', false);
                $('#sectable').prop('hidden', false);

                var sesi = $(this).val();
                var kelompok = <?= $_SESSION['id_kelompok']; ?>;
                var dataku = "kelompok=" + kelompok + "&sesi=" + sesi;
                $.ajax({
                    url: 'absensi_ajax.php',
                    type: 'POST',
                    data: dataku,
                    success: function(result) {
                        if (result.b == "show") {
                            $('#sectable').prop('hidden', true);
                        } else {
                            $('#sectable').prop('hidden', false);
                        }
                        $('#list').html(result.a);
                    },
                    error: function(res) {
                        alert(res.statusText);
                        $('#sectable').prop('hidden', true);
                    }
                });
            });
        });
    </script>
</body>
</html>