<?php
include 'index.php';
?>

<style>
    .masthead {
        height: 100vh;
        min-height: 500px;
        background-image: url('img/TPS2425/icamp2024.jpg');
        background-size: 100% 100%;
        background-position: center;
        background-repeat: no-repeat;
    }
    
    .masthead:hover {
        cursor: pointer;
    }
    
    @media(max-width: 768px) {
        .masthead {
            background-image: url('img/TPS2425/icamp2024.jpg');
            background-size: cover;
        }
    }
    
    .hero-skew::before {
        content: '';
        position: absolute;
        right: -110%;
        top: 60%;
        width: 300%;
        height: 200%;
        z-index: -1;
        background-color: #FEE180;
        opacity:0.3;
        transform: skewY(150deg);
    }
</style>
<section id="hero_old" class="w-full max-h-[960px] relative overflow-hidden py-12 hero-skew">
    <div class="container mx-auto max-w-[1129px]">
        <div class="flex flex-col lg:flex-row ">
            <div class="lg:w-1/2 w-full lg:flex lg:flex-col px-[20px] lg:items-stretch order-2 lg:order-1 ">
                <h1 class="sm:text-[36px] text-[24px] font-medium leading-tight text-[#FF8B00] font-special mb-4"><span class="md:text-[128px] text-[65px] font-bold">Hello!<br></span>We Are <span class="font-bold">Tim Petra Sinergi</span></h1>
                <h2 class="text-[#6E5A30] mb-12 font-medium text-[13px] sm:text-[24px] max-w-[200px] sm:max-w-[600px]">Program pembinaan mahasiswa UK Petra dengan visi mengajak mahasiswa baru mulai memikirk an hidup yang berhasil dan bermakna</h2>
                <div class="flex flex-row items-center">
                    <a href="https://instagram.com/timpetrasinergi" class="hover:scale-110 transition duration-300 text-white bg-[#FF8B00] md:px-6 px-[22px] md:py-[9px] py-[6px] text-[12px] rounded-lg items-center max-w-fit"
                    style="box-shadow: 0px 0 10px -2px rgba(0,0,0,0.3), 
                        0 4px 6px -2px rgba(0,0,0,0.3);"
                    >More About Us</a>
                    
                    <a href="https://instagram.com/timpetrasinergi" class="px-4">
                        <svg  xmlns="http://www.w3.org/2000/svg" width="40" height="40"  
                        fill="#FF8B00" viewBox="0 0 24 24" class="mt-1 hidden sm:block hover:scale-110 transition duration-300">
                        <!--Boxicons v3.0 https://boxicons.com | License  https://docs.boxicons.com/free-->
                        <path d="M20.947 8.305a6.5 6.5 0 0 0-.419-2.216 4.6 4.6 0 0 0-2.633-2.633 6.6 6.6 0 0 0-2.186-.42c-.962-.043-1.267-.055-3.709-.055s-2.755 0-3.71.055a6.6 6.6 0 0 0-2.185.42 4.6 4.6 0 0 0-2.633 2.633 6.6 6.6 0 0 0-.419 2.185c-.043.963-.056 1.268-.056 3.71s0 2.754.056 3.71c.015.748.156 1.486.419 2.187a4.6 4.6 0 0 0 2.634 2.632 6.6 6.6 0 0 0 2.185.45c.963.043 1.268.056 3.71.056s2.755 0 3.71-.056a6.6 6.6 0 0 0 2.186-.419 4.62 4.62 0 0 0 2.633-2.633c.263-.7.404-1.438.419-2.187.043-.962.056-1.267.056-3.71-.002-2.442-.002-2.752-.058-3.709m-8.953 8.297c-2.554 0-4.623-2.069-4.623-4.623s2.069-4.623 4.623-4.623a4.623 4.623 0 0 1 0 9.246m4.807-8.339a1.077 1.077 0 0 1-1.078-1.078 1.077 1.077 0 1 1 2.155 0c0 .596-.482 1.078-1.077 1.078"></path><path d="M11.994 8.976a3.003 3.003 0 1 0 0 6.006 3.003 3.003 0 1 0 0-6.006"></path>
                        </svg>
                        <svg  xmlns="http://www.w3.org/2000/svg" width="37" height="37"  
                        fill="#FF8B00" viewBox="0 0 24 24" class="mt-1 block sm:hidden hover:scale-110 transition duration-300">
                        <!--Boxicons v3.0 https://boxicons.com | License  https://docs.boxicons.com/free-->
                        <path d="M20.947 8.305a6.5 6.5 0 0 0-.419-2.216 4.6 4.6 0 0 0-2.633-2.633 6.6 6.6 0 0 0-2.186-.42c-.962-.043-1.267-.055-3.709-.055s-2.755 0-3.71.055a6.6 6.6 0 0 0-2.185.42 4.6 4.6 0 0 0-2.633 2.633 6.6 6.6 0 0 0-.419 2.185c-.043.963-.056 1.268-.056 3.71s0 2.754.056 3.71c.015.748.156 1.486.419 2.187a4.6 4.6 0 0 0 2.634 2.632 6.6 6.6 0 0 0 2.185.45c.963.043 1.268.056 3.71.056s2.755 0 3.71-.056a6.6 6.6 0 0 0 2.186-.419 4.62 4.62 0 0 0 2.633-2.633c.263-.7.404-1.438.419-2.187.043-.962.056-1.267.056-3.71-.002-2.442-.002-2.752-.058-3.709m-8.953 8.297c-2.554 0-4.623-2.069-4.623-4.623s2.069-4.623 4.623-4.623a4.623 4.623 0 0 1 0 9.246m4.807-8.339a1.077 1.077 0 0 1-1.078-1.078 1.077 1.077 0 1 1 2.155 0c0 .596-.482 1.078-1.077 1.078"></path><path d="M11.994 8.976a3.003 3.003 0 1 0 0 6.006 3.003 3.003 0 1 0 0-6.006"></path>
                        </svg>
                    </a>

                    <a href="https://line.me/R/ti/p/@szg5752d">
                        <img src="img/line1.png" alt="" class="h-[30px] hover:scale-110 transition duration-300 sm:h-[30px] mt-1">
                    </a>
                </div>
            </div>
            <div class="lg:w-[500px] lg:h-[500px] w-full lg:flex lg:flex-col lg:items-stretch order-1 lg:order-2 flex justify-end relative pb-10">
    <img src="assets/img/tps.png" 
         class="
            w-[120px] h-[120px]
            sm:w-[170px] sm:h-[170px]
            md:w-[200px] md:h-[200px]
            lg:w-[500px] lg:h-[500px] 
            sm:absolute sm:top-0 sm:right-0
            absolute ld:static 
            right-0 top-0 ld:right-auto ld:top-auto
         " 
         alt="">
