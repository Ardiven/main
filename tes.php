<?php include 'header.php'; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tim Petra Sinergi - Clone</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        tps: {
                            cream: '#FFFBEB',    // Background utama
                            yellow: '#FEF3C7',   // Background section Visi
                            orange: '#F59E0B',   // Warna tombol/aksen utama
                            dark: '#1F2937',     // Warna teks
                        }
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body { overflow-x: hidden; }
        .hero-image-overlay {
            background: linear-gradient(to top, rgba(0,0,0,0.6), transparent);
        }
        
    body {
            overflow-x: hidden;
            background-color: white;
        }

        /* Container header: Relatif agar konten di dalamnya aman */
        .header-wrapper {
            position: relative;
            background: transparent;
            /* Pastikan tidak ada overflow hidden di sini agar foto bawah bisa ketumpuk */
        }

        /* FIX 2 & 3: LENGKUNGAN STABIL */
        .giant-oval-bg {
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%); /* Geser ke tengah */
            
            /* Gunakan vw (viewport width) agar patokannya layar */
            width: 105vw; 
            
            /* Tinggi oval harus cukup besar */
            height: 100%;
            min-height: 350px; 
            
            background-color: #FFFBEB;
            
            /* Syntax border radius elips: Horizontal / Vertical */
            border-bottom-left-radius: 50% 100px;
            border-bottom-right-radius: 50% 100px;
            
            z-index: -1; /* Di belakang teks */
        }

        /* Foto ditarik ke atas */
        .hero-image-section {
            margin-top: -220px; /* Tarik foto masuk ke dalam oval */
            position: relative;
            z-index: -2; /* Di belakang oval */
        }

        .overlay-gradient {
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
        }
        @media (max-width: 480px){
            .giant-oval-bg{
                  /* Gunakan vw (viewport width) agar patokannya layar */
            width: 170vw; 
            
            /* Tinggi oval harus cukup besar */
            height: 100%;
            min-height:100px; 
            }
        }
    </style>
