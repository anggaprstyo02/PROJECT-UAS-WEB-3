<?php
// Include koneksi database
include('config/koneksi.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Edukasi Interaktif</title>
    
    <!-- Font dari Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* Reset dan dasar */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: #fff;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }
        
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 80%, rgba(255, 255, 255, 0.05) 0%, transparent 20%),
                radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.05) 0%, transparent 20%),
                radial-gradient(circle at 40% 40%, rgba(255, 255, 255, 0.05) 0%, transparent 20%);
            z-index: -1;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px 0;
            position: relative;
            z-index: 100;
        }
        
        .logo h1 {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 28px;
            color: #fff;
        }
        
        .logo span {
            color: #4cff9e;
        }
        
        nav ul {
            display: flex;
            list-style: none;
            gap: 35px;
        }
        
        nav a {
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            padding: 8px 0;
            position: relative;
            transition: color 0.3s;
        }
        
        nav a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: #4cff9e;
            transition: width 0.3s;
        }
        
        nav a:hover {
            color: #4cff9e;
        }
        
        nav a:hover::after {
            width: 100%;
        }
        
        .auth-buttons {
            display: flex;
            gap: 15px;
        }
        
        .btn-login, .btn-register {
            padding: 10px 22px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .btn-login {
            color: #fff;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }
        
        .btn-login:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.5);
        }
        
        .btn-register {
            background-color: #4cff9e;
            color: #1a1a2e;
            border: 2px solid #4cff9e;
        }
        
        .btn-register:hover {
            background-color: #3ae085;
            border-color: #3ae085;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 255, 158, 0.3);
        }
        
        /* Hero Section */
        .hero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            padding: 60px 0 100px;
            position: relative;
        }
        
        .hero-content h1 {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 3.5rem;
            line-height: 1.2;
            margin-bottom: 20px;
            background: linear-gradient(to right, #fff, #c2fbd7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .subtitle {
            font-size: 1.4rem;
            margin-bottom: 40px;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.9);
            max-width: 90%;
        }
        
        .cta-section {
            margin-top: 50px;
        }
        
        .cta-button {
            display: inline-block;
            background: linear-gradient(90deg, #4cff9e, #3ae085);
            color: #1a1a2e;
            padding: 18px 45px;
            font-size: 1.2rem;
            font-weight: 700;
            text-decoration: none;
            border-radius: 60px;
            transition: all 0.3s;
            box-shadow: 0 10px 20px rgba(0, 200, 83, 0.2);
            margin-bottom: 40px;
        }
        
        .cta-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 200, 83, 0.3);
        }
        
        .features {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
        }
        
        .feature-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            background-color: rgba(255, 255, 255, 0.08);
            padding: 20px;
            border-radius: 20px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            width: 150px;
            transition: transform 0.3s;
        }
        
        .feature-item:hover {
            transform: translateY(-10px);
            background-color: rgba(255, 255, 255, 0.12);
        }
        
        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .feature-item p {
            font-weight: 600;
            text-align: center;
            font-size: 14px;
        }
        
        /* Hero Image */
        .hero-image {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 500px;
        }
        
        .device-mockup {
            width: 300px;
            height: 400px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 30px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            z-index: 2;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }
        
        .screen {
            width: 260px;
            height: 360px;
            background: linear-gradient(135deg, #1a2a6c, #2d4ba8);
            border-radius: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            padding: 30px;
        }
        
        .app-icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }
        
        .screen-content h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.8rem;
            margin-bottom: 10px;
            text-align: center;
        }
        
        .screen-content p {
            text-align: center;
            opacity: 0.8;
        }
        
        /* Floating Elements */
        .floating-element {
            position: absolute;
            font-size: 3rem;
            z-index: 1;
            animation: float 3s infinite ease-in-out;
        }
        
        .element1 {
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }
        
        .element2 {
            top: 20%;
            right: 15%;
            animation-delay: 0.5s;
        }
        
        .element3 {
            bottom: 15%;
            right: 25%;
            animation-delay: 1s;
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-20px);
            }
        }
        
        /* Info Section */
        .info-section {
            padding: 80px 0;
            text-align: center;
        }
        
        .info-section h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 2.5rem;
            margin-bottom: 60px;
            background: linear-gradient(to right, #fff, #a0e7ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
        }
        
        .info-card {
            background-color: rgba(255, 255, 255, 0.08);
            padding: 40px 30px;
            border-radius: 25px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: transform 0.3s, background-color 0.3s;
        }
        
        .info-card:hover {
            transform: translateY(-15px);
            background-color: rgba(255, 255, 255, 0.12);
        }
        
        .info-icon {
            font-size: 3.5rem;
            margin-bottom: 20px;
        }
        
        .info-card h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #fff;
        }
        
        .info-card p {
            line-height: 1.6;
            opacity: 0.9;
        }
        
        /* Footer */
        footer {
            text-align: center;
            padding: 30px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 30px;
            font-size: 14px;
            opacity: 0.8;
        }
        
        footer p {
            margin-bottom: 10px;
        }
        
        /* Responsif */
        @media (max-width: 992px) {
            .hero {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 40px;
            }
            
            .subtitle {
                max-width: 100%;
            }
            
            .features {
                justify-content: center;
            }
            
            .hero-image {
                height: 400px;
            }
        }
        
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 20px;
            }
            
            nav ul {
                gap: 20px;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .hero-content h1 {
                font-size: 2.8rem;
            }
            
            .subtitle {
                font-size: 1.2rem;
            }
            
            .device-mockup {
                width: 250px;
                height: 350px;
            }
            
            .screen {
                width: 220px;
                height: 310px;
            }
        }
        
        @media (max-width: 480px) {
            .hero-content h1 {
                font-size: 2.2rem;
            }
            
            .cta-button {
                padding: 15px 30px;
                font-size: 1rem;
            }
            
            .feature-item {
                width: 120px;
                padding: 15px;
            }
            
            .feature-icon {
                font-size: 2rem;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">
                <h1>TK<span>Al Haraki</span></h1>
            </div>
            <nav>
                <ul>
                    <li><a href="#home">Beranda</a></li>
                    <li><a href="#features">Fitur</a></li>
                    <li><a href="#games">Gim</a></li>
                    <li><a href="#modules">Modul</a></li>
                    <li><a href="#about">Tentang</a></li>
                </ul>
            </nav>
            <div class="auth-buttons">
                <a href="#" class="btn-login">Masuk</a>
                <a href="#" class="btn-register">Daftar</a>
            </div>
        </header>

        <main>
            <section class="hero">
                <div class="hero-content">
                    <h1>Aplikasi Edukasi Interaktif</h1>
                    <p class="subtitle">Kumpulan Permainan Edukasi, Pengenalan Angka, dan Virtual Lab</p>
                    
                    <div class="cta-section">
                        <a href="#" class="cta-button">Mainkan Sekarang</a>
                        <div class="features">
                            <div class="feature-item">
                                <div class="feature-icon">🎮</div>
                                <p>Permainan Edukasi</p>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">📚</div>
                                <p>Modul Interaktif</p>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">🔬</div>
                                <p>Pengenalan Angka & Virtual Lab</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="hero-image">
                    <div class="floating-element element1">🧠</div>
                    <div class="floating-element element2">⚡</div>
                    <div class="floating-element element3">🌟</div>
                    <div class="device-mockup">
                        <div class="screen">
                            <div class="screen-content">
                                <div class="app-icon">📱</div>
                                <h3>EduApp</h3>
                                <p>Belajar sambil bermain</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            
            <section class="info-section">
                <h2>Kenapa Memilih Platform Kami?</h2>
                <div class="info-grid">
                    <div class="info-card">
                        <div class="info-icon">🎯</div>
                        <h3>Interaktif & Menarik</h3>
                        <p>Materi pembelajaran disajikan secara interaktif dengan visual yang menarik.</p>
                    </div>
                    <div class="info-card">
                        <div class="info-icon">🚀</div>
                        <h3>Belajar Mandiri</h3>
                        <p>Platform dirancang untuk mendukung pembelajaran mandiri dengan pemantauan progres.</p>
                    </div>
                    <div class="info-card">
                        <div class="info-icon">🏆</div>
                        <h3>Sistem Gamifikasi</h3>
                        <p>Earn badges, points, and rewards as you complete learning modules and games.</p>
                    </div>
                </div>
            </section>
        </main>

        <footer>
            <p>&copy; 2023 Aplikasi Edukasi Interaktif. Semua hak dilindungi.</p>
            <p>Dikembangkan dengan ❤️ untuk pendidikan Indonesia</p>
        </footer>
    </div>

    <!-- JavaScript inline untuk interaksi -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Efek hover untuk tombol CTA
            const ctaButton = document.querySelector('.cta-button');
            if (ctaButton) {
                ctaButton.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                    this.style.boxShadow = '0 15px 30px rgba(0, 200, 83, 0.3)';
                });
                
                ctaButton.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = '0 10px 20px rgba(0, 200, 83, 0.2)';
                });
            }
            
            // Animasi elemen mengambang
            const floatingElements = document.querySelectorAll('.floating-element');
            floatingElements.forEach((element, index) => {
                // Setiap elemen memiliki animasi yang sedikit berbeda
                const duration = 3 + index * 0.5;
                element.style.animationDuration = `${duration}s`;
            });
            
            // Smooth scroll untuk navigasi
            document.querySelectorAll('nav a').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    if(targetId.startsWith('#')) {
                        const targetElement = document.querySelector(targetId);
                        if(targetElement) {
                            window.scrollTo({
                                top: targetElement.offsetTop - 80,
                                behavior: 'smooth'
                            });
                        }
                    }
                });
            });
            
            // Efek hover untuk kartu info
            const infoCards = document.querySelectorAll('.info-card');
            infoCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-15px)';
                    this.style.backgroundColor = 'rgba(255, 255, 255, 0.12)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.backgroundColor = 'rgba(255, 255, 255, 0.08)';
                });
            });
            
            // Efek hover untuk item fitur
            const featureItems = document.querySelectorAll('.feature-item');
            featureItems.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-10px)';
                    this.style.backgroundColor = 'rgba(255, 255, 255, 0.12)';
                });
                
                item.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.backgroundColor = 'rgba(255, 255, 255, 0.08)';
                });
            });
            
            // Tombol register hover effect
            const btnRegister = document.querySelector('.btn-register');
            if (btnRegister) {
                btnRegister.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                    this.style.boxShadow = '0 5px 15px rgba(76, 255, 158, 0.3)';
                });
                
                btnRegister.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'none';
                });
            }
        });
    </script>
</body>
</html>