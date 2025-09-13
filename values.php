<?php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Values</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: white;
            min-height: 100vh;
            padding: 50px 20px;
        }
        
        .container {
            max-width: 1600px;
            margin: 0 auto;
        }
        
        .values-title {
            text-align: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 36px;
            line-height: 100%;
            color: #6E5A30;
            margin-bottom: 60px;
            margin-top: 60px;
        }
        
        .values-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 30px;
            align-items: start;
        }
        
        .value-card {
            background: white;
            padding: 25px;
            border-radius: 24px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
            height: 500px;
            display: flex;
            flex-direction: column;
            margin-bottom: 60px;
        }
        
        .value-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 32px rgba(0,0,0,0.12);
        }
        
        .value-number {
            position: absolute;
            top: 20px;
            left: 25px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: #6E5A30;
            z-index: 1;
        }
        
        .value-icon {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 40px 20px 20px;
            position: relative;
            z-index: 2;
        }
        
        .value-icon img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        
        .value-text {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.85rem;
            font-weight: 400;
            line-height: 1.4;
            color: #333;
            text-align: left;
            position: relative;
            z-index: 2;
            height: 200px;
            margin-top: 0; 
            padding-top: 10px;
            flex-shrink: 0; 
        }
        
        /* Responsive untuk tablet */
        @media (max-width: 1200px) {
            .values-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 25px;
            }
            
            .value-card {
                height: 320px;
                padding: 20px;
            }
            
            .value-number {
                font-size: 2rem;
                top: 15px;
                left: 20px;
            }
        }
        
        /* Responsive untuk mobile */
        @media (max-width: 768px) {
            .values-title {
                font-size: 28px;
                margin-bottom: 40px;
            }
            
            .values-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }
            
            .value-card {
                height: 280px;
                padding: 18px;
            }
            
            .value-number {
                font-size: 1.8rem;
                top: 12px;
                left: 15px;
            }
            
            .value-text {
                font-size: 0.8rem;
            }
        }
        
        @media (max-width: 480px) {
            .values-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .value-card {
                height: 620px;
                padding: 20px;
            }
            
            .value-icon {
                height: 200px;
                margin: 35px 15px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="values-section">
        <div class="container">
            <h1 class="values-title">Our Values</h1>
            
            <div class="values-grid">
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
    </div>
</body>
</html>