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