</div>

        </div>
    </div>
</section>


<!-- Values Section -->
<section id="values" class="values-section-wrapper">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700&display=swap" rel="stylesheet">
    <style>
        .values-section-wrapper {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: white;
            padding: 50px 20px;
            width: 100%;
        }
        
        .values-section-wrapper * {
            box-sizing: border-box;
        }
        
        .values-section-wrapper .values-container {
            max-width: 1600px;
            margin: 0 auto;
        }
        
        .values-section-wrapper .values-title {
            text-align: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 36px;
            line-height: 100%;
            color: #FF8B00;
            margin: 0 0 60px 0;
        }
        
        .values-section-wrapper .values-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
            align-items: start;
        }
        
        .values-section-wrapper .value-card {
            background: white;
            padding: 25px;
            border-radius: 24px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
            height: 600px;
            display: flex;
            flex-direction: column;
        }
        
        .values-section-wrapper .value-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 32px rgba(0,0,0,0.12);
        }
        
        .values-section-wrapper .value-number {
            position: absolute;
            top: 20px;
            left: 25px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 2.5rem;
            font-weight: 530;
            color: #F7AD1A;
            z-index: 1;
            margin: 0;
        }
        
        .values-section-wrapper .value-icon {
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 40px 20px 30px;
            position: relative;
            z-index: 2;
        }
        
        .values-section-wrapper .value-icon img {
            width: 180% !important;
            height: 200% !important;
            object-fit: contain;
        }
        
        .values-section-wrapper .value-text {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.7;
            color: #333;
            text-align: left;
            position: relative;
            z-index: 2;
            height: 330px;
            margin: 0;
            padding-top: 10px;
            flex-shrink: 0;
        }

        .mySwiper2 {
            display: none  !important;
        }
        .valuesDS {
            display: flex;
        }

        
        /* Responsive untuk tablet */
        @media (max-width: 1200px) {
            .mySwiper2 {
                display: block  !important;
            }
            .valuesDS {
                display: none !important;
            }
        }
        
        
        /* Responsive untuk mobile */
       
    </style>
    
    <div class="values-container">
        <h1 class="values-title">Our Values</h1>
        
        <div class="values-grid valuesDS">
            <!-- Value 1 -->
            <div class="value-card">
                <div class="value-number">1</div>
                <div class="value-icon">
                    <img src="img/Visual Values/Visual Values-01.png" alt="Berpusat pada Kristus">
                </div>
                <div class="value-text">
                    Kristus yang telah mati bagi dosa kita, dan bangkit menjadi pembela kita, menjadi dasar hidup dari apa yang kita kejar, cintai, dan anggap paling penting.
                </div>
            </div>
            
            <!-- Value 2 -->
            <div class="value-card">
                <div class="value-number">2</div>
                <div class="value-icon">
                    <img src="img/Visual Values/Visual Values-02.png" alt="Dimuridkan">
                </div>
                <div class="value-text">
                    Proses menjadi murid yang mengikuti, belajar, dan
                </div>
            </div>
            
            <!-- Value 3 -->
            <div class="value-card">
                <div class="value-number">3</div>
                <div class="value-icon">
                    <img src="img/Visual Values/Visual Values-03.png" alt="Dipersatukan dalam Tuhan">
                </div>
                <div class="value-text">
                    TPS adalah organisasi yang mengurus program pembinaan mahasiswa baru dan Astor. TPS dibentuk sebagai sinergi dari lembaga kemahasiswaan (diwakili BEM) - Pelma - DMU untuk menjadi keluarga pertama mahasiswa baru untuk mempersiapkan diri sebelum masuk pembinaan-pembinaan yang ada di Petra.
                </div>
            </div>
            
            <!-- Value 4 -->
            <div class="value-card">
                <div class="value-number">4</div>
                <div class="value-icon">
                    <img src="img/Visual Values/Visual Values-04.png" alt="Authentic Growth">
                </div>
                <div class="value-text">
                    TPS adalah organisasi yang mengurus program pembinaan mahasiswa baru dan Astor. TPS dibentuk sebagai sinergi dari lembaga kemahasiswaan (diwakili BEM) - Pelma - DMU untuk menjadi keluarga pertama mahasiswa baru untuk mempersiapkan diri sebelum masuk pembinaan-pembinaan yang ada di Petra.
                </div>
            </div>
            
            <!-- Value 5 -->
            <div class="value-card">
                <div class="value-number">5</div>
                <div class="value-icon">
                    <img src="img/Visual Values/Visual Values-05.png" alt="Membawa Kabar Baik">
                </div>
                <div class="value-text">
                    TPS adalah organisasi yang mengurus program pembinaan mahasiswa baru dan Astor. TPS dibentuk sebagai sinergi dari lembaga kemahasiswaan (diwakili BEM) - Pelma - DMU untuk menjadi keluarga pertama mahasiswa baru untuk mempersiapkan diri sebelum masuk pembinaan-pembinaan yang ada di Petra.
                </div>
            </div>
        </div>

        <!-- Swiper Container -->
    <div class="swiper mySwiper2">
        <div class="swiper-wrapper">
            <!-- Slide 1 -->
            <div class="swiper-slide my-2 px-2 max-w-2xl">
               <div class="value-card">
                <div class="value-number">1</div>
                <div class="value-icon">
                    <img src="img/Visual Values/Visual Values-01.png" alt="Berpusat pada Kristus">
                </div>
                <div class="value-text">
                    Kristus yang telah mati bagi dosa kita, dan bangkit menjadi pembela kita, menjadi dasar hidup dari apa yang kita kejar, cintai, dan anggap paling penting.
                </div>
            </div>
            </div>

            <!-- Slide 2 -->
            <div class="swiper-slide my-2 px-2 max-w-2xl">
                <div class="value-card">
                    <div class="value-number">2</div>
                    <div class="value-icon">
                        <img src="img/Visual Values/Visual Values-02.png" alt="Dimuridkan">
                    </div>
                    <div class="value-text">
                        Proses menjadi murid yang mengikuti, belajar, dan
                    </div>
            </div>
            </div>

            <!-- Slide 3 -->
            <div class="swiper-slide my-2 px-2 max-w-2xl">
               <div class="value-card">
                <div class="value-number">3</div>
                <div class="value-icon">
                    <img src="img/Visual Values/Visual Values-03.png" alt="Dipersatukan dalam Tuhan">
                </div>
                <div class="value-text">
                    TPS adalah organisasi yang mengurus program pembinaan mahasiswa baru dan Astor. TPS dibentuk sebagai sinergi dari lembaga kemahasiswaan (diwakili BEM) - Pelma - DMU untuk menjadi keluarga pertama mahasiswa baru untuk mempersiapkan diri sebelum masuk pembinaan-pembinaan yang ada di Petra.
                </div>
            </div>
            </div>

            <div class="swiper-slide my-2 px-2 max-w-2xl">
               <div class="value-card">
                    <div class="value-number">4</div>
                    <div class="value-icon">
                        <img src="img/Visual Values/Visual Values-04.png" alt="Authentic Growth">
                    </div>
                    <div class="value-text">
                        TPS adalah organisasi yang mengurus program pembinaan mahasiswa baru dan Astor. TPS dibentuk sebagai sinergi dari lembaga kemahasiswaan (diwakili BEM) - Pelma - DMU untuk menjadi keluarga pertama mahasiswa baru untuk mempersiapkan diri sebelum masuk pembinaan-pembinaan yang ada di Petra.
                    </div>
                </div>
            </div>

            <div class="swiper-slide my-2 px-2 max-w-2xl">
               <div class="value-card">
                    <div class="value-number">5</div>
                    <div class="value-icon">
                        <img src="img/Visual Values/Visual Values-05.png" alt="Membawa Kabar Baik">
                    </div>
                    <div class="value-text">
                        TPS adalah organisasi yang mengurus program pembinaan mahasiswa baru dan Astor. TPS dibentuk sebagai sinergi dari lembaga kemahasiswaan (diwakili BEM) - Pelma - DMU untuk menjadi keluarga pertama mahasiswa baru untuk mempersiapkan diri sebelum masuk pembinaan-pembinaan yang ada di Petra.
                    </div>
                </div>
            </div>
            
            
        </div>
        <div class="swiper-pagination mt-8"></div>
    </div>
    </div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof Swiper !== 'undefined') {
        var swiper = new Swiper(".mySwiper2", {
            loop: true,
            grabCursor: true,
            spaceBetween: 30,
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            breakpoints: {
                0: {
                    slidesPerView: 1
                },
                640: {
                    slidesPerView: 2
                },
                960: {
                    slidesPerView: 3
                }
            }
        });
    }
});
</script>
    
