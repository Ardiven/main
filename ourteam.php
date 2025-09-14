<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tim Petra Sinergi - Open Recruitment</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="shortcut icon" href="../../images/logo white text.png" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'petra-blue': '#47536e',
                        'petra-light': '#6b7c95'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="fixed top-0 w-full bg-white shadow-lg z-50">
        <div class="container mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <img src="../../images/logo white text.png" alt="TPS Logo" class="h-12 w-10">
                <h1 class="text-xl font-bold text-petra-blue">Tim Petra Sinergi</h1>
            </div>
            <nav class="hidden lg:block">
                <a href="#" class="bg-petra-blue text-white px-6 py-2 rounded-full hover:bg-petra-light transition-colors duration-300">
                    Home
                </a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="pt-20">
        <!-- Hero Section -->
        <section class="bg-gradient-to-br from-petra-blue to-petra-light py-16">
            <div class="container mx-auto px-4 text-center">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Open Recruitment</h2>
                <p class="text-xl text-white/90 max-w-4xl mx-auto leading-relaxed">
                    Tim Petra Sinergi terdiri dari 5 bagian tim besar yang membantu pengelolaan pembinaan Mahasiswa Baru dan Astor.
                </p>
                <p class="text-lg text-white/80 max-w-3xl mx-auto mt-4">
                    Terdapat beberapa skill dan keminatan yang dibutuhkan untuk mendukung tim yang ada. Berikut keminatan yang bisa teman-teman pilih:
                </p>
            </div>
        </section>

        <!-- Specializations Section -->
        <section class="py-16">
            <div class="container mx-auto px-4">
                <div class="grid lg:grid-cols-12 gap-8 items-start">
                    <!-- Left Column - Specializations -->
                    <div class="lg:col-span-8">
                        <div class="grid md:grid-cols-2 gap-8">
                            <!-- Administration -->
                            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6 group">
                                <div class="flex flex-col items-center text-center">
                                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4 group-hover:bg-petra-blue/10 transition-colors duration-300">
                                        <img src="img/icon/2023/Admin.png" alt="Admin" class="w-16 h-16 object-contain">
                                    </div>
                                    <h3 class="text-xl font-semibold text-petra-blue mb-3">Keminatan Administrasi</h3>
                                    <p class="text-gray-600 leading-relaxed">
                                        Keminatan di bidang Administrasi ditujukan untuk teman-teman yang memiliki skill dan ketertarikan dalam hal penyusunan data, scheduling, surat-menyurat, hingga pemeriksaan detail terkait absensi dan barang.
                                    </p>
                                </div>
                            </div>

                            <!-- Design -->
                            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6 group">
                                <div class="flex flex-col items-center text-center">
                                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4 group-hover:bg-petra-blue/10 transition-colors duration-300">
                                        <img src="img/icon/2023/Design.png" alt="Design" class="w-16 h-16 object-contain">
                                    </div>
                                    <h3 class="text-xl font-semibold text-petra-blue mb-3">Keminatan Design</h3>
                                    <p class="text-gray-600 leading-relaxed">
                                        Keminatan di bidang Design ditujukan untuk teman-teman yang tertarik dalam produksi konten terutama konten design dan gambar.
                                    </p>
                                </div>
                            </div>

                            <!-- Video -->
                            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6 group">
                                <div class="flex flex-col items-center text-center">
                                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4 group-hover:bg-petra-blue/10 transition-colors duration-300">
                                        <img src="img/icon/2023/Video.png" alt="Video" class="w-16 h-16 object-contain">
                                    </div>
                                    <h3 class="text-xl font-semibold text-petra-blue mb-3">Keminatan Video</h3>
                                    <p class="text-gray-600 leading-relaxed">
                                        Keminatan di bidang Video ditujukan untuk teman-teman yang tertarik dalam produksi konten terutama konten yang berupa audio visual.
                                    </p>
                                </div>
                            </div>

                            <!-- Event -->
                            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6 group">
                                <div class="flex flex-col items-center text-center">
                                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4 group-hover:bg-petra-blue/10 transition-colors duration-300">
                                        <img src="img/icon/2023/Event.png" alt="Event" class="w-16 h-16 object-contain">
                                    </div>
                                    <h3 class="text-xl font-semibold text-petra-blue mb-3">Keminatan Event</h3>
                                    <p class="text-gray-600 leading-relaxed">
                                        Keminatan di bidang Event ditujukan untuk teman-teman yang tertarik dalam mengembangkan konsep dan menjalankan sebuah program acara.
                                    </p>
                                </div>
                            </div>

                            <!-- Social Media -->
                            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6 group">
                                <div class="flex flex-col items-center text-center">
                                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4 group-hover:bg-petra-blue/10 transition-colors duration-300">
                                        <img src="img/icon/2023/Socmed.png" alt="Social Media" class="w-16 h-16 object-contain">
                                    </div>
                                    <h3 class="text-xl font-semibold text-petra-blue mb-3">Keminatan Social Media & Content Creator</h3>
                                    <p class="text-gray-600 leading-relaxed">
                                        Keminatan di bidang Social Media dan Content Creator ditujukan untuk teman-teman yang tertarik di dunia digital terutama pengamatan terhadap social media dan pembuatan konten kreatif.
                                    </p>
                                </div>
                            </div>

                            <!-- Content Writing -->
                            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6 group">
                                <div class="flex flex-col items-center text-center">
                                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4 group-hover:bg-petra-blue/10 transition-colors duration-300">
                                        <img src="img/icon/2023/ScriptCopywriting.png" alt="Content Writing" class="w-16 h-16 object-contain">
                                    </div>
                                    <h3 class="text-xl font-semibold text-petra-blue mb-3">Keminatan Content Writing</h3>
                                    <p class="text-gray-600 leading-relaxed">
                                        Keminatan di bidang Content Writing ditujukan untuk teman-teman yang memiliki ketertarikan dan skill dalam menulis baik sebagai script video, brief maupun caption Instagram.
                                    </p>
                                </div>
                            </div>

                            <!-- Community Maintaining -->
                            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6 group">
                                <div class="flex flex-col items-center text-center">
                                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4 group-hover:bg-petra-blue/10 transition-colors duration-300">
                                        <img src="img/icon/2023/Commain.png" alt="Community" class="w-16 h-16 object-contain">
                                    </div>
                                    <h3 class="text-xl font-semibold text-petra-blue mb-3">Keminatan Community Maintaining</h3>
                                    <p class="text-gray-600 leading-relaxed">
                                        Keminatan Community Maintaining ditujukan untuk teman-teman yang tertarik dalam melihat kebutuhan dari seseorang maupun sekumpulan orang dalam komunitas.
                                    </p>
                                </div>
                            </div>

                            <!-- Web/IT -->
                            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6 group">
                                <div class="flex flex-col items-center text-center">
                                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4 group-hover:bg-petra-blue/10 transition-colors duration-300">
                                        <img src="img/icon/2023/Web_IT.png" alt="Web IT" class="w-16 h-16 object-contain">
                                    </div>
                                    <h3 class="text-xl font-semibold text-petra-blue mb-3">Keminatan Web/IT</h3>
                                    <p class="text-gray-600 leading-relaxed">
                                        Keminatan Web/IT ditujukan untuk teman-teman yang tertarik dan memiliki skill dalam pengembangan website.
                                    </p>
                                </div>
                            </div>

                            <!-- Data Analyst -->
                            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6 group">
                                <div class="flex flex-col items-center text-center">
                                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4 group-hover:bg-petra-blue/10 transition-colors duration-300">
                                        <img src="img/icon/2023/DataAnalyst.png" alt="Data Analyst" class="w-16 h-16 object-contain">
                                    </div>
                                    <h3 class="text-xl font-semibold text-petra-blue mb-3">Keminatan Data Analyst</h3>
                                    <p class="text-gray-600 leading-relaxed">
                                        Keminatan Data Analyst ditujukan untuk teman-teman yang tertarik dalam pengolahan dan analisis data.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column - Image -->
                    <div class="lg:col-span-4 flex justify-center">
                        <div class="relative">
                            <img src="img/icon/Web.jpg" alt="Team Photo" class="rounded-2xl shadow-2xl max-w-full h-auto">
                            <div class="absolute inset-0 bg-petra-blue/10 rounded-2xl"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-16 bg-white">
            <div class="container mx-auto px-4 text-center">
                <a href="detail.php" class="inline-flex items-center bg-petra-blue text-white px-8 py-4 rounded-full text-lg font-semibold hover:bg-petra-light transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl">
                    Next
                    <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </section>

        <!-- Contact Section -->
        <section class="py-16 bg-gray-100">
            <div class="container mx-auto px-4">
                <div class="bg-white rounded-2xl shadow-lg p-8 max-w-2xl mx-auto text-center">
                    <h3 class="text-2xl font-bold text-petra-blue mb-4">Masih bingung dan ingin bertanya?</h3>
                    <p class="text-gray-600 mb-6">
                        Hubungi kami melalui Line Official Account untuk informasi lebih lanjut
                    </p>
                    <a href="https://line.me/R/ti/p/@szg5752d" class="inline-flex items-center bg-green-500 text-white px-6 py-3 rounded-full hover:bg-green-600 transition-colors duration-300 shadow-lg hover:shadow-xl">
                        <svg class="w-5 h-5 mr-2" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19.365 9.863c.349 0 .63.285.63.631 0 .345-.281.63-.63.63H17.61v1.125h1.755c.349 0 .63.283.63.63 0 .344-.281.629-.63.629h-2.386c-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.63-.63h2.386c.346 0 .627.285.627.63 0 .349-.281.63-.63.63H17.61v1.125h1.755zm-3.855 3.016c0 .27-.174.51-.432.596-.064.021-.133.031-.199.031-.211 0-.391-.09-.51-.25l-2.443-3.317v2.94c0 .344-.279.629-.631.629-.346 0-.626-.285-.626-.629V8.108c0-.27.173-.51.43-.595.06-.023.136-.033.194-.033.195 0 .375.104.495.254l2.462 3.33V8.108c0-.345.282-.63.63-.63.345 0 .63.285.63.63v4.771zm-5.741 0c0 .344-.282.629-.631.629-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.63-.63.346 0 .628.285.628.63v4.771zm-2.466.629H4.917c-.345 0-.63-.285-.63-.629V8.108c0-.345.285-.63.63-.63.348 0 .63.285.63.63v4.141h1.756c.348 0 .629.283.629.63 0 .344-.282.628-.629.628M24 10.314C24 4.943 18.615.572 12 .572S0 4.943 0 10.314c0 4.811 4.27 8.842 10.035 9.608.391.082.923.258 1.058.59.12.301.079.766.038 1.08l-.164 1.02c-.045.301-.24 1.186 1.049.645 1.291-.539 6.916-4.078 9.436-6.975C23.176 14.393 24 12.458 24 10.314"/>
                        </svg>
                        Contact Us: @szg5752d
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-petra-blue text-white py-8">
        <div class="container mx-auto px-4 text-center">
            <div class="flex items-center justify-center space-x-3 mb-4">
                <img src="../../images/logo white text.png" alt="TPS Logo" class="h-8 w-6">
                <h3 class="text-lg font-semibold">Tim Petra Sinergi</h3>
            </div>
            <p class="text-white/80">&copy; 2023 Tim Petra Sinergi. All rights reserved.</p>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="backToTop" class="fixed bottom-8 right-8 bg-petra-blue text-white p-3 rounded-full shadow-lg hover:bg-petra-light transition-all duration-300 opacity-0 pointer-events-none">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
        </svg>
    </button>

    <script>
        // Back to top functionality
        const backToTopButton = document.getElementById('backToTop');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.remove('opacity-0', 'pointer-events-none');
                backToTopButton.classList.add('opacity-100');
            } else {
                backToTopButton.classList.add('opacity-0', 'pointer-events-none');
                backToTopButton.classList.remove('opacity-100');
            }
        });
        
        backToTopButton.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add loading animation to cards
        const cards = document.querySelectorAll('.group');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'fadeInUp 0.6s ease forwards';
                }
            });
        }, { threshold: 0.1 });

        cards.forEach((card) => {
            observer.observe(card);
        });

        // Add CSS animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>