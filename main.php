<?php 

$login = true;

echo "<script>console.log('login: $login')</script>";
if($login):
?>
    <style>
        /* Custom scrollbar hide jika diperlukan */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .calendar-card {
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .header-wrapper {
            position: relative;
            background-color: #FFFCF0; /* Warna cream dasar */
            /* padding-bottom: 80px; */
            /* Kita buat lengkungan menggunakan clip-path agar lebih rapi */
            clip-path: ellipse(100% 100% at 100% 50%);
            z-index: 10;
        }
        @media (max-width: 768px) {
            .header-wrapper{
                clip-path: ellipse(100% 100% at 50% 50%);
            }
        }
    </style>

    <main class="grid grid-cols-1 md:grid-cols-12 min-h-screen">
        
        <div class="lg:col-span-5 md:col-span-6  px-6 md:px-6 py-10 flex flex-col justify-center">
            
            <h1 class="text-4xl md:text-6xl font-extrabold text-[#FF8B00] mb-2">Welcome, Castor!</h1>
            <p class="text-gray-600 text-base md:text-lg  font-bold mb-8 max-w-md">
                For you're fearfully and wonderfully made, let's explore what He has crafted inside of you
            </p>

            <h3 class="font-bold text-gray-700 ">Kalender pembinaan Astor, save the date!</h3>

            <div class="grid grid-cols-3 gap-0">
                
                <img src="img/TPS25/kalender/feb.png" class="w-[90%]" alt="">
                <img src="img/TPS25/kalender/mar.png" class="w-[90%]" alt="">
                <img src="img/TPS25/kalender/apr.png" class="w-[90%]" alt="">
                <img src="img/TPS25/kalender/mei.png" class="w-[90%]" alt="">
                <img src="img/TPS25/kalender/jun.png" class="w-[90%]" alt="">
                <img src="img/TPS25/kalender/jul.png" class="w-[90%]" alt="">
               
            </div>
            <div class="mt-4 flex justify-center">
                <a href="#" class="bg-orange-500 hover:bg-orange-600 text-white text-xs font-semibold py-2 px-5 rounded-lg shadow-md transition-colors inline-block">
                Get your calendar here!
                </a>
            </div>
        </div>

        <div class="lg:col-span-7 md:col-span-6  flex flex-col items-center justify-center px-6 py-12 header-wrapper">
            <div class="giant-oval-bg shadow-sm overflow-hidden"></div>
            
            <img src="Artboard 1hopes web ktb 2.png" alt="Characters" class="w-full max-w-md mb-6 object-contain drop-shadow-sm">

            <div class="w-full max-w-lg">
                <h2 class="text-3xl md:text-4xl font-extrabold text-[#FF8B00] mb-2">This will be our journey!</h2>
                <p class="text-gray-700 text-lg mb-6 font-bold">Yuk mulai dengan</p>

                <div class="grid grid-cols-[auto_1fr] gap-x-3 gap-y-4 items-center">
                    <div class="flex-shrink-0 w-8 h-8 rounded-full border-2 border-[#43371E] flex items-center justify-center justify-self-center text-[#6E5A30]/83 font-bold">
                            1
                        </div>

                    <?php 
                    $cek = true;
                    if($cek):
                    ?>
                        <button class="bg-[#FF8B00] hover:bg-orange-600 text-white font-bold py-2 px-6 rounded-lg shadow-lg text-lg transition transform hover:-translate-y-1 w-fit ">
                            Daftar KTB
                        </button>
                    <?php else: ?>
                        <p class="text-[#43371E] text-2xl font-bold">
                        Temui teman-teman Castor lainnya di KTB perdana!</p>

                    <?php endif; ?>


                    <div class="flex-shrink-0 w-5 h-5 rounded-full border border-[#6E5A30]/90 text-xs flex items-center justify-center justify-self-center text-[#6E5A30]/83 font-bold">
                        2
                    </div>

                    <p class="text-[#43371E]/55 text-xs font-bold">
                        Lanjut ikut kelas Servant Leader, jangan bolos ya!
                    </p>


                    <div class="flex-shrink-0 w-5 h-5 rounded-full border border-[#6E5A30]/90 text-xs flex items-center justify-center justify-self-center text-[#6E5A30]/83 font-bold">
                        3
                    </div>

                    <p class="text-[#43371E]/55 text-xs font-bold">
                        Datang ke POS Astor for free snacks & drinks
                    </p>


                    <div class="flex-shrink-0 w-5 h-5 rounded-full border border-[#6E5A30]/90 text-xs flex items-center justify-center justify-self-center text-[#6E5A30]/83 font-bold">
                        4
                    </div>

                    <p class="text-[#43371E]/55 text-xs font-bold">
                        Bareng-bareng bersekutu di PASTOR!
                    </p>

                </div>

            </div>

        </div>
    </main>
<?php else: ?>
    <style>
    body { overflow-x: hidden; background-color: white; }

    /* Wrapper utama untuk header */
    .main-wrapper {
        position: relative;
        background-color: #FFFCF0; /* Warna cream dasar */
        padding-bottom: 80px;
        /* Kita buat lengkungan menggunakan clip-path agar lebih rapi */
        clip-path: ellipse(100% 100% at 50% 0%);
        z-index: 10;
    }

    /* Foto tidak perlu ditarik negatif terlalu jauh agar tidak tumpang tindih aneh */
    .hero-image-section {
        margin-top: -100px; /* Tarik sedikit saja untuk efek overlap */
        position: relative;
        z-index: 5;
    }

    .overlay-gradient {
        background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
    }
    @media (max-width: 992px) {
        .main-wrapper {
            clip-path: ellipse(150% 100% at 50% 0%);
            padding-bottom: 70px;
        }
        .hero-image-section {
            margin-top: -30px;
        }
    }

    /* Responsif untuk Mobile */
    @media (max-width: 768px) {
        .main-wrapper {
            clip-path: ellipse(130% 100% at 50% 0%);
            padding-bottom: 100px;
        }
        .hero-image-section {
            margin-top: -50px;
        }
    }
    @media (max-width: 480px) {
        .main-wrapper {
            clip-path: ellipse(150% 100% at 50% 0%);
            padding-bottom: 70px;
        }
        .hero-image-section {
            margin-top: -30px;
        }
    }
</style>
      <div class="main-wrapper pt-2 lg:pt-16 pb-20 md:pb-32">
        
        <div class="giant-oval-bg shadow-sm overflow-hidden"></div>

        <div class="relative px-6 lg:px-20 sm:px-12 pt-6 flex flex-row justify-between">
            
            <div class="pt-6">

                <h2 class="text-xl md:text-3xl lg:text-5xl font-bold text-tps-orange mb-1">Welcome! we are</h2>
                <h1 class="text-3xl md:text-5xl lg:text-7xl font-extrabold text-orange-500 mb-6">Tim Petra Sinergi</h1>
                
                <p class="text-[#6E5A30] mb-8 text-[14px] md:text-lg font-semibold leading-relaxed max-w-lg">
                    Penyelenggara program pembinaan mahasiswa UK Petra dengan visi mengajak mahasiswa baru mulai memikirkan hidup yang berhasil dan bermakna.
                </p>

                <div class="flex flex-wrap gap-2 md:gap-4">
                    <button class="bg-tps-orange text-white text-[10px] sm:text-base font-semibold px-3 py-1 rounded-lg shadow-lg hover:bg-orange-600 transition">
                        Creator's Calendar
                    </button>
                    <button class="border-2 border-tps-orange text-[10px] sm:text-base text-tps-orange font-semibold px-3 py-1 rounded-lg hover:bg-orange-50 transition">
                        More About TPS
                    </button>
                    <div class="flex gap-2 md:gap-4 text-tps-orange text-3xl items-center">
                        <i class="fab fa-instagram"></i>
                        <i class="fab fa-line"></i>
                    </div>
                </div>
            </div>

            <div class="mt-0">
                <div class="w-20 h-20 md:w-60 md:h-60 lg:w-[27rem] lg:h-[27rem]">
                     <img src="assets/img/tps.png" alt="TPS Logo" class="object-contain drop-shadow-xl">
                </div>
            </div>
        </div>
    </div>
<?php endif;

