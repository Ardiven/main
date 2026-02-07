<?php
include "../../connect.php";
$_SESSION['username'] = 'c14230245';
// if (!isset($_SESSION['username'])) {
// 	header("location:../../login.php");
// } else if ($_SESSION['jenis'] != "astor") {
// 	header("location:../../login.php?illegal=0");
// }
$query_bio = mysqli_query($con, "select nama from astor where nrp='" . $_SESSION['username'] . "'");

$rows = mysqli_fetch_array($query_bio);
include "../../header.php";

?>
    <style>
        body {
            background-color: #ffffff;
        }
        
        /* Warna Oranye Utama */
        .text-primary-orange { color: #FF8B00; }
        .bg-primary-orange { background-color: #FF8B00; }
        .bg-primary-orange:hover { background-color: #e68e18; }
        
       

        /* Warna Header Tabel (Krem/Kuning Muda) */
        .bg-table-header { background-color: #FFC85C85; }

        /* Custom Table Borders untuk meniru gambar */
        .custom-table th, 
        .custom-table td {
            border: 1px solid #000000; /* Border hitam tegas */
        }
        
        /* Tombol Penuh (Abu-abu) */
        .bg-disabled-gray { background-color: #9CA3AF; }
    </style>
</head>
<body>
    <div class="container mx-auto px-4 py-10 max-w-7xl">
        
        <div class="mb-8">
            <h1 class="text-8xl font-bold text-primary-orange mb-2">Halo!</h1>
            <h2 class="text-3xl font-bold text-[#6E5A30] mb-4"><?php echo $rows['nama']; ?></h2>
            <p class="text-[#6E5A30] max-w-4xl text-base leading-relaxed">
                Lorem ipsum, quia dolor sit, amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt, ut labore et dolore magnam aliquam quaerat voluptatem.
            </p>
        </div>

        <div class="flex justify-end mb-4">
            <div class="relative w-full max-w-[15rem] max-h-[2.125rem]">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                    <i class="fas fa-search text-gray-400"></i>
                </span>
                <input type="text" placeholder="Search" class="w-full bg-gray-200 text-gray-700 border-none rounded-md py-1.5 pl-10 focus:ring-2 focus:ring-orange-400 outline-none">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse border-3 border-black custom-table text-center">
                <thead class="border-3 border-black text-sm">
                    <tr class="bg-table-header text-gray-800">
                        <th class="p-4 font-semibold w-24">Hari</th>
                        <th class="p-4 font-semibold w-24">Waktu</th>
                        <th class="p-4 font-semibold w-40">Jenis Kelamin Mentor</th>
                        <th class="p-4 font-semibold w-64">Interest Mentor</th>
                        <th class="p-4 font-semibold w-32">Jurusan Mentor</th>
                        <th class="p-4 font-semibold w-40">Pekerjaan</th>
                        <th class="p-4 font-semibold w-32">Kriteria</th>
                        <th class="p-4 font-semibold w-24">Kapasitas Tersisa</th>
                        <th class="p-4 font-semibold w-28">Anggota</th> <th class="p-4 font-semibold w-32">Action</th>
                    </tr>
                </thead>
                <tbody class="text-xs text-gray-700">
                    
                    <tr class="hover:bg-gray-50">
                        <td class="p-4">Selasa</td>
                        <td class="p-4">18:15</td>
                        <td class="p-4">Laki-Laki</td>
                        <td class="p-4 text-xs">Playing music, Photograpy, Entertaining (jokes, conjurer)</td>
                        <td class="p-4">Teknik Industri</td>
                        <td class="p-4">Project Coordinator Management</td>
                        <td class="p-4">Semua Gender</td>
                        <td class="p-4">5</td> <td class="p-4">
                            <button onclick="alert('Menampilkan daftar anggota...')" class="bg-blue-500 hover:bg-blue-600 text-white py-1.5 px-3 rounded text-xs font-medium transition flex items-center justify-center gap-1 mx-auto">
                                <i class="fas fa-eye"></i> Lihat
                            </button>
                        </td>
                        <td class="p-4">
                            <button class="bg-primary-orange text-white font-bold py-2 px-6 rounded-lg shadow hover:shadow-lg transition">Daftar</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
    </div>

    <script>
    </script>

</body>
</html>