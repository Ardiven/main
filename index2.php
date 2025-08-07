<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About TPS - Tim Petra Sinergi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#5777ba',
                        'primary-dark': '#47536e',
                        'primary-light': '#7b94c9',
                        'text-primary': '#585a61',
                        'text-secondary': '#515f7d',
                        'bg-light': '#f2f5fa',
                        'bg-section': '#e8ecf5',
                        'footer-bg': '#eff2f8'
                    },
                }
            }
        }
    </script>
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
            right: -100%;
            top: 20%;
            width: 250%;
            height: 200%;
            z-index: -1;
            background-color: #e8ecf5;
            transform: skewY(135deg);
        }
    </style>
</head>
<body class="font-sans text-text-primary">
    
    <!-- Hero Section -->
    <section id="hero" class="w-full relative overflow-hidden pt-36 pb-24 hero-skew">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap items-center">
                <div class="lg:w-1/2 w-full lg:flex lg:flex-col lg:justify-center lg:items-stretch pt-5 lg:pt-0 order-2 lg:order-1">
                    <div>
                        <h1 class="text-5xl lg:text-6xl font-medium leading-tight text-primary font-special mb-4">About TPS</h1>
                        <h2 class="text-text-secondary mb-12 text-xl">Program pembinaan mahasiswa UK Petra dengan visi mengajak mahasiswa baru mulai memikirkan hidup yang berhasil dan bermakna</h2>
                        <a href="https://instagram.com/timpetrasinergi" class="inline-block font-heading font-medium text-base px-6 py-3 pl-12 rounded bg-primary-dark text-white relative transition-all duration-500 hover:bg-primary mb-3">
                            <i class="fab fa-instagram absolute text-xl left-5 top-2"></i>
                            Instagram
                        </a>
                    </div>
                </div>
                <div class="lg:w-1/2 w-full lg:flex lg:flex-col lg:items-stretch order-1 lg:order-2">
                    <img src="assets/img/tps.png" class="w-full h-auto" alt="">
                </div>
            </div>
        </div>
    </section>

    <main>
        <!-- Testimonials/Kegiatan Section -->
        <section id="testimonials" class="bg-gray-50 py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Kegiatan</h2>
            <p class="text-gray-600">Penjelasan tentang kegiatan apa saja yang dikelola oleh Tim Petra Sinergi</p>
        </div>

        <!-- Swiper Container -->
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                <!-- Slide 1 -->
                <div class="swiper-slide px-4">
                    <div class="bg-white shadow-md rounded-md p-6 h-full min-h-[260px] flex flex-col justify-between">
                        <div>
                            <h3 class="font-semibold text-gray-900 text-lg mb-3">Kelas Servant Leader (SL)</h3>
                            <p class="text-gray-600 italic text-sm relative pl-6">
                                <span class="absolute left-0 -top-1 text-gray-300 text-xl">"</span>
                                SL adalah mata kuliah umum di mana Calon Astor diperlengkapi dasar-dasar pemahaman iman dengan pembahasan yang terstruktur, kritis, dan berdasar bukti-bukti yang kuat dalam topik-topik menarik (seperti mengapa saya Kristen, siapa Allah sebenarnya, apa bukti Alkitab adalah Firman Allah, dsb.).
                                <span class="text-gray-300 text-xl">"</span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="swiper-slide px-4">
                    <div class="bg-white shadow-md rounded-md p-6 h-full min-h-[260px] flex flex-col justify-between">
                        <div>
                            <h3 class="font-semibold text-gray-900 text-lg mb-3">Kelompok Tumbuh Bersama (KTB)</h3>
                            <p class="text-gray-600 italic text-sm relative pl-6">
                                <span class="absolute left-0 -top-1 text-gray-300 text-xl">"</span>
                                Kelompok dengan 1 mentor (alumni UK Petra) yang akan membimbing dan memantau pertumbuhan rohani. KTB tersedia dalam beberapa opsi sesuai dengan jadwal dan interest mentor dan Astor dalam setiap kelompok.
                                <span class="text-gray-300 text-xl">"</span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="swiper-slide px-4">
                    <div class="bg-white shadow-md rounded-md p-6 h-full min-h-[260px] flex flex-col justify-between">
                        <div>
                            <h3 class="font-semibold text-gray-900 text-lg mb-3">PASTOR (Persekutuan Astor)</h3>
                            <p class="text-gray-600 italic text-sm relative pl-6">
                                <span class="absolute left-0 -top-1 text-gray-300 text-xl">"</span>
                                Wadah bagi calon astor untuk berkumpul, saling sharing, dan mendapatkan penyegaran rohani.
                                <span class="text-gray-300 text-xl">"</span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Slide 4 -->
                <div class="swiper-slide px-4">
                    <div class="bg-white shadow-md rounded-md p-6 h-full min-h-[260px] flex flex-col justify-between">
                        <div>
                            <h3 class="font-semibold text-gray-900 text-lg mb-3">MASTER</h3>
                            <p class="text-gray-600 italic text-sm relative pl-6">
                                <span class="absolute left-0 -top-1 text-gray-300 text-xl">"</span>
                                Pembekalan skill untuk membantu memaksimalkan pelayanan astor nantinya. Contohnya pembekalan tentang manajemen emosi, teknik konseling, dll.
                                <span class="text-gray-300 text-xl">"</span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Slide 5 -->
                <div class="swiper-slide px-4">
                    <div class="bg-white shadow-md rounded-md p-6 h-full min-h-[260px] flex flex-col justify-between">
                        <div>
                            <h3 class="font-semibold text-gray-900 text-lg mb-3">ICAMP</h3>
                            <p class="text-gray-600 italic text-sm relative pl-6">
                                <span class="absolute left-0 -top-1 text-gray-300 text-xl">"</span>
                                Camp selama kurang lebih satu minggu yang akan diselenggarakan di bulan Juli dan diikuti oleh calon astor yang setelah penilaian akhir diundang untuk mengikuti ICAMP. Sebagai step akhir persiapan sebelum akhirnya melayani di EE.
                                <span class="text-gray-300 text-xl">"</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div class="swiper-pagination mt-6"></div>
        </div>
    </div>
