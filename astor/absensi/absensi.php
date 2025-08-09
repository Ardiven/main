<?php
require "../../connect.php";
include "../../header.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session if not already started
if (!isset($_SESSION)) {
    session_start();
}

if (!isset($_SESSION['username']) || $_SESSION['jenis'] != "astor") {
    // header("location: http://tps.petra.ac.id/login.php?illegal=0");
    echo "<script>alert('Session tidak valid. Silakan login kembali.'); window.location.href = 'login.php';</script>";
    exit;
}else{
    $row = mysqli_fetch_array(mysqli_query($con, "SELECT id, nrp, nama, id_kelompok FROM astor WHERE nrp = '" . $_SESSION['username'] . "'"));
    $_SESSION['id_kelompok'] = $row['id_kelompok'];
}
// $_SESSION['id_kelompok'] = 1;
// Session validation - uncomment these when ready to use
if (!isset($_SESSION['id_kelompok']) || $_SESSION['id_kelompok'] == 0) {
    echo "<script>alert('Session id kelompok tidak valid. Silakan login kembali.'); window.location.href = 'login.php';</script>";
    exit;
}

// For testing - remove these in production

// $_SESSION['username'] = 'c14230245';

function getSesi($con)
{
    $output = '';
    $getSesi = mysqli_query($con, "SELECT * FROM `jadwal_materi_eeg` WHERE status > 0 ORDER BY id");
    
    if (!$getSesi) {
        return '<option value="">Error loading sessions</option>';
    }
    
    while ($row = mysqli_fetch_assoc($getSesi)) {
        $output .= "<option value='" . htmlspecialchars($row['id']) . "'>" . 
                   htmlspecialchars(strtoupper($row['nama'])) . "</option>";
    }
    return $output;
}



