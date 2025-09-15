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