</section>

<section id="kegiatan" class="bg-[#F7AD1A] py-16">
        <div class="container mx-auto px-4 sm:px-16 max-w-7xl">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-white mb-2">Kegiatan Pembinaan</h2>
                <p class="text-white">Kegiatan apa saja yang dikelola oleh Tim Petra Sinergi</p>
            </div>

            <!-- Swiper Container -->
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    <!-- Slide 1 -->
                    <div class="swiper-slide my-2 px-2 max-w-2xl">
                        <div class="bg-white rounded-4xl h-full min-h-[400px] max-h-[500px] flex flex-col justify-between overflow-hidden "style="box-shadow: 4px 0 6px -2px rgba(0,0,0,0.3), 
                    0 4px 6px -2px rgba(0,0,0,0.3);">
                            <div class="h-48 overflow-hidden rounded-t-2xl">
                                <img src="assets/img/pastor.jpg" alt="Kegiatan SL" class="w-full h-full object-cover">
                            </div>
                            <div class="p-6 flex-1">
                                <h3 class="font-semibold text-gray-900 text-lg mb-3">Persekutuan Astor (PASTOR)</h3>
                                <p class="text-gray-600 italic text-sm relative pl-6 overflow-hidden">
                                    <span class="absolute left-0 -top-1 text-gray-300 text-xl">"</span>
                                    Wujud sinergi itu adalah dengan teman-teman LK, Pelma, dan dosen-dosen DMU untuk menggarap pembinana ini bersama-sama dengan menyambut adik-adiWujud sinergi itu adalah dengan teman-teman LK, Pelma, dan dosen-dosen DMU untuk menggarap pembinana ini bersama-sama dengan menyambut adik-adik
                                    <span class="text-gray-300 text-xl">"</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 2 -->
                    <div class="swiper-slide my-2 px-2 max-w-2xl">
                        <div class="bg-white rounded-4xl h-full min-h-[400px] max-h-[500px] flex flex-col justify-between overflow-hidden "style="box-shadow: 4px 0 6px -2px rgba(0,0,0,0.3), 
                    0 4px 6px -2px rgba(0,0,0,0.3);">
                            <div class="h-48 overflow-hidden rounded-t-2xl">
                                <img src="assets/img/kegiatan1.jpg" alt="Kegiatan SL" class="w-full h-full object-cover">
                            </div>
                            <div class="p-6 flex-1">
                                <h3 class="font-semibold text-gray-900 text-lg mb-3">Kegiatan SL</h3>
                                <p class="text-gray-600 italic text-sm relative pl-6">
                                    <span class="absolute left-0 -top-1 text-gray-300 text-xl">"</span>
                                    SL adalah mata kuliah umum di mana Calon Astor diperlengkapi dasar-dasar pemahaman iman dengan pembahasan yang terstruktur, kritis, dan berdasar bukti-bukti yang kuat dalam topik-topik menarik (seperti mengapa saya Kristen, siapa Allah sebenarnya, apa bukti Alkitab adalah Firman Allah, dsb.).
                                    <span class="text-gray-300 text-xl">"</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 3 -->
                    <div class="swiper-slide my-2 px-2 max-w-2xl">
                        <div class="bg-white rounded-4xl h-full min-h-[400px] max-h-[500px] flex flex-col justify-between overflow-hidden "style="box-shadow: 4px 0 6px -2px rgba(0,0,0,0.3), 
                    0 4px 6px -2px rgba(0,0,0,0.3);">
                            <div class="h-48 overflow-hidden rounded-t-2xl">
                                <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=500&h=300&fit=crop&crop=center" alt="Kegiatan SL" class="w-full h-full object-cover">
                            </div>
                            <div class="p-6 flex-1">
                                <h3 class="font-semibold text-gray-900 text-lg mb-3">Kegiatan SL</h3>
                                <p class="text-gray-600 italic text-sm relative pl-6">
                                    <span class="absolute left-0 -top-1 text-gray-300 text-xl">"</span>
                                    SL adalah mata kuliah umum di mana Calon Astor diperlengkapi dasar-dasar pemahaman iman dengan pembahasan yang terstruktur, kritis, dan berdasar bukti-bukti yang kuat dalam topik-topik menarik (seperti mengapa saya Kristen, siapa Allah sebenarnya, apa bukti Alkitab adalah Firman Allah, dsb.).
                                    <span class="text-gray-300 text-xl">"</span>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                </div>
                <div class="swiper-pagination mt-8"></div>
            </div>
        </div>
    </section>

    <!-- <script src="https://cdn.tailwindcss.com"></script> -->
