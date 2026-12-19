<?php
require "connect.php";
include "header.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session if not already started
if (!isset($_SESSION)) {
    session_start();
}

// if ($_SESSION['username'] != 'c14230245'){
//     echo "<script>alert('Session tidak valid. Silakan login kembali.'); window.location.href = 'login.php';</script>";
//     exit;
// }

if (!isset($_SESSION['username']) || $_SESSION['jenis'] != "astor") {
    echo "<script>alert('Session tidak valid. Silakan login kembali.'); window.location.href = 'login.php';</script>";
    exit;
}else{
    $row = mysqli_fetch_array(mysqli_query($con, "SELECT id, nrp, nama, id_kelompok FROM astor WHERE nrp = '" . $_SESSION['username'] . "'"));
    $_SESSION['id_kelompok'] = $row['id_kelompok'];
}


$row_link = mysqli_fetch_array(mysqli_query($con, "SELECT k.sheets_refleksi FROM `astor` a JOIN kelompok k on k.id = a.id_kelompok where nrp = '" . $_SESSION['username'] . "'"));
$link = $row_link['sheets_refleksi'];

// Hasil submit dari submit_form.php (dibaca sekali, lalu dihapus)
$flash_absensi = $_SESSION['flash_absensi'] ?? null;
unset($_SESSION['flash_absensi']);
// if (!isset($_SESSION['id_kelompok']) || $_SESSION['id_kelompok'] == 0) {
//     echo "<script>alert('Session id kelompok tidak valid. Silakan login kembali.'); window.location.href = 'login.php';</script>";
//     exit;
// }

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


    <style>
               .file-display {
            word-break: break-all;
        }
        
        /* Loading overlay styles */
        #loadingOverlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.2);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            backdrop-filter: blur(2px);
        }
        
        /* Custom loading dots animation */
        .loading-dots {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .loading-dots .dot {
            width: 16px;
            height: 16px;
            background-color: black;
            border-radius: 50%;
            animation: loading-bounce 1.4s ease-in-out infinite both;
        }
        
        .loading-dots .dot:nth-child(1) { animation-delay: -0.32s; }
        .loading-dots .dot:nth-child(2) { animation-delay: -0.16s; }
        .loading-dots .dot:nth-child(3) { animation-delay: 0s; }
        
        @keyframes loading-bounce {
            0%, 80%, 100% { 
                transform: scale(0.8);
                opacity: 0.5;
            }
            40% { 
                transform: scale(1.2);
                opacity: 1;
            }
        }
        
        #loadingOverlay .loading-text {
            color: black;
            font-size: 18px;
            font-weight: 500;
            text-align: center;
            margin-top: 20px;
        }
        
        /* Main content blur effect when loading */
        #mainContent {
            transition: filter 0.3s ease-in-out, opacity 0.5s ease-in-out;
        }
        
        #mainContent.loading {
            filter: blur(4px);
            pointer-events: none;
        }
        
        #mainContent.loaded {
            filter: none;
            opacity: 1;
        }
    </style>


    <!-- Loading Overlay -->
    <!--<div id="loadingOverlay">-->
    <!--    <div class="loading-dots">-->
    <!--        <div class="dot"></div>-->
    <!--        <div class="dot"></div>-->
    <!--        <div class="dot"></div>-->
    <!--    </div>-->
    <!--    <div class="loading-text">-->
    <!--        <div>Memuat halaman...</div>-->
    <!--        <div class="text-sm mt-2 opacity-80">Mohon tunggu sebentar</div>-->
    <!--    </div>-->
    <!--</div>-->

    <!-- Main Content -->
    <div id="mainContent" class="container mx-auto my-3 px-4 sm:px-8 lg:px-12 max-w-full ">
        <!-- Header Section -->
        <div class=" mb-3 pt-[28px] pb-[8px]">
            <div class="text-4xl sm:text-6xl font-bold text-[#F7AD1A] break-words">Halo!</div>
            <div class="px-2 py-[8px] text-xl sm:text-2xl lg:text-3xl lg:font-bold text-[#6E5A30] break-words">
                <?php echo isset($_SESSION['nama']) ? htmlspecialchars($_SESSION['nama']) : 'Astor'; ?>
            </div>
            <div class="max-h-[28px] pt-[20px]">
                <div class="text-[#6E5A30] px-2 break-words">
                    Kamu baru aja jalani <span class="font-bold">LEG 1.</span> Yuk isi penilaian keaktifan mahasiswa baru, presensi, dan assessment di bawah ini:
                </div>
            </div>
            <div class="px-2 pt-12 text-xl sm:text-2xl lg:text-4xl text-[#6E5A30] break-words font-bold">Petunjuk Penilaian</div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 -mt-4">
                <div class="px-2 lg:py-6 pt-26 text-xl sm:text-2xl lg:text-3xl text-[#6E5A30] break-words">
                    <span class="">Keaktifan Maba</span>
                    <div class="text-[#6E5A30] px-4 py-4">
                        <div class="flex align-center gap-8 w-full px-4 pb-[16px]">
                            <label class="inline-flex flex-col items-center gap-2">
                                <input type="radio" name="option" value="a" class="form-radio h-6 w-6" disabled/>
                                    <span class="text-sm">1</span>
                            </label>
    
                            <label class="inline-flex flex-col items-center gap-2">
                                <input type="radio" name="option" value="b" class="form-radio h-6 w-6"disabled />
                                <span class="text-sm">2</span>
                            </label>
    
                            <label class="inline-flex flex-col items-center gap-2">
                                <input type="radio" name="option" value="c" class="form-radio h-6 w-6" disabled/>
                                <span class="text-sm">3</span>
                            </label>
    
                            <label class="inline-flex flex-col items-center gap-2">
                                <input type="radio" name="option" value="c" class="form-radio h-6 w-6" disabled/>
                                <span class="text-sm">4</span>
                            </label>
                        </div>
    
                        <div>
                            <ul class=" list-decimal space-y-2 text-[#6E5A30] text-sm font-base">
                                <li>Tidak memberikan respons sama sekali dari awal hingga akhir</li>
                                <li>Cenderung diam, tapi terlihat memerhatikan</li>
                                <li>Aktif memerhatikan, dan menunjukkan usaha untuk memahami</li>
                                <li>Aktif memerhatikan, dan sesekali melontarkan pertanyaan terkait materi LEG</li>
                            </ul>
    
                        </div>
    
                    </div>
                    </div>
                    <div class="px-2 lg:py-6 pt-26 text-xl sm:text-2xl lg:text-3xl text-[#6E5A30] break-words">
    <!-- Header Refleksi Maba + Tombol Sheets -->
    <!-- Ubah class baris ini: hilangkan 'justify-between', pakai 'justify-start gap-3' -->