</head>
<body class="font-sans text-tps-dark">

    <div class="header-wrapper pb-20 md:pb-32">
        
        <div class="giant-oval-bg shadow-sm"></div>

        <div class="relative max-w-7xl mx-auto px-6 pt-12 grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            
            <div>

                <h2 class="text-2xl md:text-3xl font-bold text-tps-orange mb-1">Welcome! we are</h2>
                <h1 class="text-4xl md:text-5xl font-extrabold text-orange-500 mb-6">Tim Petra Sinergi</h1>
                
                <p class="text-gray-600 mb-8 leading-relaxed max-w-lg">
                    Penyelenggara program pembinaan mahasiswa UK Petra dengan visi mengajak mahasiswa baru mulai memikirkan hidup yang berhasil dan bermakna.
                </p>

                <div class="flex flex-wrap gap-4">
                    <button class="bg-tps-orange text-white font-semibold px-6 py-3 rounded-lg shadow-lg hover:bg-orange-600 transition">
                        Creator's Calendar
                    </button>
                    <button class="border-2 border-tps-orange text-tps-orange font-semibold px-6 py-3 rounded-lg hover:bg-orange-50 transition">
                        More About TPS
                    </button>
                    <div class="flex gap-3 ml-2 text-tps-orange text-xl items-center">
                        <i class="fab fa-instagram"></i>
                        <i class="fab fa-line"></i>
                    </div>
                </div>
            </div>

            <div class="flex justify-center md:justify-end mt-10 md:mt-0">
                <div class="w-64 h-64 md:w-80 md:h-80">
                     <img src="assets/img/tps.png" alt="TPS Logo" class="object-contain w-full h-full drop-shadow-xl">
                </div>
            </div>
        </div>
    </div>

    <section class="hero-image-section pt-25 relative w-full h-[500px] md:h-[650px]">
        <img src="assets/img/FA.png" class="w-full h-full object-cover">
        
        <div class="absolute bottom-0 left-0 w-full p-8 text-center text-white overlay-gradient">
            <p class="font-bold text-lg mb-2">2 Korintus 4:1</p>
            <p class="text-sm md:text-base max-w-2xl mx-auto opacity-90">
                Oleh kemurahan Allah kami telah menerima pelayanan ini. Karena itu kami tidak tawar hati.
            </p>
        </div>
    </section>

    <section class="bg-yellow-100 py-16 px-6 relative z-10">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12">
            <div>
                <h3 class="text-2xl font-bold text-tps-orange mb-4">Visi Besar</h3>
                <p class="text-gray-700">Mengajak mahasiswa baru mulai memikirkan hidup yang berhasil dan bermakna.</p>
            </div>
            <div>
                <h3 class="text-2xl font-bold text-tps-orange mb-4">Fokus Tahunan</h3>
                <p class="text-gray-700">Agar belajar hidup berpusat pada Kristus melalui pemahaman yang benar akan Tuhan dan diri.</p>
            </div>
        </div>
    </section>

    <section class="header-wrapper bg-tps-cream py-16 relative">
        <div class="giant-oval-bg shadow-sm"></div>
        <div class="text-center mb-10">
            <h2 class="text-3xl md:text-4xl font-bold text-tps-orange">Our Values</h2>
        </div>

        <div class="max-w-6xl mx-auto px-6 flex items-center justify-center gap-4 md:gap-8">
            
            <button class="w-10 h-10 rounded-full bg-white shadow-md flex items-center justify-center text-tps-orange hover:bg-gray-50">
                <i class="fas fa-chevron-left"></i>
            </button>

            <div class="flex flex-col md:flex-row items-end justify-center gap-6 w-full">
                
                <div class="w-full md:w-1/4 opacity-60 transform scale-90 hidden md:block text-center">
                    <img src="img\Visual Values\Visual Values-01.png" alt="Value 1" class="mx-auto mb-2">
                </div>

                <div class="w-full md:w-1/3 text-center z-10">
                    <div class="relative bg-orange-400 rounded-3xl p-6 shadow-xl transform hover:scale-105 transition duration-300">
                        <div class="bg-white rounded-full px-4 py-1 inline-block mb-4 font-bold text-orange-500 text-lg border-2 border-orange-500 transform -rotate-2">
                            DIMURIDKAN
                        </div>
                        <img src="img\Visual Values\Visual Values-01.png" alt="Main Value" class="mx-auto rounded-lg mb-4">
                        
                        <div class="flex justify-center gap-2 mt-4">
                            <span class="w-3 h-3 bg-white rounded-full opacity-50"></span>
                            <span class="w-3 h-3 bg-white rounded-full"></span>
                            <span class="w-3 h-3 bg-white rounded-full opacity-50"></span>
                        </div>
                    </div>
                </div>

                <div class="w-full md:w-1/4 opacity-60 transform scale-90 hidden md:block text-center">
                    <img src="img\Visual Values\Visual Values-01.png" alt="Value 3" class="mx-auto mb-2">
                </div>

            </div>

            <button class="w-10 h-10 rounded-full bg-white shadow-md flex items-center justify-center text-tps-orange hover:bg-gray-50">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>

        <div class="text-center max-w-2xl mx-auto mt-12 px-6">
            <p class="text-xs text-gray-600 leading-relaxed">
                TPS adalah organisasi yang mengurus program pembinaan mahasiswa baru dan Astor. TPS dibentuk sebagai sinergi dari lembaga kemahasiswaan (diwakili BEM) - Petra - DMU untuk menjadi keluarga pertama mahasiswa baru untuk mempersiapkan diri sebelum masuk pembinaan-pembinaan yang ada di Petra.
            </p>
            <div class="mt-4 text-gray-400">.....</div>
        </div>
    </section>

    <section class="bg-white py-12 text-center">
        <h2 class="text-3xl font-bold text-orange-400 mb-2">Kegiatan Pembinaan</h2>
        <p class="text-orange-300 text-sm">Kegiatan apa saja yang dikelola oleh Tim Petra Sinergi</p>
    </section>

</body>
</html>