?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi LEG</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .file-display {
            word-break: break-all;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="container mx-auto my-3 px-4 sm:px-8 lg:px-12 max-w-full">
        <!-- Header Section -->
        <div class="mb-6">
            <div class="text-4xl sm:text-6xl lg:text-8xl font-bold text-[#F7AD1A] break-words">Halo!</div>
            <div class="px-2 text-xl sm:text-2xl lg:text-3xl lg:font-bold text-[#6E5A30] break-words">
                <?php echo isset($_SESSION['nama']) ? htmlspecialchars($_SESSION['nama']) : 'Astor'; ?>
            </div>
            <div class="text-[#6E5A30] px-2 break-words">
                Silakan pilih materi dan isi data absensi mahasiswa baru dengan lengkap.
            </div>
        </div>
        
        <form method="POST" enctype="multipart/form-data" id="theForm">
            <!-- Session Selection -->
            <div class="text-center my-6">
                <div class="relative inline-block w-full max-w-[371px]">
                    <select name="sesi" id="sesi" class="text-[#6E5A30] appearance-none w-full h-[37px] bg-white border border-gray-300 px-4 pr-10 py-2 rounded shadow leading-tight focus:outline-none focus:shadow-outline text-center" required>
                        <option value="" selected>Pilih Materi</option>
                        <?php echo getSesi($con); ?>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-gray-700">
                        ▼
                    </div>
                </div>
            </div>
            
            <!-- Student List Table -->
            <div class="mt-4 overflow-x-auto min-w-full flex justify-center items-center pb-8" id="tableContainer" style="display: none;">
                <table id="maba" class="min-w-max lg:min-h-96 w-full table-auto border-collapse border border-orange-300 text-sm text-left">
                    <thead>
                        <tr>
                            <th class="px-2 py-2 lg:text-2xl md:text-xl sm:text-lg text-xs border border-orange-300 bg-[#FEE17F] text-center">No</th>
                            <th class="px-2 py-2 lg:text-2xl md:text-xl sm:text-lg text-xs border border-orange-300 bg-[#F7AD1A] text-center">Nama</th>
                            <th class="px-2 py-2 lg:text-2xl md:text-xl sm:text-lg text-xs border border-orange-300 bg-[#FEE17F] text-center">NRP</th>
                            <th class="px-2 py-2 lg:text-2xl md:text-xl sm:text-lg text-xs border border-orange-300 bg-[#F7AD1A] text-center">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody id="list"></tbody>
                </table>
            </div>

            <!-- Upload Instructions -->
            <div class="font-bold text-sm md:text-4xl py-8" id="uploadInstructions" style="display: none;">
                Upload file max. 2MB format jpg/png/pdf/rar/zip
            </div>

            <!-- Upload Sections -->
            <div id="uploadSections" style="display: none;">
                <!-- Foto Awal LEG -->
                <div class="mb-4">
                    <span class="text-gray-700 font-medium mb-2 sm:mb-0 flex-1">Foto Awal LEG *</span>
                    <div class="upload-box relative bg-[#D9D9D9] rounded p-4 min-h-[32px] max-h-[60px] flex flex-row sm:justify-between items-start sm:items-center">
                        <div class="file-display hidden mt-2 sm:mt-0 text-sm text-gray-600 px-2 max-w-[200px] sm:max-w-[900px] truncate overflow-hidden whitespace-nowrap"></div>
                        <button type="button" class="bg-[#F3F3F3] hover:scale-105 transition-transform duration-300 text-dark px-3 py-1 rounded text-sm add-file-btn ml-auto">
                            Add File
                        </button>
                        <input type="file" class="hidden file-input" name="fileToUploadStart" id="fileToUploadStart" 
                            accept=".jpg,.jpeg,.png,.pdf,.rar,.zip">
                    </div>
                </div>


                <!-- Foto Akhir LEG -->
                <div class="mb-4">
                    <span class="text-gray-700 font-medium mb-2 sm:mb-0 flex-1">Foto Akhir LEG *</span>
                    <div class="upload-box relative bg-[#D9D9D9] rounded p-4 min-h-[32px] max-h-[60px] flex flex-row sm:justify-between items-start sm:items-center">
                        <div class="file-display hidden mt-2 sm:mt-0 text-sm text-gray-600 px-2 max-w-[200px] sm:max-w-[900px] truncate overflow-hidden whitespace-nowrap"></div>
                        <button type="button" class="bg-[#F3F3F3] hover:scale-105 transition-transform duration-300 text-dark px-3 py-1 rounded text-sm add-file-btn ml-auto">
                            Add File
                        </button>
                        <input type="file" class="hidden file-input" name="fileToUploadFinish" id="fileToUploadFinish" 
                               accept=".jpg,.jpeg,.png,.pdf,.rar,.zip">
                       
                    </div>
                </div>

                <!-- Foto Awal Susulan LEG -->
                <div class="mb-4">
                    <span class="text-gray-700 font-medium mb-2 sm:mb-0 flex-1">Foto Awal Susulan LEG (Opsional)</span>
                    <div class="upload-box relative bg-[#D9D9D9] rounded p-4 min-h-[32px] max-h-[60px] flex flex-row sm:justify-between items-start sm:items-center">
                        <div class="file-display hidden px-2 mt-2 sm:mt-0 text-sm text-gray-600 max-w-[200px] sm:max-w-[900px] truncate overflow-hidden whitespace-nowrap"></div>
                        <button type="button" class="bg-[#F3F3F3] hover:scale-105 transition-transform duration-300 text-dark px-3 py-1 rounded text-sm add-file-btn ml-auto">
                            Add File
                        </button>
                        <input type="file" class="hidden file-input" name="fileToUploadSusulanStart[]" 
                               id="fileToUploadSusulanStart" accept=".jpg,.jpeg,.png,.pdf,.rar,.zip" multiple>
                        
                    </div>
                </div>

                <!-- Foto Akhir Susulan LEG -->
                <div class="mb-4">
                    <span class="text-gray-700 font-medium mb-2 sm:mb-0 flex-1">Foto Akhir Susulan LEG (Opsional)</span>
                    <div class="upload-box relative bg-[#D9D9D9] rounded p-4 min-h-[32px] max-h-[60px] flex flex-row sm:justify-between items-start sm:items-center">
                        <div class="file-display hidden px-2 sm:mt-0 sm:ml-4 text-sm text-gray-600 max-w-[200px] sm:max-w-[900px] truncate overflow-hidden whitespace-nowrap"></div>
                        <button type="button" class="bg-[#F3F3F3] hover:scale-105 transition-transform duration-300 text-dark px-3 py-1 rounded text-sm add-file-btn ml-auto">
                            Add File
                        </button>
                        <input type="file" class="hidden file-input" name="fileToUploadSusulanFinish[]" 
                               id="fileToUploadSusulanFinish" accept=".jpg,.jpeg,.png,.pdf,.rar,.zip" multiple>
                        
                    </div>
                </div>
            </div>

            <div id="selfAssesment" style="display: none;">
                <div class="py-6">
                    <div class="font-bold text-xl md:text-4xl py-4">Self Assesment</div>
                    <div class="text-sm md:text-base">lorem ipsum, quia dolor sit, amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt, ut labore et dolore magnam aliquam quaerat voluptatem. Lorem ipsum, quia dolor sit, amet, consectetur, adipisci</div>
                </div>
                <div>
                    <div class="py-2">
                        Bagaimana LEG mu hari ini?
                    </div>
                    <div class="text-sm md:text-base py-1">
                        <textarea 
                            name="no1" 
                            id="no1" 
                            class="w-full bg-[#D9D9D9] resize-none placeholder:text-gray-500 p-3 leading-[2rem] h-[60px] focus:outline-none rounded-xl" 
                            placeholder="Suasana diskusi di kelas & respon Maba di LEG hari ini"></textarea>

                    </div>
                    <div class="text-sm md:text-base py-1">
                        <textarea 
                            name="no2" 
                            id="no2" 
                            class="w-full bg-[#D9D9D9] resize-none placeholder:text-gray-500 p-3 leading-[2rem] h-[60px] focus:outline-none rounded-xl" 
                            placeholder="Persiapan pribadimu sebelum LEG"></textarea>

                    </div>
                </div>
                <div>
                    <div class="py-2">
                        Apa ada kendala ynag kamu hadapi hari ini?
                    </div>
                    <div class="text-sm md:text-base py-1">
                        <textarea 
                            name="no3" 
                            id="no3" 
                            class="w-full bg-[#D9D9D9] resize-none placeholder:text-gray-500 p-3 leading-[2rem] h-[60px] focus:outline-none rounded-xl" 
                            placeholder=""></textarea>

                    </div>
                </div>
                <div>
                    <div class="py-2">
                        Bagaimana materi ini membantu kamu secara personal?
                    </div>
                    <div class="text-sm md:text-base py-1">
                        <textarea 
                            name="no4" 
                            id="no4" 
                            class="w-full bg-[#D9D9D9] resize-none placeholder:text-gray-500 p-3 leading-[2rem] h-[60px] focus:outline-none rounded-xl" 
                            placeholder=""></textarea>

                    </div>
                </div>
            </div>
            
            <!-- Submit Button -->
            <div class="flex justify-center py-8" id="submitContainer" style="display: none;">
                <button type="submit" name="input_data" id="input_data" 
                        class="bg-[#F7AD1A] hover:bg-[#e69c15] text-white font-semibold py-4 px-4 rounded-xl w-full max-w-[367px] text-xl sm:text-3xl transition-colors">
                    Submit
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // File upload functionality
            const uploadBoxes = document.querySelectorAll('.upload-box');
            
            uploadBoxes.forEach((box) => {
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
                        // Check file size (2MB limit)
                        const invalidFiles = files.filter(file => file.size > 2 * 1024 * 1024);
                        if (invalidFiles.length > 0) {
                            Swal.fire({
                                icon: 'error', 
                                title: 'Oops...', 
                                text: 'Beberapa file melebihi batas 2MB. Silakan pilih file yang lebih kecil.'});
                            e.target.value = '';
                            fileDisplay.classList.add('hidden');
                            return;
                        }
                        
                        // Display selected files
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
            // Form submission
            const submitForm = function(formData) {
                if (ajaxCall != null) ajaxCall.abort();

                ajaxCall = $.ajax({
                    url: "absensi_submit.php",
                    type: 'POST',
                    data: formData,
                    success: function(res) {
                        if (res === "Pengisian presensi berhasil!") {
                            assessmentForm(formData);
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: res
                            });
                            $("#input_data").html("Submit");
                            $("#input_data").css("pointer-events", "auto");
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        Swal.fire({'title': 'Oops...', 'text': status, 'icon': 'error', 'confirmButtonText': 'OK'});
                        $("#input_data").html("Submit");
                        $("#input_data").css("pointer-events", "auto");
                    },
                    cache: false,
                    contentType: false,
                    processData: false
                });
            }

            const assessmentForm = function(formData) {
                if (ajaxCall != null) ajaxCall.abort();

                ajaxCall = $.ajax({
                    url: "assessment_submit.php",
                    type: 'POST',
                    data: formData,
                    success: function(res) {
                        if (res === "Berhasil") {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: 'Terima kasih Astor untuk pelayanan hari ini. God Bless You 🫶'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = 'http://127.0.0.1/tps-new/';
                                }
                            });
                        } else {
                            console.log(res);
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal Mengisi Assessment',
                                text: res
                            });
                            $("#input_data").html("Submit");
                            $("#input_data").css("pointer-events", "auto");
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat mengirim data. Silakan coba lagi.');
                        $("#input_data").html("Submit");
                        $("#input_data").css("pointer-events", "auto");
                    },
                    cache: false,
                    contentType: false,
                    processData: false
                });
            }

            // Form submit handler
           $("#theForm").submit(function(e) {
                e.preventDefault(); // cegah submit dulu, validasi manual
                
                // Validate required fields
                const sesi = $("#sesi").val();
                const p1 = $("#no1").val();
                const p2 = $("#no2").val();
                const p3 = $("#no3").val();
                const p4 = $("#no4").val();
                var formData = new FormData(this);
                if (!sesi) {
                    Swal.fire({
                        icon: 'error', 
                        title: 'Oops...', 
                        text: "Silakan pilih materi terlebih dahulu."
                    });
                    return; // stop di sini
                }
                
                const startFile = $("#fileToUploadStart")[0].files[0];
                const finishFile = $("#fileToUploadFinish")[0].files[0];
                Swal.fire({
                    icon: 'question',
                    title: 'Konfirmasi',
                    text: "Apa yang ingin kamu simpan?",
                    showDenyButton: true,
                    confirmButtonText: "Presensi Dan Assessment",
                    denyButtonText: `Hanya Assessment`,
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (!startFile || !finishFile) {
                            Swal.fire({
                                icon: 'error', 
                                title: 'Oops...', 
                                text:"Silakan upload foto awal dan foto akhir LEG."
                            });
                            return;
                        }
                        if (!p1 || !p2 || !p3 || !p4) {
                            Swal.fire({
                                icon: 'error', 
                                title: 'Oops...', 
                                text:"Silakan isi semua Assessment."
                            });
                            return;
                        }
                        Swal.fire({
                            icon: 'question', 
                            title: 'Konfirmasi',
                            text: "Apakah data yang Anda masukkan sudah benar?",
                            showCancelButton: true
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $("#input_data").html("Submitting...");
                                $("#input_data").css("pointer-events", "none");
                                submitForm(formData);
                                
                            }
                        });
                    }else if (result.isDenied) {
                        if (!p1 || !p2 || !p3 || !p4) {
                            Swal.fire({
                                icon: 'error', 
                                title: 'Oops...', 
                                text:"Silakan isi semua Assessment."
                            });
                            return;
                        }
                        Swal.fire({
                            icon: 'question', 
                            title: 'Konfirmasi',
                            text: "Apakah data yang Anda masukkan sudah benar?",
                            showCancelButton: true
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $("#input_data").html("Submitting...");
                                $("#input_data").css("pointer-events", "none");
                                assessmentForm(formData);
                            }
                        });
                    }
                })
            });


            // Session change handler
           $('#sesi').change(function() {
    const sesiValue = $(this).val();
    
    if (sesiValue) {
        $('#tableContainer').show();
        $('#selfAssesment').show();
        
        const kelompok = <?= $_SESSION['id_kelompok'] ?? 0; ?>;
        
        // Load daftar mahasiswa
        $.ajax({
            url: 'absensi_ajax.php',
            type: 'POST',
            data: { kelompok: kelompok, sesi: sesiValue },
            dataType: 'json',
            success: function(result) {
                if (result && result.a) {
                    $('#list').html(result.a);
                } else {
                    $('#list').html('<tr><td colspan="4" class="text-center py-4">Tidak ada data mahasiswa</td></tr>');
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                console.error('Response:', xhr.responseText); // Tambahkan ini untuk debug
                $('#list').html('<tr><td colspan="4" class="text-center py-4 text-red-500">Error memuat data</td></tr>');
            }
        });

        // Cek presensi
        $.ajax({
            url: 'cekpresensi.php',
            type: 'POST',
            data: { 
                username: "<?= $_SESSION['username']; ?>",
                materi: sesiValue
            },
            dataType: 'json',
            success: function(res) {
                console.log('Response from cekpresensi:', res); // Debug log
                
                // Cek apakah sudah presensi
                if (res.presensi) {
                    alert(res.presensi);
                    $('#uploadInstructions').hide();
                    $('#uploadSections').hide();
                    $('#submitContainer').hide(); // Tambahkan ini
                } else {
                    // Belum presensi, tampilkan form
                    $('#uploadInstructions').show();
                    $('#uploadSections').show();
                    $('#submitContainer').show();
                }
                
                // Handle assessment message (jika ada)
                if (res.assessment) {
                    alert(res.assessment);
                }
                
                // Selalu tampilkan self assessment
                $('#selfAssesment').show();
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error cekpresensi:', error);
                console.error('Status:', status);
                console.error('Response Text:', xhr.responseText);
                
                // Jika error, tetap tampilkan form (fallback)
                $('#uploadInstructions').show();
                $('#uploadSections').show();
                $('#submitContainer').show();
                $('#selfAssesment').show();
            }
        });
        
    } else {
        $('#tableContainer').hide();
        $('#uploadInstructions').hide();
        $('#uploadSections').hide();
        $('#submitContainer').hide();
        $('#selfAssesment').hide();
    }
            });
        });
    </script>
</body>
</html>