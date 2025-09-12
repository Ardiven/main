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
<section id="hero_old" class="w-full max-h-[960px] relative overflow-hidden pt-12 pb-6 hero-skew max-w[1129px]">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap">
            <div class="lg:w-1/2 w-full ml-33 mt-34 lg:flex lg:flex-col px-8">
                <h1 class="text-5xl lg:text-4xl font-medium leading-tight text-[#6E5A30] font-special mb-4">Hi We Are <span class="font-bold">Tim Petra Sinergi!</span></h1>
                <h2 class="text-[#6E5A30] mb-12 font-medium text-lg">Program pembinaan mahasiswa UK Petra dengan visi mengajak mahasiswa baru mulai memikirk an hidup yang berhasil dan bermakna</h2>
                <a href="https://instagram.com/timpetrasinergi" class="border border-[#FF8B00] text-[#6E5A30] px-4 py-1 rounded-full flex flex-row items-center max-w-fit">More About Us
                    <svg  xmlns="http://www.w3.org/2000/svg" width="30" height="30"  
                        fill="currentColor" viewBox="0 0 24 24" >
                        <!--Boxicons v3.0 https://boxicons.com | License  https://docs.boxicons.com/free-->
                        <path d="M6 13h8.09l-3.3 3.29 1.42 1.42 5.7-5.71-5.7-5.71-1.42 1.42 3.3 3.29H6z"></path>
                    </svg></a>
            </div>
            <div class="lg:w-5/14 w-full lg:flex lg:flex-col lg:items-stretch order-1 lg:order-2">
                <img src="assets/img/tps.png" class="w-full h-auto" alt="">
            </div>
        </div>
    </div>
</section>