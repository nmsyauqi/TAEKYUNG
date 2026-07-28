<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>PT. TAEKYUNG TECHNOLOGY</title>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        /* Reset CSS */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f5f5f5;
            padding-top: 80px;
        }

        /* ================= HEADER ================= */
        .header {
            height: 80px;
            background: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            height: 100%;
        }

        .nav-logo img {
            height: 40px;
            width: auto;
        }

        /* ================= DESKTOP MENU ================= */
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 30px;
        }

        .nav-menu li {
            position: relative;
        }

        .nav-menu a {
            display: flex;
            align-items: center;
            padding: 5px;
            font-size: 18px;
            font-weight: 500;
            text-decoration: none;
            color: #333;
            cursor: pointer;
            position: relative;
            transition: color 0.3s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            color: #dc2626;
        }

        .nav-menu a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #dc2626;
            transition: width 0.3s;
        }

        .nav-menu a:hover::after,
        .nav-menu a.active::after {
            width: 100%;
        }

        /* ================= HAMBURGER MENU ================= */
        .hamburger {
            display: none;
            width: 30px;
            height: 22px;
            position: relative;
            border: none;
            background: none;
            cursor: pointer;
            z-index: 1100;
        }

        .hamburger span {
            position: absolute;
            height: 3px;
            width: 100%;
            background: #333;
            border-radius: 3px;
            left: 0;
            transition: all 0.3s ease;
        }

        .hamburger span:nth-child(1) {
            top: 0;
        }

        .hamburger span:nth-child(2) {
            top: 9px;
        }

        .hamburger span:nth-child(3) {
            top: 18px;
        }

        .hamburger.active span:nth-child(1) {
            transform: rotate(45deg);
            top: 9px;
        }

        .hamburger.active span:nth-child(2) {
            opacity: 0;
        }

        .hamburger.active span:nth-child(3) {
            transform: rotate(-45deg);
            top: 9px;
        }

        /* ================= MOBILE MENU ================= */
        @media (max-width: 768px) {
            .hamburger {
                display: block;
            }

            .nav-menu {
                flex-direction: column;
                position: fixed;
                top: 80px;
                right: -100%;
                width: 70%;
                height: 100vh;
                background: #fff;
                padding: 20px;
                gap: 10px;
                border-left: 1px solid #eee;
                transition: right 0.3s ease;
                overflow-y: auto;
            }

            .nav-menu.show {
                right: 0;
            }

            .nav-menu li {
                width: 100%;
            }

            .nav-menu a {
                width: 100%;
                padding: 15px 20px;
            }

            .nav-menu a::after {
                display: none;
            }
        }

        /* ================= HERO SECTION ================= */
        .hero {
            background:
                linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
                url('https://taekyung.co.id/img/home/pabrik.png') no-repeat center center;
            height: 90vh;
            display: flex;
            align-items: center;
            color: white;
            background-size: cover;
            background-position: center;
        }

        .hero-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: bold;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero p {
            font-size: 1.3rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .btn-primary {
            background: #D60F08;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background: #D60F08;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(229, 62, 62, 0.4);
        }

        /* ================= ABOUT SECTION ================= */
        .about {
            padding: 80px 0;
            background: #f8f9fa;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            text-align: center;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 30px;
            color: #D60F08;
        }

        .about-text {
            font-size: 1.1rem;
            line-height: 1.8;
            max-width: 800px;
            margin: 0 auto 40px;
            color: #555;
        }

        /* ================= PRODUCTS SECTION ================= */
        .products {
            padding: 80px 0;
            background: #D60F08;
            color: white;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }

        .product-card {
            position: relative;
            height: 280px;
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            text-decoration: none;
            color: white;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .image-wrapper {
            position: absolute;
            inset: 0;
            z-index: 0;
        }

        .image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            inset: 0;
            transition: opacity 0.5s ease;
        }

        .image-wrapper .img-default {
            opacity: 1;
        }

        .image-wrapper .img-hover {
            opacity: 0;
        }

        .product-card:hover .img-default {
            opacity: 0;
        }

        .product-card:hover .img-hover {
            opacity: 1;
        }

        .product-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.0);
            z-index: 1;
            transition: background 0.3s ease;
        }

        .product-card:hover::before {
            background: linear-gradient(to top, rgba(214,15,8,0.7), rgba(214,15,8,0) 60%), rgba(0,0,0,0.0);
        }

        .product-card h3 {
            position: relative;
            z-index: 2;
            font-size: 1rem;
            font-weight: bold;
            text-transform: uppercase;
            padding: 15px;
            text-align: center;
            transform: translateY(100%);
            opacity: 0;
            transition: transform 0.5s ease, opacity 0.5s ease;
        }

        .product-card:hover h3 {
            transform: translateY(0);
            opacity: 1;
        }

        .product-card:hover {
            transform: scale(1.03);
            box-shadow: 0 10px 20px rgba(0,0,0,0.4);
        }

        /* ================= PARTNERSHIP SECTION ================= */
        .partnership {
            padding: 80px 0;
            background: white;
        }

        .partners-slider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 40px;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .partner-logo {
            height: 60px;
            max-width: 150px;
            object-fit: contain;
            opacity: 0.7;
            transition: all 0.3s ease;
        }

        .partner-logo:hover {
            opacity: 1;
            transform: scale(1.05);
            filter: grayscale(0%);
        }

        /* ================= LOCATION SECTION ================= */
        .location {
            padding: 80px 0;
            background: #f8f9fa;
        }

        .map-responsive {
            position: relative;
            overflow: hidden;
            width: 100%;
            max-width: 1200px;
            margin: 40px auto 0;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        .map-responsive iframe {
            width: 100%;
            height: 450px;
            border: 0;
            border-radius: 10px;
        }

        /* ================= FOOTER ================= */
        .footer {
            background-color: #D60F08;
            color: white;
            padding: 0 0 5px;
            overflow: hidden;
            position: relative;
        }

        .footer-content {
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            position: relative;
            z-index: 2;
        }

        .logo-section {
            flex: 0 0 auto;
            min-width: 250px;
        }

        .logo-container {
            position: relative;
            width: 320px;
            height: 80px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .logo-background {
            position: absolute;
            bottom: 100px;
            top: 0;
            left: 40px;
            right: 40px;
            height: 100%;
            background: #ffffffff;
            border-radius: 0px 0px 12px 12px;
            z-index: 1;
        }

        .logo-background::before {
            content: '';
            position: absolute;
            top: 0;
            left: -50px;
            width: 50px;
            height: 30%;
            background: #D60F08;
            border-radius: 8px 12px 0px 0px;
            z-index: 1;
        }

        .red-accent-right {
            position: absolute;
            top: 0;
            right: -50px;
            width: 50px;
            height: 30%;
            background: #D60F08;
            border-radius: 12px 8px 0px 0px;
            z-index: 2;
        }

        .white-box-below {
            position: absolute;
            top: 0%;
            right: -50px;
            width: 50px;
            height: 30%;
            background: #FFFFFF;
            border-radius: 0px 0px 8px 8px;
            z-index: 1;
        }

        .white-box-left {
            position: absolute;
            top: 0%;
            left: -50px;
            width: 50px;
            height: 30%;
            background: #FFFFFF;
            border-radius: 0px 0px 0px 0px;
            z-index: 0;
        }

        .logo-content {
            position: relative;
            z-index: 3;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            padding: 0 20px;
        }

        .logo-text .main {
            font-size: 20px;
            font-weight: 900;
            letter-spacing: 1.5px;
            color: #2d3748;
            margin: 0;
        }

        .logo-text .sub {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 3px;
            color: #4a5568;
            text-transform: uppercase;
            margin: 2px 0 0 0;
        }

        .company-info {
            margin-top: 20px;
            margin-left: 30px;
            margin-right: 10px;
            padding: 15px;
            border-radius: 10px;
        }

        .company-info h4 {
            color: white;
            font-size: 16px;
            font-weight: bold;
            margin: 0 0 10px 0;
            letter-spacing: 0.5px;
        }

        .company-info p {
            color: rgba(255,255,255,0.9);
            font-size: 14px;
            line-height: 1.6;
            margin: 0;
        }

        .content-sections {
            flex: 1;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 30px;
            margin-top: 30px;
        }

        .footer-section {
            flex: 1;
            position: relative;
            transition: all 0.3s ease;
        }

        .footer-section:hover {
            transform: translateY(-3px);
        }

        .footer-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, rgba(255,255,255,0.8), transparent);
            transition: width 0.6s ease;
        }

        .footer-section:hover::before {
            width: 60px;
        }

        .footer-section h4 {
            font-size: 1rem;
            margin-bottom: 20px;
            font-weight: bold;
            position: relative;
            padding-left: 12px;
            color: white;
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-section ul li {
            margin-bottom: 8px;
            transform: translateX(0);
            transition: all 0.3s ease;
        }

        .footer-section ul li:hover {
            transform: translateX(8px);
        }

        .footer-section ul li a {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
            padding: 6px 10px;
            border-radius: 6px;
            position: relative;
            overflow: hidden;
            font-size: 14px;
        }

        .footer-section ul li a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            transition: left 0.5s ease;
        }

        .footer-section ul li a:hover {
            color: white;
            background: rgba(255,255,255,0.1);
            transform: scale(1.05);
        }

        .footer-section ul li a:hover::before {
            left: 100%;
        }

        .contact-info {
            background: rgba(255,255,255,0.1);
            padding: 20px;
            border-radius: 15px;
            border: 1px solid rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
        }

        .contact-info p {
            color: rgba(255,255,255,0.9);
            line-height: 1.6;
            margin: 10px 0;
            font-size: 14px;
        }

        .contact-info strong {
            color: white;
        }

        .social-icons {
            margin-top: 15px;
            display: flex;
            gap: 10px;
        }

        .social-icon {
            width: 35px;
            height: 35px;
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: bold;
            font-size: 25px;
        }

        .social-icon:hover {
            background: white;
            color: #D60F08;
            transform: translateY(-2px);
        }

        .footer-bottom {
            text-align: center;
            margin-top: 60px;
            padding: 30px 0 5px;
            border-top: 1px solid rgba(255,255,255,0.2);
            position: relative;
        }

        .footer-bottom::before {
            content: '';
            position: absolute;
            top: -1px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 2px;
            background: linear-gradient(90deg, transparent, white, transparent);
        }

        .footer-bottom p {
            font-size: 14px;
            font-weight: 500;
            margin: 0;
            opacity: 0.9;
            letter-spacing: 0.5px;
        }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 1024px) {
            .footer-content {
                flex-direction: column;
                gap: 40px;
            }

            .content-sections {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 25px;
            }
        }

        @media (max-width: 768px) {
            body {
                padding-top: 60px;
            }

            .hero {
                height: auto;
                padding: 150px 20px;
                text-align: center;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .hero p {
                font-size: 1rem;
                margin-bottom: 20px;
            }

            .btn-primary {
                padding: 10px 20px;
                font-size: 14px;
            }

            .products-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .product-card {
                height: 220px;
            }

            .product-card h3 {
                font-size: 0.95rem;
                padding: 10px;
            }

            .map-responsive iframe {
                height: 300px;
            }
        }

        @media (max-width: 600px) {
            .footer-content {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .content-sections {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 20px;
            }

            .footer-section ul li {
                text-align: center;
            }

            .social-icons {
                justify-content: center;
            }

            .company-info {
                margin-left: 0;
                margin-right: 0;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .hero h1 {
                font-size: 1.5rem;
            }

            .hero p {
                font-size: 0.9rem;
            }

            .btn-primary {
                font-size: 13px;
            }

            .product-card {
                height: 200px;
            }

            .map-responsive iframe {
                height: 250px;
            }

            .logo-container {
                width: 250px;
                height: 70px;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <nav class="nav-container">
            <a href="{{ url('/') }}" class="nav-logo">
                <img src="https://taekyung.co.id/img/logopt-header.png" alt="Logo" />
            </a>

            <button class="hamburger" id="hamburger" aria-label="Toggle navigation">
                <span></span><span></span><span></span>
            </button>

            <ul class="nav-menu" id="navMenu">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><a href="{{ url('/company') }}">Company</a></li>
                <li><a href="{{ url('/facility-technology') }}">Facility Technology</a></li>
                <li><a href="{{ url('/products') }}">Products</a></li>
                <li><a href="{{ url('/news') }}">News</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero" data-aos="fade-up" data-aos-duration="1000">
        <div class="hero-content">
            <h1 data-aos="fade-up" data-aos-delay="200">LET'S BE GLOBAL TOP 1 INJECTION COMPANY</h1>
        </div>
    </section>

    <section class="about" data-aos="fade-up" data-aos-duration="1000">
        <div class="container">
            <h2 class="section-title">About our Corporate</h2>
            <p class="about-text">
                PT. Taekyung Technology adalah perusahaan yang berkomitmen mencerminkan dedikasi dan kerja keras
                semua karyawan. Kami memastikan pertumbuhan berkelanjutan melalui produksi spare parts berkualitas tinggi
                untuk pengembangan masa depan Indonesia.
            </p>
            <a href="https://taekyung.co.id/profile" class="btn-primary" data-aos="zoom-in" data-aos-delay="200">READ MORE</a>
        </div>
    </section>

    <section class="products" data-aos="fade-up" data-aos-duration="1000">
        <div class="container">
            <h2 class="section-title" style="color: white;">Products Category</h2>
            <div class="products-grid">
                <a href="https://taekyung.co.id/p_electronics" class="product-card" data-aos="zoom-in" data-aos-delay="100">
                    <div class="image-wrapper">
                        <img src="https://taekyung.co.id/img/home/electronics_p.png" alt="Electronics" class="img-default">
                        <img src="https://taekyung.co.id/img/home/electronics_p-hover.png" alt="Electronics Hover" class="img-hover">
                    </div>
                    <h3>Electronic Parts</h3>
                </a>
                <a href="https://taekyung.co.id/p_2wheels" class="product-card" data-aos="zoom-in" data-aos-delay="200">
                    <div class="image-wrapper">
                        <img src="https://taekyung.co.id/img/home/motor.png" alt="2 Wheels" class="img-default">
                        <img src="https://taekyung.co.id/img/home/motor-hover.png" alt="2 Wheels Hover" class="img-hover">
                    </div>
                    <h3>Automatic Parts 2 Wheels</h3>
                </a>
                <a href="https://taekyung.co.id/p_4wheels" class="product-card" data-aos="zoom-in" data-aos-delay="300">
                    <div class="image-wrapper">
                        <img src="https://taekyung.co.id/img/home/car.png" alt="4 Wheels" class="img-default">
                        <img src="https://taekyung.co.id/img/home/car-hover.png" alt="4 Wheels Hover" class="img-hover">
                    </div>
                    <h3>Automatic Parts 4 Wheels</h3>
                </a>
            </div>
        </div>
    </section>

    <section class="partnership" data-aos="fade-up" data-aos-duration="1000">
        <div class="container">
            <h2 class="section-title">Partnership</h2>
            <div class="partners-slider">
                <a href="https://aspaki.or.id"><img src="https://taekyung.co.id/img/company/partnership/aski.png" alt="aski" class="partner-logo" data-aos="fade-right" data-aos-delay="100"></a>
                <a href="https://thaisummit.co.id/"><img src="https://taekyung.co.id/img/company/partnership/pt.png" alt="PT Indonesia Thai Summit" class="partner-logo" data-aos="fade-right" data-aos-delay="200"></a>
                <a href="https://www.tsmu.co.id/"><img src="https://taekyung.co.id/img/company/partnership/tsc.png" alt="PT Takagi Sari Multi Utama" class="partner-logo" data-aos="fade-right" data-aos-delay="300"></a>
                <a href="https://www.dwa.co.id/"><img src="https://taekyung.co.id/img/company/partnership/dwa.png" alt="PT Dasa Windu Agung" class="partner-logo" data-aos="fade-right" data-aos-delay="400"></a>
                <a href="https://www.lg.com/id"><img src="https://taekyung.co.id/img/company/partnership/lg.png" alt="Lg Inotec" class="partner-logo" data-aos="fade-right" data-aos-delay="500"></a>
                <a href="https://www.panasonic.com/id"><img src="https://taekyung.co.id/img/company/partnership/panasonic.png" alt="panasonic" class="partner-logo" data-aos="fade-right" data-aos-delay="600"></a>
            </div>
        </div>
    </section>

    <section class="location" data-aos="fade-up" data-aos-duration="1000">
        <div class="container">
            <h2 class="section-title">Location</h2>
            <div class="map-responsive">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.9667606166736!2d107.13767307475099!3d-6.268101993720607!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6985227917c77d%3A0x28ec82dd7cb8bad4!2sPT.%20Taekyung%20Technology!5e0!3m2!1sid!2sid!4v1754412172320!5m2!1sid!2sid"
                    allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="footer-content">
            <div class="logo-section">
                <div class="logo-container">
                    <div class="logo-background">
                        <div class="red-accent-right"></div>
                        <div class="white-box-below"></div>
                        <div class="white-box-left"></div>
                    </div>
                    <div class="logo-content">
                        <div class="logo-text">
                            <img src="https://taekyung.co.id/img/logopt-footer.png" alt="Logo" style="width: 100%" />
                        </div>
                    </div>
                </div>
                <div class="company-info">
                    <h4>PT. Taekyung Technology</h4>
                    <p>Jl. Jababeka XVII B Blok U<br>No.18C - 18D Cikarang Bekasi 17831</p>
                </div>
            </div>
            <div class="content-sections">
                <div class="footer-section">
                    <h4>Company</h4>
                    <ul>
                        <li><a href="https://taekyung.co.id/profile">Company Profile</a></li>
                        <li><a href="https://taekyung.co.id/visionMission">Vision & Mission</a></li>
                        <li><a href="https://taekyung.co.id/executives">Company Executives</a></li>
                        <li><a href="https://taekyung.co.id/awards">Awards</a></li>
                        <li><a href="https://taekyung.co.id/partnership">Partnership</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Facility Technology</h4>
                    <ul>
                        <li><a href="https://taekyung.co.id/inject_machine">Inject Machine</a></li>
                        <li><a href="https://taekyung.co.id/manual_spraypaint">Manual Spray Painting</a></li>
                        <li><a href="https://taekyung.co.id/auto_spraypaint">Auto Spray Painting</a></li>
                        <li><a href="https://taekyung.co.id/line_assembly">Line Assembly</a></li>
                        <li><a href="https://taekyung.co.id/mold_maintenance">Mold Maintenance</a></li>
                        <li><a href="https://taekyung.co.id/equipment_tools">Equipment Tools Parts</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Products</h4>
                    <ul>
                        <li><a href="https://taekyung.co.id/p_4wheels">Automatic Parts 4 Wheels</a></li>
                        <li><a href="https://taekyung.co.id/p_2wheels">Automatic Parts 2 Wheels</a></li>
                        <li><a href="https://taekyung.co.id/p_electronics">Electronic Parts</a></li>
                    </ul>
                </div>
            </div>
            <div class="contact-section">
                <div class="footer-section">
                    <h4>Contacts</h4>
                    <div class="contact-info">
                        <p><strong>P:</strong> 62-21 89836328-30 / 89836331</p>
                        <p><strong>E:</strong> ariansyah_yd@taekyung.co.id</p>
                        <div class="social-icons">
                            <a href="https://www.instagram.com/" class="social-icon" target="_blank" rel="noreferrer noopener">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                            <a href="https://www.linkedin.com/" class="social-icon" target="_blank" rel="noreferrer noopener">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 PT. TAEKYUNG TECHNOLOGY</p>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        const hamburger = document.getElementById('hamburger');
        const navMenu = document.getElementById('navMenu');

        hamburger.addEventListener('click', function() {
            this.classList.toggle('active');
            navMenu.classList.toggle('show');
        });

        AOS.init({
            once: true,
            offset: 100,
        });
    </script>
</body>
</html>