<div class="flex items-center justify-start gap-3 pb-2">
    <span>Refleksi Maba</span>

    <a 
        href="<?php echo $link ?>" 
        target="_blank" 
        rel="noopener noreferrer"
        class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-normal px-2.5 py-1 rounded-md border border-[#f68b1f]/50 text-[#f68b1f] hover:bg-[#f68b1f] hover:text-white transition-all cursor-pointer"
    >
        <span>Sheets Refleksi Maba</span>
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
        </svg>
    </a>

</div>

    <div class="text-[#6E5A30] px-4 py-4">
        <!-- Radio Buttons -->
        <div class="flex items-center gap-8 w-full px-4 pb-[16px]">
            <label class="inline-flex flex-col items-center gap-2">
                <input type="radio" name="option" value="a" class="form-radio h-6 w-6" disabled />
                <span class="text-sm">1</span>
            </label>

            <label class="inline-flex flex-col items-center gap-2">
                <input type="radio" name="option" value="b" class="form-radio h-6 w-6" disabled />
                <span class="text-sm">2</span>
            </label>

            <label class="inline-flex flex-col items-center gap-2">
                <input type="radio" name="option" value="c" class="form-radio h-6 w-6" disabled />
                <span class="text-sm">3</span>
            </label>

            <label class="inline-flex flex-col items-center gap-2">
                <input type="radio" name="option" value="d" class="form-radio h-6 w-6" disabled />
                <span class="text-sm">4</span>
            </label>
        </div>

        <!-- Rubrik Penilaian -->
        <div>
            <ul class="list-decimal space-y-2 text-[#6E5A30] text-sm font-normal">
                <li>Refleksi yang ditulis tidak berhubungan dengan materi</li>
                <li>Refleksi yang ditulis berhubungan dengan materi LEG yang dibahas namun kurang menjelaskan poin-poin pembelajaran</li>
                <li>Dapat berefleksi dan menyebutkan apa yang dipelajari sesuai dengan inti materi, walaupun tidak mencakup seluruh pembahasan alur LEG</li>
                <li>Dapat berefleksi sesuai dengan inti materi yang dibawakan dan dapat menyebutkan poin-poin pembelajaran dengan lengkap</li>
            </ul>
        </div>
    </div>
</div>
                </div>
                
            </div>
            
        </div>
        
        <form method="POST" enctype="multipart/form-data" id="theForm">
            <input type="hidden" name="aksi" id="aksi" value="">
            <!-- Session Selection -->
            <div class="text-center my-2 lg:my-6">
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
                <table id="maba" class="min-w-max lg:min-h-96 w-full lg:w-3/4 table-auto border-collapse border border-orange-300 text-sm text-left">
                    <thead>
                        <tr>
                            <!--<th class="px-2 py-2 md:text-xl sm:text-lg text-xs border border-orange-300 bg-[#FEE17F] text-center">No</th>-->
                            <th class="px-2 py-2 lg:text-xl md:text-lg sm:text-base text-xs border border-orange-300 bg-[#F7AD1A] text-center">Nama</th>
                            <!--<th class="px-2 py-2 md:text-xl sm:text-lg text-xs border border-orange-300 bg-[#FEE17F] text-center">NRP</th>-->
                            <th class="px-2 py-2 lg:text-xl md:text-lg sm:text-base text-xs border border-orange-300 bg-[#FEE17F] text-center">Keterangan</th>
                            <th class="px-2 py-2 lg:text-xl md:text-lg sm:text-base text-xs max-w-[100px] border border-orange-300 bg-[#F7AD1A] text-center">Keaktifan Maba</th>
                            <th class="px-2 py-2 lg:text-xl md:text-lg sm:text-base text-xs max-w-[100px] border border-orange-300 bg-[#F7AD1A] text-center">Refleksi</th>
                        </tr>
                    </thead>
                    <tbody id="list"></tbody>
                </table>
            </div>

            <!-- Upload Instructions -->
            <div class="font-bold text-sm md:text-4xl py-8" id="uploadInstructions" style="display: none;">
                Upload file max. 5MB format jpg/png/pdf/rar/zip
            </div>

            <!-- Upload Sections -->
            <div id="uploadSections" style="display: none;">
                <!-- Foto Awal LEG -->
                <div class="mb-4">
                    <div class="text-gray-700 font-medium mb-2 sm:mb-0 flex-1">Foto Awal LEG <span class="text-red-600">*</span></div>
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
                    <div class="text-gray-700 font-medium mb-2 sm:mb-0 flex-1">Foto Akhir LEG <span class="text-red-600">*</span></div>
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
                    <div class="font-bold text-xl md:text-4xl py-4">Self Assessment</div>
                <!--    <div class="text-sm md:text-base">lorem ipsum, quia dolor sit, amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt, ut labore et dolore magnam aliquam quaerat voluptatem. Lorem ipsum, quia dolor sit, amet, consectetur, adipisci</div>-->
                </div>
                <div>
                    <div class="py-2 font-bold">
                        Bagaimana LEG mu hari ini?
                    </div>
                    <div class="text-sm md:text-base py-1">
                        <textarea 
                            name="no1" 
                            id="no1" 
                            class="w-full bg-[#dedede] resize-none placeholder:text-gray-500 p-3 leading-[2rem] h-[60px] focus:outline-none rounded-xl" 
                            placeholder="Suasana diskusi di kelas & respon Maba di LEG hari ini" required></textarea>
                    </div>
                    <div class="text-[#6E5A30] px-4 pt-4 py-2 flex items-center justify-between">
                        <label class="inline-flex flex-col items-center gap-2">
                            <input type="radio" name="option" value="1" class="form-radio h-6 w-6" />
                            <span class="text-sm">1</span>
                        </label>

                        <label class="inline-flex flex-col items-center gap-2">
                            <input type="radio" name="option" value="2" class="form-radio h-6 w-6" />
                            <span class="text-sm">2</span>
                        </label>

                        <label class="inline-flex flex-col items-center gap-2">
                            <input type="radio" name="option" value="3" class="form-radio h-6 w-6" />
                            <span class="text-sm">3</span>
                        </label>

                        <label class="inline-flex flex-col items-center gap-2">
                            <input type="radio" name="option" value="4" class="form-radio h-6 w-6" />
                            <span class="text-sm">4</span>
                        </label>

                        <label class="inline-flex flex-col items-center gap-2">
                            <input type="radio" name="option" value="5" class="form-radio h-6 w-6" />
                            <span class="text-sm">5</span>
                        </label>

                        <label class="inline-flex flex-col items-center gap-2">
                            <input type="radio" name="option" value="6" class="form-radio h-6 w-6" />
                            <span class="text-sm">6</span>
                        </label>

                        <label class="inline-flex flex-col items-center gap-2">
                            <input type="radio" name="option" value="7" class="form-radio h-6 w-6" />
                            <span class="text-sm">7</span>
                        </label>

                        <label class="inline-flex flex-col items-center gap-2">
                            <input type="radio" name="option" value="8" class="form-radio h-6 w-6" />
                            <span class="text-sm">8</span>
                        </label>

                        <label class="inline-flex flex-col items-center gap-2">
                            <input type="radio" name="option" value="9" class="form-radio h-6 w-6" />
                            <span class="text-sm">9</span>
                        </label>

                        <label class="inline-flex flex-col items-center gap-2">
                            <input type="radio" name="option" value="10" class="form-radio h-6 w-6" />
                            <span class="text-sm">10</span>
                        </label>
                    </div>
                    <div class="flex justify-between px-2 pb-8">
                            <div class="text-[#9F9F9F]">Sangat Kacau</div>
                            <div class="text-[#9F9F9F]">Sangat Kondusif</div>
                        </div>
                    <div class="text-sm md:text-base py-1">
                        <textarea 
                            name="no2" 
                            id="no2" 
                            class="w-full bg-[#dedede] resize-none placeholder:text-gray-500 p-3 leading-[2rem] h-[60px] focus:outline-none rounded-xl" 
                            placeholder="Persiapan pribadimu sebelum LEG" required></textarea>
                    </div>
                </div>
                                <div>
                    <div class="py-2 font-bold">Apa ada kendala yang kamu hadapi hari ini?</div>
                    <div class="text-[#9F9F9F] text-sm">Boleh memilih lebih dari 1</div>
                    <div class="px-3">
                        <label class="flex items-center space-x-3 p-3 hover:bg-gray-50 rounded-lg cursor-pointer transition-colors duration-150">
                            <div class="relative">
                                <input type="checkbox" name="problems[]" value="AC tidak nyala / AC panas / AC terlalu dingin" class="w-5 h-5 text-orange-500 border-2 border-gray-300 focus:ring-orange-500 focus:ring-2">
                            </div>
                            <span class="text-gray-700 text-base">AC tidak nyala / AC panas / AC terlalu dingin</span>
                        </label>
                        <!--<label class="flex items-center space-x-3 p-3 hover:bg-gray-50 rounded-lg cursor-pointer transition-colors duration-150">-->
                        <!--    <div class="relative">-->
                        <!--        <input type="checkbox" name="problems[]" value="AC terlalu dingin" class="w-5 h-5 text-orange-500 border-2 border-gray-300 focus:ring-orange-500 focus:ring-2">-->
                        <!--    </div>-->
                        <!--    <span class="text-gray-700 text-base">AC terlalu dingin</span>-->
                        <!--</label>-->


                        <!-- Option 2 -->
                        <label class="flex items-center space-x-3 p-3 hover:bg-gray-50 rounded-lg cursor-pointer transition-colors duration-150">
                            <div class="relative">
                                <input type="checkbox" name="problems[]" value="Kelas telat terbuka" class="w-5 h-5 text-orange-500 border-2 border-gray-300 focus:ring-orange-500 focus:ring-2">
                            </div>
                            <span class="text-gray-700 text-base">Kelas telat terbuka</span>
                        </label>
                        <label class="flex items-center space-x-3 p-3 hover:bg-gray-50 rounded-lg cursor-pointer transition-colors duration-150">
                            <div class="relative">
                                <input type="checkbox" name="problems[]" value="Ruangan masih dipakai dosen / orang lain setelah 10.30" class="w-5 h-5 text-orange-500 border-2 border-gray-300 focus:ring-orange-500 focus:ring-2">
                            </div>
                            <span class="text-gray-700 text-base">Ruangan masih dipakai dosen / orang lain setelah 10.30</span>
                        </label>

                        <!-- Option 3 -->
                        <label class="flex items-center space-x-3 p-3 hover:bg-gray-50 rounded-lg cursor-pointer transition-colors duration-150">
                            <div class="relative">
                                <input type="checkbox" name="problems[]" value="Kelompok lain ramai" class="w-5 h-5 text-orange-500 border-2 border-gray-300 focus:ring-orange-500 focus:ring-2">
                            </div>
                            <span class="text-gray-700 text-base">Kelompok lain ramai</span>
                        </label>

                        <!-- Option 4 -->
                        <label class="flex items-center space-x-3 p-3 hover:bg-gray-50 rounded-lg cursor-pointer transition-colors duration-150">
                            <div class="relative">
                                <input type="checkbox" name="problems[]" value="Ada kuliah untuk maba di jam LEG" class="w-5 h-5 text-orange-500 border-2 border-gray-300 focus:ring-orange-500 focus:ring-2">
                            </div>
                            <span class="text-gray-700 text-base">Ada kuliah untuk maba di jam LEG</span>
                        </label>

                        <!-- Option 5 -->
                        <label class="flex items-center space-x-3 p-3 hover:bg-gray-50 rounded-lg cursor-pointer transition-colors duration-150">
                            <div class="relative">
                                <input type="checkbox" name="problems[]" value="LEG terinterupsi karena ada orang lain yang ingin menggunakan ruangan" class="w-5 h-5 text-orange-500 border-2 border-gray-300 focus:ring-orange-500 focus:ring-2">
                            </div>
                            <span class="text-gray-700 text-base">LEG terinterupsi karena ada orang lain yang ingin menggunakan ruangan</span>
                        </label>

                        <!-- Option 6 -->
                        <label class="flex items-center space-x-3 p-3 hover:bg-gray-50 rounded-lg cursor-pointer transition-colors duration-150">
                            <div class="relative">
                                <input type="checkbox" name="problems[]" value="Maba request pulang sebelum 12.30 karena ada UKM / panitia / kelas / dsb" class="w-5 h-5 text-orange-500 border-2 border-gray-300 focus:ring-orange-500 focus:ring-2">
                            </div>
                            <span class="text-gray-700 text-base">Maba request pulang sebelum 12.30 karena ada UKM / panitia / kelas / dsb</span>
                        </label>

                        <!-- Others option -->
                        <label class="flex items-start space-x-3 p-3 hover:bg-gray-50 rounded-lg cursor-pointer transition-colors duration-150">
                            <div class="relative mt-0.5">
                                <input type="checkbox" name="problems[]" value="others" class="w-5 h-5 text-orange-500 border-2 border-gray-300 focus:ring-orange-500 focus:ring-2">
                            </div>
                            <div class="flex-1 flex flex-row">
                                <span class="text-gray-700 text-base"></span>
                                <input type="text" 
                                    placeholder="Others" 
                                    class="w-full p-2  text-sm border border-gray-300 rounded-md focus:ring-2  transition-all duration-150"
                                    id="otherInput"
                                    name="otherInput"
                                    disabled>
                            </div>
                        </label>
                    </div>
                    <!--<div class="py-2 font-bold">-->
                    <!--    Apa ada kendala ynag kamu hadapi hari ini?-->
                    <!--</div>-->
                    <!--<div class="text-sm md:text-base py-1">-->
                    <!--    <textarea -->
                    <!--        name="no3" -->
                    <!--        id="no3" -->
                    <!--        class="w-full bg-[#D9D9D9] resize-none placeholder:text-gray-500 p-3 leading-[2rem] h-[60px] focus:outline-none rounded-xl" -->
                    <!--        placeholder=""></textarea>-->
                    <!--</div>-->
                </div>
                
                    <div class="py-2 font-bold">
                        Bagaimana materi ini membantu kamu secara personal?
                    </div>
                    <div class="text-sm md:text-base py-1">
                        <textarea 
                            name="no4" 
                            id="no4" 
                            class="w-full bg-[#dedede] resize-none placeholder:text-gray-500 p-3 leading-[2rem] h-[60px] focus:outline-none rounded-xl" 
                            placeholder="" required></textarea>
                    </div>
                </div>
            </div>
            </div>
            
            <!-- Submit Button -->
            <div class="flex justify-center py-2" id="submitContainer" style="display: none;">
                <div class="flex flex-col justify-center py-8">
                    <div class="flex flex-row mb-[20px]">
                        <input type="checkbox" class="w-5 h-5 mr-2 text-orange-500 border-2 border-gray-300 focus:ring-orange-500 focus:ring-2" required>Apakah sudah Merapikan Ruangan LEG?
                    </div>
                    <button type="submit" name="input_data" id="input_data" 
                            class="bg-[#F7AD1A] hover:bg-[#e69c15] text-white font-semibold py-4 px-4 rounded-xl w-full max-w-[367px] text-xl sm:text-3xl transition-colors">
                        Submit
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
                const othersCheckbox = document.querySelector('input[value="others"]');
        const otherInput = document.getElementById('otherInput');
        
        othersCheckbox.addEventListener('change', function() {
            if (this.checked) {
                otherInput.disabled = false;
                otherInput.focus();
            } else {
                otherInput.disabled = true;
                otherInput.value = '';
            }
        });
        const style = document.createElement('style');
        style.textContent = `
            input[type="checkbox"] {
                appearance: none;
                -webkit-appearance: none;
                -moz-appearance: none;
                rounded:full;
                width: 20px;
                height: 20px;
                border: 2px solid #d1d5db;
                border-radius: 4px;
                background-color: white;
                cursor: pointer;
                position: relative;
                transition: all 0.15s ease;
            }
            
            input[type="checkbox"]:hover {
                border-color: #f97316;
            }
            
            input[type="checkbox"]:checked {
                border-color: #f97316;
                background-color: #f97316;
            }
            
            input[type="checkbox"]:checked::after {
                content: '✓';
                color: white;
                font-size: 14px;
                font-weight: bold;
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                line-height: 1;
            }
            
            input[type="checkbox"]:focus {
                outline: none;
                box-shadow: 0 0 0 2px #fed7aa;
            }
        `;
            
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
                        const invalidFiles = files.filter(file => file.size > 5 * 1024 * 1024);
                        if (invalidFiles.length > 0) {
                            Swal.fire({
                                icon: 'error', 
                                title: 'Oops...', 
                                text: 'Beberapa file melebihi batas 2MB. Silakan pilih file yang lebih kecil.'
                            });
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
            let allowDropdown = true;
            showMainContent();

            // Hasil submit yang dikirim dari submit_form.php
            const flashAbsensi = <?= json_encode($flash_absensi, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
            if (flashAbsensi) {
                if (flashAbsensi.ok) {
                    fetch('upload/update_database_eval.php', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                        body: 'action=assessment',
                    });
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: flashAbsensi.pesan
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = 'http://tps.petra.ac.id/main';
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: flashAbsensi.pesan
                    });
                }
            }
            
            // Function to hide loading overlay and show content
            function showMainContent() {
                $('#loadingOverlay').fadeOut(500, function() {
                    $('#mainContent').removeClass('loading').addClass('loaded');
                });
            }
            function showLoading() {
                $('#mainContent').addClass('loading').removeClass('loaded');
                $('#loadingOverlay').fadeIn(500);
            }

            // Function to handle access check
            function checkAccess() {
                return new Promise((resolve, reject) => {
                    $.ajax({
                        url: "https://tps.petra.ac.id/main/astor/absensi/upload/sheets.php",
                        method: "POST",
                        data: { username: "<?php echo $_SESSION['username']; ?>" },
                        dataType: "json",
                        timeout: 3000, // 3 second timeout
                        success: function(res) {
                            if (res.status === true) {
                                allowDropdown = true;
                                console.log("Akses diizinkan");
                                resolve(true);
                            } else {
                                allowDropdown = true;
                                resolve(false);
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Error checking access:', error);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Terjadi kesalahan saat mengecek status. Silakan refresh halaman.'
                            });
                            reject(error);
                        }
                    });
                });
            }

            // Initialize page loading sequence
            async function initializePage() {
               
                showMainContent();
            }

            // Kirim sebagai form biasa (navigasi halaman) ke submit_form.php.
            // Jika Cloudflare menampilkan verifikasi, halaman verifikasi tampil penuh
            // dan request dilanjutkan setelah selesai.
            const kirimForm = function(aksi) {
                $("#aksi").val(aksi);
                $("#input_data").html("Mengirim...");
                $("#input_data").css("pointer-events", "none");
                const f = document.getElementById('theForm');
                f.action = 'submit_form.php';
                f.submit(); // submit native, tidak memicu handler submit jQuery
            }

            // Tombol dikembalikan jika halaman dipulihkan lewat tombol Back
            window.addEventListener('pageshow', function(e) {
                if (e.persisted) {
                    $("#input_data").html("Submit");
                    $("#input_data").css("pointer-events", "auto");
                }
            });

            $("#sesi").on("mousedown", function(e) {
                if (!allowDropdown) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Penilaian keaktifan mahasiswa baru belum terisi.'
                    });
                }
            });

            $("#theForm").submit(function(e) {
                console.log('submit');
                e.preventDefault();
                let p1;
                let p2;
                let p4;
                let op;
                const sesi = $("#sesi").val();
                if ($("#selfAssesment").is(":visible")) {
                    p1 = $("#no1").val();
                    p2 = $("#no2").val();
                    p4 = $("#no4").val();
                    op = $("input[name='option']:checked").val();
                }
                

                var formData = new FormData(this);
                
                if (!sesi) {
                    Swal.fire({
                        icon: 'error', 
                        title: 'Oops...', 
                        text: "Silakan pilih materi terlebih dahulu."
                    });
                    return;
                }
                
                const startFile = $("#fileToUploadStart")[0].files[0];
                const finishFile = $("#fileToUploadFinish")[0].files[0];

                Swal.fire({
                            icon: 'question', 
                            title: 'Konfirmasi',
                            text: "Apakah data yang Anda masukkan sudah benar?",
                            showCancelButton: true
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    url: "cekpartner.php",
                                    type: 'POST',
                                    data: {
                                        username: '<?php echo $_SESSION['username']; ?>',
                                        materi: sesi,
                                        kelompok: '<?php echo $_SESSION['id_kelompok']; ?>'
                                    },
                                    success: function(res) {
                                        const fileLengkap = !!(startFile && finishFile);
                                        const assessmentLengkap = !!(p1 && p2 && p4 && op);
                                        let aksi, lengkap, pesan;

                                        if (res.presensi) {
                                            // Presensi sudah ada: hanya assessment
                                            aksi = 'assessment';
                                            lengkap = assessmentLengkap;
                                            pesan = "Silakan isi semua Assessment.";
                                        } else if (res.assessment) {
                                            // Assessment sudah ada: hanya presensi + file
                                            aksi = 'presensi';
                                            lengkap = fileLengkap;
                                            pesan = "Silakan upload foto awal dan foto akhir LEG.";
                                        } else {
                                            // Belum ada keduanya
                                            aksi = 'both';
                                            lengkap = fileLengkap && assessmentLengkap;
                                            pesan = "Silakan upload foto awal dan foto akhir LEG serta isi semua Assessment.";
                                        }

                                        if (!lengkap) {
                                            Swal.fire({
                                                icon: 'error',
                                                title: 'Oops...',
                                                text: pesan
                                            });
                                            return;
                                        }
                                        kirimForm(aksi);
                                    },
                                    error: function(xhr, status, error) {
                                        console.error('Error:', error);
                                        alert('Terjadi kesalahan saat mengirim data. Silakan coba lagi.');
                                        $("#input_data").html("Submit");
                                    }
                                });
                            }
                        });

            });

            // Session change handler
            $('#sesi').change(function() {
                const sesiValue = $(this).val();
                
                if (sesiValue) {
                    $('#tableContainer').show();
                    
                    const kelompok = <?= $_SESSION['id_kelompok'] ?? 0; ?>;
                    
                    // Cek presensi dulu lewat AJAX
                    $.ajax({
                        url: 'cekpresensi.php',
                        type: 'POST',
                        data: { 
                            username: "<?= $_SESSION['username']; ?>",
                            materi: sesiValue
                        },
                        dataType: 'json',
                        success: function(res) {
                            if (res.presensi) {
                                console.log('res.presensi');
                                console.log(res.presensi);
                                $('#uploadInstructions').hide();
                                $('#uploadSections').hide();
                            } else {
                                console.log(res.presensi);
                                $('#uploadInstructions').show();
                                $('#uploadSections').show();
                                $('#submitContainer').show();
                            }
                            if(res.assesment) {
                                console.log('res.assesment');
                                console.log(res.assesment);
                                $('#selfAssesment').hide();
                                $("#selfAssesment").find("textarea, input").removeAttr("required");
                            } else {
                                console.log(res.assesment)
                                $('#selfAssesment').show();
                                $('#submitContainer').show();
                                // $("#selfAssesment").find("textarea, input").attr("required", true);
                            }
                            if(res.assesment && res.presensi){
                                console.log('res.assesment && res.presensi');
                                $('#submitContainer').hide();
                            }
                        }
                    });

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
                            $('#list').html('<tr><td colspan="4" class="text-center py-4 text-red-500">Error memuat data</td></tr>');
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