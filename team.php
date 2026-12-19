<?php include('header.php'); ?>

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
        .hero-bg {
            background-image: url('/main/img/TPS25/icon/bidang/rateng.jpg');
        }
    </style>

<body class="font-sans text-tps-dark">
    <header class="w-full h-full bg-gray-300 "><img src="/main/assets/img/Tim.jpg" alt="Struktur Organisasi" class="w-full "></header>

    <section class="mx-auto px-7 lg:px-12 pt-5 pb-10 md:py-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <div>
                <h2 class=" text-[64px] lg:text-[96px] font-bold text-[#F58220]">About Us</h2>
            </div>
            <div class="md:col-span-2 space-y-6 text-gray-600 text-justify leading-relaxed text-[18px] md:text-[20px] lg:text-[24px]">
                <p><strong class="text-gray-800">Tim Petra Sinergi</strong> adalah organisasi yang mengurus program pembinaan mahasiswa baru dan Astor. TPS dibentuk sebagai sinergi dari lembaga kemahasiswaan (diwakili BEM) - Pelma - DMU untuk menjadi keluarga pertama mahasiswa baru untuk mempersiapkan diri sebelum masuk pembinaan-pembinaan yang ada di Petra.</p>
                <p>Wujud sinergi itu adalah dengan teman-teman LK, Pelma, dan dosen-dosen DMU untuk <strong class="text-gray-800">menggarap pembinaan</strong> ini bersama-sama dengan menyambut adik-adik kelas mereka <strong class="text-gray-800">sebagai Astor, mentor, dan pembina dari Tim Petra Sinergi.</strong> Pembinaan yang dijalankan berupa kelompok diskusi dengan pembahasan yang dikurasi melalui Pusat Kepemimpinan Kristen.</p>
                <p>Pembinaan ini bertujuan untuk <strong class="text-gray-800">mengajak</strong> mahasiswa baru <strong class="text-gray-800">menyadari</strong> tentang makna hidup, makna diri, tujuan hidup, dan kritis berpikir tentang realitas kehidupan yang mereka jalani, supaya mereka dapat <strong class="text-gray-800">mulai membangun hidup yang berhasil dan bermakna.</strong></p>
            </div>
        </div>
    </section>

    <section class="mx-auto px-7 lg:px-12 py-10">
        <h2 class="text-[46px] sm:text-[64px] font-bold text-[#F58220] mb-10">Struktur<br>Organisasi</h2>
        <div class="w-full flex justify-center">
            <img src="/main/assets/img/Struktur.png" alt="Struktur Organisasi" class="w-full max-w-5xl rounded-lg">
        </div>
    </section>

    <section class="mx-auto px-7 lg:px-12 py-20">
        <h2 class="text-[46px] sm:text-[64px] font-bold text-[#F58220] mb-10">Our Team</h2>
        <div id="team-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 items-start">
        </div>
        <!--<div class="mt-6 flex justify-center">-->
        <!--    <a href="https://docs.google.com/forms/d/e/1FAIpQLScGg1MRD-tvBxBWazZXgi1SYe2yT5KWvWU_Gk7bFQpDzhNOGA/viewform" class="block w-full bg-[#FF8B00] text-white text-center font-bold max-w-[500px] py-3 rounded-lg shadow hover:bg-orange-600 transition-colors duration-300">-->
        <!--        Daftar sekarang-->
        <!--    </a>-->
        <!--</div>-->
    </section>
    <script>
        // Data semua divisi
        const teamsData = [
            {
                name: "Community Maintain and Development",
                bgImage: "/main/img/TPS25/icon/bidang/commain.png",
                icon: "/main/img/TPS25/icon/commain.webp",
                descriptions: [
                    "Bidang Commain merupakan bidang yang memperhatikan dan menyuarakan kebutuhan komunitas, serta menjadi Quality Assurance untuk memastikan Astor mendapat support melalui semua resources TPS.",

                ],
                skillRequirements: [
                    "Interpersonal Skills (Communication, Empathy, Basic Assertiveness)"
                    ],
                competencies: [
                    "Conceptual Thinking",
                    "Analytical Thinking",
                    "Creative Problem Solving"
                ]
            },
            {
                name: "Production House",
                bgImage: "/main/img/TPS25/icon/bidang/ph.jpg",
                icon: "/main/img/TPS25/icon/ph.webp", // Ganti path icon sesuai divisinya nanti
                descriptions: [
                    "Bidang PH adalah bidang yang memproduksi karya seni untuk penyampaian materi dan informasi, utuk mendukung pembinaan. PH menyusun mulai dari design, konten yang bersifat audiovisual, dan content writing.",
                   
                ],
                skillRequirements: [
                    "Basic Design and Content Creation Skills",
                    "Content Writing",
                    "Creativity"
                    ],
                competencies: [
                    "Basic and Advanced Design Thinking",
                    "Visual Communication (Transforming Messages into Visuals)",
                    "Project Management"
                ]
            },
            {
                name: "Event",
                bgImage: "/main/img/TPS25/icon/bidang/event.png",
                icon: "/main/img/TPS25/icon/event.webp",
                descriptions: [
                    "Bidang Event merupakan bidang yang berfokus pada penyelenggaraan acara-acara untuk Astor dan Maba. Tim Event belajar menyusun secara menyeluruh mulai dari realita, pemetaan kebutuhan-kebutuhan peserta, serta menjawabnya melalui penyelenggaraan event.",
                  
                ],
                skillRequirements: [
                    "Basic Event Making Knowledge (Planning, Concepting, Strategizing)",
                    "Teamwork"
                    ],
                competencies: [
                    "Creative Problem Solving",
                    "Leadership",
                    "Event Management Skills (from Planning to Execution)"
                ]
            },
            {
                name: "Office",
                bgImage: "/main/img/TPS25/icon/bidang/office.jpg",
                icon: "/main/img/TPS25/icon/office.webp",
                descriptions: [
                    "Bidang Office adalah bidang yang berlatih untuk menyediakan dan memfasilitasi keperluan rumah tangga, perlengkapan, dan keperluan data untuk mendukung kegiatan pembinaan. Bidang Office juga yang dipercaya mengelola rumah TPS / House of Petra Sinergi.",
           
                ],
                skillRequirements: [
                "Attention to Detail",
                "Accuracy and Precision",
                "Ability to Handle Routine Administrative Tasks"
                ],
            competencies: [
                "Systematic Thinking",
                "Office Management",
                "Logistics Management"
            ]
            },
            
            {
                name: "Evaluator",
                bgImage: "/main/img/TPS25/icon/bidang/eval.jpg",
                icon: "/main/img/TPS25/icon/eval.webp",
                descriptions: [
                    "Bidang yang membuat, mengumpulkan, membaca, dan menyusun laporan analisa pada fenomena-fenomena di Maba agar kita benar-benar memiliki tolak ukur dalam merancang pembinaan untuk mendukung proses maba."
                ],
                skillRequirements: [],
                competencies: []
            },
            {
                name: "Sekretariat",
                bgImage: "/main/img/TPS25/icon/bidang/sekret.png",
                icon: "/main/img/TPS25/icon/sekret.webp",
                descriptions: [
                    "Bidang Sekretariat adalah bidang yang mendukung kegiatan pembinaan melalui administrasi surat menyurat dan keperluan proposal, serta laporan pertanggungjawaban. Buat kamu yang menekuni bidang ini, this may be a challenging place to grow."
                ],
                skillRequirements: [],
                competencies: []
            }
        ];

        // Fungsi untuk merender HTML dari data
        function renderTeams() {
            const container = document.getElementById('team-container');
            let htmlContent = '';

            teamsData.forEach(team => {
                // 1. Generate paragraf deskripsi
                const descriptionsHtml = team.descriptions
                    ? team.descriptions.map((desc, index) => `<p class="${index === team.descriptions.length - 1 ? 'mb-6' : 'mb-4'}">${desc}</p>`).join('')
                    : '';

                // 2. Cek dan Generate blok Skill Requirement (Hanya tampil jika ada data)
                const skillsBlock = team.skillRequirements && team.skillRequirements.length > 0
                    ? `<h4 class="font-bold text-[#604F34] text-[18px] mb-2">Skill requirement</h4>
                    <ul class="list-disc pl-5 mb-6 space-y-1">
                        ${team.skillRequirements.map(skill => `<li>${skill}</li>`).join('')}
                    </ul>`
                    : ''; // Kosong jika tidak ada data

                // 3. Cek dan Generate blok Kompetensi (Hanya tampil jika ada data)
                const competenciesBlock = team.competencies && team.competencies.length > 0
                    ? `<h4 class="font-bold text-[#604F34] text-[18px] mb-2">Kompetensi yang diajarkan</h4>
                    <ul class="list-disc pl-5 space-y-1">
                        ${team.competencies.map(comp => `<li>${comp}</li>`).join('')}
                    </ul>`
                    : ''; // Kosong jika tidak ada data

                // Menggabungkan ke template utama
                htmlContent += `
                    <details class="bg-white rounded-xl shadow-md hover:shadow-lg transition-all duration-300 overflow-hidden relative group cursor-pointer [&_summary::-webkit-details-marker]:hidden">
                        <summary class="list-none outline-none block h-[300px]">
                            <img src="${team.bgImage}" alt="${team.name}" class="w-full h-[180px] object-cover">
                            <div class="p-4 pb-2 min-h-[84px] relative">
                                <div class="w-[87px] h-[87px] rounded-full absolute -top-8 right-5  overflow-hidden ">
                                    <img src="${team.icon}" alt="${team.name} Icon" class="w-full h-full object-cover">
                                </div>
                                <div class="text-[#F58220] font-bold text-[24px] w-5/8 leading-tight mb-2">${team.name}</div>
                                
                                <svg class="absolute right-6 -bottom-4 transform transition-transform duration-300 group-open:-rotate-90" width="30" height="29" viewBox="0 0 30 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M14.9998 15.9155L21.1871 9.93457L22.9548 11.6434L14.9998 19.3333L7.04492 11.6434L8.81268 9.93457L14.9998 15.9155Z" fill="#FF8B00"/>
                                </svg>
                            </div>
                        </summary>
                        
                        <div class="p-6 pt-2 text-[#70654B] text-[16px] leading-relaxed border-t border-gray-50 mt-2 flex flex-col h-full">
                            <div class="flex-grow">
                                ${descriptionsHtml}
                                ${skillsBlock}
                                ${competenciesBlock}
                            </div>
                            
                            
                        </div>
                    </details>
                `;
            });

            container.innerHTML = htmlContent;
        }

        // Panggil fungsi render saat halaman selesai dimuat
        document.addEventListener('DOMContentLoaded', renderTeams);
    </script>
    
    <?php include 'footer.php'; ?>