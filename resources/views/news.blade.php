<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>News | PT. TAEKYUNG TECHNOLOGY</title>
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

        /* ================= PAGE CONTENT ================= */
        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 20px 4rem;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 3rem;
            font-weight: bold;
            color: #222;
        }

        .news-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
        }

        .news-card {
            background: #fff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            display: flex;
            flex-direction: column;
        }

        .news-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .news-image {
            width: 100%;
            height: 220px;
            overflow: hidden;
            border-bottom: 4px solid #eee;
        }

        .news-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
        }

        .news-content {
            padding: 1.2rem;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .news-date {
            color: #777;
            font-size: 0.85rem;
            margin-bottom: 0.6rem;
        }

        .news-title {
            font-size: 1.05rem;
            font-weight: bold;
            color: #333;
            line-height: 1.4;
            transition: color 0.3s;
            margin-bottom: 1rem;
        }

        .news-title:hover {
            color: #D60F08;
            cursor: pointer;
        }

        .read-more {
            display: inline-block;
            padding: 0.5rem 1.1rem;
            background: #D60F08;
            color: #fff;
            border-radius: 30px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.3s, transform 0.2s;
            align-self: flex-start;
        }

        .read-more:hover {
            background: #b80c06;
            transform: translateY(-2px);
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

        .contact-section {
            flex: 0 0 auto;
            min-width: 250px;
            margin-top: 30px;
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

        @media (max-width: 1200px) {
            .news-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 900px) {
            .news-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .news-grid {
                grid-template-columns: 1fr;
            }

            .footer-content {
                flex-direction: column;
                gap: 40px;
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
            .page-title {
                font-size: 2.2rem;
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
                <li><a href="https://taekyung.co.id/company.profile.html">Company</a></li>
                <li><a href="https://taekyung.co.id/inject_machine">Facility Technology</a></li>
                <li><a href="https://taekyung.co.id/p_4wheels">Products</a></li>
                <li><a href="{{ url('/news') }}">News</a></li>
            </ul>
        </nav>
    </header>

    <main class="main-container">
        <div class="page-header" data-aos="fade-down">
            <h1 class="page-title">News</h1>
        </div>

        <div class="news-grid">
            <article class="news-card" data-aos="fade-up" data-aos-delay="100">
                <div class="news-image">
                    <img src="https://taekyung.co.id/img/news/news1.png" alt="Award Ceremony">
                </div>
                <div class="news-content">
                    <div>
                        <div class="news-date">Bekasi, 26 Maret 2025</div>
                        <a href="https://taekyung.co.id/news_detail" style="text-decoration: none;"><h2 class="news-title">INTEGRATED MANAGEMENT SYSTEM POLICY</h2></a>
                    </div>
                    <a href="https://taekyung.co.id/news_detail" class="read-more">Read MoreDS</a>
                </div>
            </article>
        </div>
    </main>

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
            duration: 800,
            once: true,
        });
    </script>
</body>
</html>