</section>

        <!-- Pendaftaran Astor Section -->
        <section id="pendaftaranAstor" class="py-16 bg-bg-light">
            <div class="container mx-auto px-4">
                <div class="text-center pb-8">
                    <h2 class="text-4xl font-normal mb-5 text-primary font-special">Pendaftaran Astor</h2>
                </div>

                <div class="mb-12">
                    <h4 class="text-xl font-semibold mb-4">Apa sih Astor itu?</h4>
                    <p class="mb-6">Keluarga Astor adalah komunitas orang yang menerima Kasih Tuhan yang ditunjukkan lewat pengorbanannya di kayu salib dan mau belajar mengasihi serta mau bertumbuh hingga menjadi lulusan yang taat dan setia sampai akhir hidupnya</p>
                    
                    <h4 class="text-xl font-semibold mb-4">Apa syarat menjadi Astor?</h4>
                    <ul class="list-disc list-inside space-y-2">
                        <li>IPK yang diselesaikan (hingga semester genap) >= 2.50</li>
                        <li>Beriman Kristiani</li>
                        <li>Terberkati di LEG dan ingin melanjutkan proses belajar</li>
                        <li>Belajar membangun hidup melalui pelayanan Astor</li>
                        <li>Bersedia mengikuti rangkaian pembinaan Astor
                            <br>
                            - Semester Genap: KTB, Pastor, SL*, Div. Persiapan WGG
                            <br>
                            - Semester Gasal: KTB, Pastor, Briefing LEG
                            <br>
                            - ICamp
                            <br>
                            <span class="text-xs">*khusus calon Astor baru</span>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
    </main>

 <!-- Footer -->
    <footer id="footer" class="bg-white text-primary-dark text-sm bg-footer-bg">
        <!-- Footer Top -->
        <div class="footer-top py-16 bg-white">
            <div class="container mx-auto px-4">
                <div class="grid lg:grid-cols-4 md:grid-cols-2 gap-8">
                    
                    <!-- Footer Contact -->
                    <div class="footer-contact mb-8">
                        <h3 class="text-xl font-bold text-primary-dark mb-8 font-heading">Tim Petra Sinergi</h3>
                        <p class="text-sm leading-6 font-heading text-gray-600">
                            Gedung S.102-103 <br>
                            Universitas Kristen Petra<br>
                            Surabaya, Indonesia <br><br>
                            <strong>Email:</strong> tps@petra.ac.id<br>
                        </p>
                    </div>

                    <!-- Footer Links -->
                    <div class="footer-links mb-8">
                        <h4 class="text-base font-bold text-primary-dark relative pb-3 mb-3">Links</h4>
                        <ul class="list-none p-0 m-0">
                            <li class="py-2 flex items-center">
                                <i class="fas fa-chevron-right pr-1 text-blue-300 text-lg leading-none"></i>
                                <a href="index.php" class="text-gray-600 transition-colors duration-300 inline-block leading-none hover:text-primary">Home</a>
                            </li>
                            <li class="py-2 flex items-center">
                                <i class="fas fa-chevron-right pr-1 text-blue-300 text-lg leading-none"></i>
                                <a href="http://tps.petra.ac.id/openrec/openrec.php" class="text-gray-600 transition-colors duration-300 inline-block leading-none hover:text-primary">Open Recruitment</a>
                            </li>
                            <li class="py-2 flex items-center">
                                <i class="fas fa-chevron-right pr-1 text-blue-300 text-lg leading-none"></i>
                                <a href="index.php#testimonials" class="text-gray-600 transition-colors duration-300 inline-block leading-none hover:text-primary">Kegiatan</a>
                            </li>
                            <li class="py-2 flex items-center">
                                <i class="fas fa-chevron-right pr-1 text-blue-300 text-lg leading-none"></i>
                                <a href="index.php#faq" class="text-gray-600 transition-colors duration-300 inline-block leading-none hover:text-primary">F.A.Q</a>
                            </li>
                            <li class="py-2 flex items-center">
                                <i class="fas fa-chevron-right pr-1 text-blue-300 text-lg leading-none"></i>
                                <a href="http://tps.petra.ac.id/login.php" class="text-gray-600 transition-colors duration-300 inline-block leading-none hover:text-primary">Login To TPS</a>
                            </li>
                        </ul>
                    </div>

                    <!-- Our Team Links -->
                    <div class="footer-links mb-8">
                        <h4 class="text-base font-bold text-primary-dark relative pb-3 mb-3">Our Team</h4>
                        <ul class="list-none p-0 m-0">
                            <li class="py-2 flex items-center">
                                <i class="fas fa-chevron-right pr-1 text-blue-300 text-lg leading-none"></i>
                                <a href="../openrec/openrec.php" class="text-gray-600 transition-colors duration-300 inline-block leading-none hover:text-primary">Community Maintain</a>
                            </li>
                            <li class="py-2 flex items-center">
                                <i class="fas fa-chevron-right pr-1 text-blue-300 text-lg leading-none"></i>
                                <a href="../openrec/openrec.php" class="text-gray-600 transition-colors duration-300 inline-block leading-none hover:text-primary">Creative</a>
                            </li>
                            <li class="py-2 flex items-center">
                                <i class="fas fa-chevron-right pr-1 text-blue-300 text-lg leading-none"></i>
                                <a href="../openrec/openrec.php" class="text-gray-600 transition-colors duration-300 inline-block leading-none hover:text-primary">Event</a>
                            </li>
                            <li class="py-2 flex items-center">
                                <i class="fas fa-chevron-right pr-1 text-blue-300 text-lg leading-none"></i>
                                <a href="../openrec/openrec.php" class="text-gray-600 transition-colors duration-300 inline-block leading-none hover:text-primary">Office</a>
                            </li>
                            <li class="py-2 flex items-center">
                                <i class="fas fa-chevron-right pr-1 text-blue-300 text-lg leading-none"></i>
                                <a href="../openrec/openrec.php" class="text-gray-600 transition-colors duration-300 inline-block leading-none hover:text-primary">Secretariat</a>
                            </li>
                        </ul>
                    </div>

                    <!-- Social Networks -->
                    <div class="footer-links mb-8">
                        <section id="contactus">
                            <h4 class="text-base font-bold text-primary-dark relative pb-3 mb-3">Our Social Networks</h4>
                            <p class="mb-3">Tetap update dengan kami lewat media sosial TPS</p>
                            <div class="social-links mt-3">
                                <a href="https://instagram.com/timpetrasinergi" class="instagram text-lg inline-block bg-primary text-white leading-none p-2 mr-1 rounded-full text-center w-9 h-9 transition-colors duration-300 hover:bg-gray-800">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="https://line.me/R/ti/p/@szg5752d" class="line text-lg inline-block bg-primary text-white leading-none p-2 mr-1 rounded-full text-center w-9 h-9 transition-colors duration-300 hover:bg-gray-800">
                                    <img src="img/line.png" class="h-5 -mt-1 -ml-0.5" alt="Line">
                                </a>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div class="container mx-auto px-4 py-4">
            <div class="md:flex md:justify-between md:items-center">
                <div class="copyright text-center md:text-left text-primary-dark">
                    &copy; 2025 <strong><span>Tim Petra Sinergi</span></strong>
                </div>
                <div class="credits text-center md:text-right text-primary-dark text-xs mt-1 md:mt-0">
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <a href="#" class="fixed hidden w-10 h-10 rounded-full right-4 bottom-4 bg-primary text-white transition-all duration-500 hover:bg-primary-light z-50" id="back-to-top">
        <i class="fas fa-chevron-up text-2xl absolute top-2 left-3"></i>
    </a>

    <script>
        // Back to top functionality
        window.addEventListener('scroll', function() {
            const backToTop = document.getElementById('back-to-top');
            if (window.pageYOffset > 300) {
                backToTop.classList.remove('hidden');
                backToTop.classList.add('block');
            } else {
                backToTop.classList.remove('block');
                backToTop.classList.add('hidden');
            }
        });

        document.getElementById('back-to-top').addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>
</body>
</html>