<style>
    .bg-classroom {
        background-image: url('assets/img/astor25.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }
    
    /* Fallback with gradient overlay */
    .bg-fallback {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }
</style>

<!-- Main Section with Background -->
<section class="relative">
    <div class="bg-classroom w-full lg:h-[400px] md:h-[250px] sm:h-[200px] h-[129px] flex items-end">
        <!-- Content overlay -->
        <div class="relative z-10 text-white flex flex-col px-4 sm:px-6 md:px-12 lg:px-48 pb-8">
            <h1 class="lg:text-[155px] md:text-[80px] sm:text-[60px] text-[48px] font-bold leading-none">
                ASTOR
            </h1>
            <p class="lg:text-[45px] md:text-[24px] sm:text-[20px] text-[18px] opacity-90 -mt-1 md:-mt-2 sm:-mt-1.5 xs:-mt-1">
                Asisten Tutorial
            </p>
        </div>
    </div>
</section>

<!-- Community Section -->
<section class="bg-white pt-12">
    <div class="container mx-auto px-6 max-w-[1219px]">
        <div class="grid grid-cols-2 gap-6 lg:gap-24 md:gap-12 sm:gap-6 items-center">
            <!-- Text Content -->
            <div class="space-y-6">
                <h2 class="text-[13px] lg:text-2xl md:text-xl sm:text-lg text-[#6E5A30] leading-tight">
                    <span class="font-bold">Komunitas</span> orang yang <span class="font-bold">menerima</span>
                    <span class="font-bold">Kasih Tuhan</span> yang ditunjukkan lewat
                    <span class="font-bold">pengorbanan-Nya di kayu salib</span> dan
                    mau <span class="font-bold">belajar mengasihi</span> serta mau
                    <span class="font-bold">bertumbuh</span> hingga menjadi <span class="font-bold">lulusan
                    yang taat dan setia sampai akhir
                    hidupnya</span>
                </h2>
            </div>

            <!-- Image -->
            <div class="flex justify-center">
                <img src="assets/img/asto111.jpg" 
                     alt="Happy students celebrating" 
                     class="rounded-lg shadow-lg w-full max-w-[586px] h-[176px] sm:h-[250px] object-cover">
            </div>
        </div>
    </div>
</section>

<!-- Requirements Section -->
<section class="py-12 sm:py-18">
    <div class="container mx-auto px-6 max-w-[1219px]">
        <div class="grid  grid-cols-2 gap-3 lg:gap-24 md:gap-12 sm:gap-6 items-center">
            <!-- Image -->
            <div class="flex justify-center">
                <img src="assets/img/asto111.jpg" 
                     alt="Learning session in classroom" 
                     class="rounded-lg shadow-lg w-full max-w-[586px] h-[173px] sm:h-[250px] object-cover">
            </div>

            <!-- Requirements Content -->
            <div class="space-y-0">
                <div>
                    <h3 class="text-xs md:text-base sm:text-sm text-[#6E5A30] ">
                        Apa syarat menjadi <span class="font-bold">Astor</span>?
                    </h3>
                </div>

                <div class="space-y-0">
                    <div class="flex items-start space-x-1">
                        <div class="w-1 h-1 sm:w-[5px] sm:h-[5px] bg-[#6E5A30] rounded-full mt-2 sm:mt-1.5 flex-shrink-0"></div>
                        <p class="text-[#6E5A30] text-[10px] md:text-[13px] sm:text-xs leading-tight sm:leading-normal">
                            IPK yang diiselsaikan (hingga semester genap) ≥ 2.50
                        </p>
                    </div>

                    <div class="flex items-start space-x-1">
                        <div class="w-1 h-1 sm:w-[5px] sm:h-[5px] bg-[#6E5A30] rounded-full mt-2 sm:mt-1.5 flex-shrink-0"></div>
                        <p class="text-[#6E5A30] text-[10px] md:text-[13px] sm:text-xs leading-tight sm:leading-normal">
                            Beriman Kristiani
                        </p>
                    </div>

                    <div class="flex items-start space-x-1">
                        <div class="w-1 h-1 sm:w-[5px] sm:h-[5px] bg-[#6E5A30] rounded-full mt-2 sm:mt-1.5 flex-shrink-0"></div>
                        <p class="text-[#6E5A30] text-[10px] md:text-[13px] sm:text-xs leading-tight sm:leading-normal">
                            Terkorkati di LEG dan ingin melanjutkan proses belajar
                        </p>
                    </div>

                    <div class="flex items-start space-x-1">
                        <div class="w-1 h-1 sm:w-[5px] sm:h-[5px] bg-[#6E5A30] rounded-full mt-2 sm:mt-1.5 flex-shrink-0"></div>
                        <p class="text-[#6E5A30] text-[10px] md:text-[13px] sm:text-xs leading-tight sm:leading-normal">
                            Mau belajar membangun hidup melalui pelayanan Astor
                        </p>
                    </div>

                    <div class="flex items-start space-x-1">
                        <div class="w-1 h-1 sm:w-[5px] sm:h-[5px] bg-[#6E5A30] rounded-full mt-2 sm:mt-1.5 flex-shrink-0"></div>
                        <p class="text-[#6E5A30] text-[10px] md:text-[13px] sm:text-xs leading-tight sm:leading-normal">
                            Bersedia mengikuti rangkaian pembinaan Astor
                        </p>
                    </div>

                    <div class="ml-5 sm:ml-4 space-y-0">
                        <div class="flex items-start space-x-1">
                            <div class="w-1 h-1 sm:w-[5px] sm:h-[5px] bg-[#6E5A30] rounded-full mt-2 sm:mt-1.5 flex-shrink-0"></div>
                            <p class="text-[#6E5A30] text-[10px] md:text-[13px] sm:text-xs leading-tight sm:leading-normal">
                                Semester Genap: KTB, Pastor, SL*, DM, Peralatan WGO, I-Camp
                            </p>
                        </div>
                        <div class="flex items-start space-x-1">
                            <div class="w-1 h-1 sm:w-[5px] sm:h-[5px] bg-[#6E5A30] rounded-full mt-2 sm:mt-1.5 flex-shrink-0"></div>
                            <p class="text-[#6E5A30] text-[10px] md:text-[13px] sm:text-xs leading-tight sm:leading-normal">
                                Semester Gasal: KTB, Pastor, Briefing LEG
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Check if background image loads successfully
    function checkImageLoad() {
        const testImg = new Image();
        testImg.onload = function() {
            console.log('Background image loaded successfully');
        };
        testImg.onerror = function() {
            console.warn('Background image failed to load, using fallback');
            // Switch to fallback background
            const bgElement = document.querySelector('.bg-classroom');
            if (bgElement) {
                bgElement.classList.remove('bg-classroom');
                bgElement.classList.add('bg-fallback');
            }
        };
        testImg.src = 'assets/img/astor25.jpg';
    }

    // Run check when page loads
    document.addEventListener('DOMContentLoaded', checkImageLoad);
</script>

<!-- What We Do Section -->
<section id="whatwedo" class="whatwedo-section-wrapper">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700&display=swap" rel="stylesheet">
<style>
.whatwedo-section-wrapper {
    position: relative;
    width: 100%;
    min-height: 200px;
    background: #FCF9EF;
    padding: 40px 0;
    overflow: hidden;
}

.whatwedo-container {
    position: relative;
    max-width: 1440px;
    margin: 0 auto;
    padding: 0 45px;
}

.whatwedo-background-block {
    position: absolute;
    width: 60%;
    height: 80%;
    left: -45px;
    top: 0;
    background: #FCF9EF;
    z-index: 1;
}

.whatwedo-content {
    position: relative;
    display: flex;
    align-items: stretch;
    justify-content: space-between;
    min-height: 300px;
    z-index: 2;
}

.whatwedo-left {
    flex: 0 0 50%;
    max-width: 600px;
    padding-right: 40px;
}

.whatwedo-title {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-weight: 700;
    font-size: 64px;
    line-height: 1.1;
    color: #FF8B00;
    margin-bottom: 40px;
    letter-spacing: 0%;
}

.whatwedo-title .subtitle {
    font-weight: 700;
    color: #FF8B00;
    display: block;
}

.whatwedo-btn {
    display: inline-block;
    width: 300px;
    height: 45px;
    background: #FF8B00;
    border-radius: 8px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
}

.whatwedo-btn-text {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-weight: 700;
    font-size: 20px;
    line-height: 100%;
    text-align: center;
    color: white;
    letter-spacing: 0%;
}

.whatwedo-btn:hover {
    background: #e67a00;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(255, 139, 0, 0.3);
}

.whatwedo-right {
    flex: 0 0 50%;
    display: flex;
    justify-content: flex-end;
    align-items: center;
}

.whatwedo-image {
    width: 100%;
    height: 100%;
    max-width: none;
    border-radius: 12px;
    object-fit: cover;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    align-items: center;
}


/* Responsive Design */
@media (max-width: 1200px) {
    .whatwedo-image {
        width: 500px;
        height: 280px;
    }
    
    .whatwedo-background-block {
        width: 700px;
    }
}

@media (max-width: 992px) {
    .whatwedo-content {
        flex-direction: column;
        text-align: center;
        gap: 40px;
    }
    
    .whatwedo-left {
        padding-right: 0;
        max-width: 100%;
    }
    
    .whatwedo-image {
        width: 100%;
        max-width: 600px;
        height: 300px;
    }
    
    .whatwedo-title {
        font-size: 48px;
    }
}

@media (max-width: 768px) {
    .whatwedo-section-wrapper {
        padding: 40px 0;
    }
    
    .whatwedo-title {
        font-size: 36px;
    }
    
    .whatwedo-btn {
        width: 250px;
        height: 40px;
    }
    
    .whatwedo-btn-text {
        font-size: 18px;
    }
    
    .social-networks-title {
        font-size: 36px;
    }
    
    .social-networks-subtitle {
        font-size: 24px;
    }
    
    .social-links {
        flex-direction: column;
        align-items: center;
    }
}

@media (max-width: 480px) {
    .whatwedo-container {
        padding: 0 20px;
    }
    
    .whatwedo-title {
        font-size: 28px;
    }
    
    .whatwedo-btn {
        width: 200px;
        height: 36px;
    }
    
    .whatwedo-btn-text {
        font-size: 16px;
    }
}
</style>

<div class="whatwedo-container">
    <div class="whatwedo-background-block"></div>
    <div class="whatwedo-content">
        <div class="whatwedo-left">
            <h1 class="whatwedo-title">
                This is<br>
                <span class="subtitle">What We Do</span>
            </h1>
            <a href="ourteam.php" class="whatwedo-btn">
                <span class="whatwedo-btn-text">More About Our Team</span>
            </a>
        </div>
        <div class="whatwedo-right">
            <img src="img/foto_tps.JPG" alt="Tim Petra Sinergi Team" class="whatwedo-image">
        </div>
    </div>
</div>
</section>

<!-- Footer Section -->
<footer class="footer">
<style>
.footer {
    width: 100%;
    background: white;
    color: #8B7355;
    padding: 60px 0 40px;
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.footer-container {
    max-width: 1440px;
    margin: 0 auto;
    padding: 0 45px;
}

.footer-content {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr 1fr;
    gap: 60px;
    margin-bottom: 40px;
}

.footer-section h3 {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-weight: 700;
    font-size: 18px;
    color: #8B7355;
    margin-bottom: 20px;
}

.footer-section p,
.footer-section a {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-weight: 400;
    font-size: 14px;
    line-height: 1.6;
    color: #8B7355;
    text-decoration: none;
    display: block;
    margin-bottom: 8px;
}

.footer-section a:hover {
    color: #FF8B00;
    transition: color 0.3s ease;
}

.footer-section .social-footer-links {
    margin-top: 20px;
    display: flex;
    gap: 15px;
}

.footer-section .social-footer-links a {
    display: inline-flex;
    align-items: center;
    padding: 8px 16px;
    border-radius: 25px;
    font-weight: 600;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.3s ease;
}

/* Instagram Button - Orange background */
.footer-section .social-footer-links a.instagram {
    background: #FF8B00;
    color: white;
    border: none;
}

.footer-section .social-footer-links a.instagram:hover {
    background: #e67a00;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(255, 139, 0, 0.3);
}

/* LINE Button - White background with orange border */
.footer-section .social-footer-links a.line {
    background: white;
    color: #FF8B00;
    border: 2px solid #FF8B00;
}

.footer-section .social-footer-links a.line:hover {
    background: #FF8B00;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(255, 139, 0, 0.3);
}

/* Icons */
.footer-section .social-footer-links a::before {
    content: '';
    width: 20px;
    height: 20px;
    margin-right: 8px;
    background-size: contain;
    background-repeat: no-repeat;
    background-position: center;
    flex-shrink: 0;
}

.footer-section .social-footer-links a.instagram::before {
    content: '📷';
    background: none;
    font-size: 16px;
    width: auto;
    height: auto;
}

.footer-section .social-footer-links a.line::before {
    content: 'L';
    background: #00C300;
    color: white;
    font-weight: bold;
    font-size: 12px;
    width: 18px;
    height: 18px;
    border-radius: 3px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.footer-bottom {
    border-top: 1px solid #D0C4A6;
    padding-top: 20px;
    text-align: center;
}

.footer-copyright {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-weight: 400;
    font-size: 14px;
    color: #8B7355;
}

/* Responsive Footer Design */
@media (max-width: 992px) {
    .footer-content {
        grid-template-columns: 1fr 1fr;
        gap: 40px;
    }
}

@media (max-width: 768px) {
    .footer {
        padding: 40px 0 30px;
    }
    
    .footer-container {
        padding: 0 20px;
    }
    
    .footer-content {
        grid-template-columns: 1fr;
        gap: 30px;
        text-align: center;
    }
    
    .footer-section .social-footer-links {
        justify-content: center;
        flex-wrap: wrap;
    }
}

@media (max-width: 480px) {
    .footer-section h3 {
        font-size: 16px;
    }
    
    .footer-section p,
    .footer-section a {
        font-size: 13px;
    }
    
    .footer-section .social-footer-links {
        flex-direction: column;
        align-items: center;
    }
}
</style>

    <div class="footer-container">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Tim Petra Sinergi</h3>
                <p>Gedung S.103-104<br>
                Universitas Kristen Petra<br>
                Surabaya, Indonesia</p>
                <p><strong>Email:</strong> tps@petra.ac.id</p>
            </div>
            
            <div class="footer-section">
                <h3>Links</h3>
                <a href="#home">Home</a>
                <a href="#recruitment">Open Recruitment</a>
                <a href="#kegiatan">Kegiatan</a>
                <a href="#faq">F.A.Q</a>
                <a href="#login">Login to TPS</a>
            </div>
            
            <div class="footer-section">
                <h3>Our team</h3>
                <a href="ourteam.php">Community Maintain</a>
                <a href="ourteam.php">Event</a>
                <a href="ourteam.php">Secretariat</a>
                <a href="ourteam.php">Production House</a>
                <a href="ourteam.php">Branding</a>
                <a href="ourteam.php">Event Office</a>
            </div>
            
            <div class="footer-section">
                <h3>Our social media networks</h3>
                <p>Tetap update dengan kami lewat media sosial TPS</p>
                <div class="social-footer-links">
                    <a href="https://instagram.com/timpetrasinergi" class="instagram" target="_blank">
                        <i class='bx bxl-instagram'></i>@timpetrasinergi
                    </a>
                    <a href="#" class="line" target="_blank">
                        <i class="fa-brands fa-line"></i>@40a54826
                    </a>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p class="footer-copyright">© 2025 Tim Petra Sinergi</p>
        </div>
    </div>
</footer>