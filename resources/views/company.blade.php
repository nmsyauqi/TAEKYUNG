<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Company | PT. TAEKYUNG TECHNOLOGY</title>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <style>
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

        .header {
            height: 80px;
            background: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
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

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 28px;
        }

        .nav-menu a {
            display: flex;
            align-items: center;
            padding: 5px;
            font-size: 16px;
            font-weight: 500;
            text-decoration: none;
            color: #333;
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

        .hamburger span:nth-child(1) { top: 0; }
        .hamburger span:nth-child(2) { top: 9px; }
        .hamburger span:nth-child(3) { top: 18px; }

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

        .hero {
            background:
                linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
                url('https://taekyung.co.id/img/home/pabrik.png') no-repeat center center;
            height: 80vh;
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
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: bold;
            margin-bottom: 15px;
        }

        .hero p {
            max-width: 760px;
            font-size: 1.1rem;
            margin-bottom: 25px;
            opacity: 0.95;
        }

        .btn-primary {
            background: #dc2626;
            color: white;
            padding: 14px 28px;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(220,38,38,0.25);
        }

        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 3rem 20px 4rem;
        }

        .page-header {
            margin-bottom: 3rem;
            display: grid;
            gap: 1.2rem;
        }

        .page-header .eyebrow {
            text-transform: uppercase;
            letter-spacing: 0.2em;
            color: #dc2626;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .page-header .page-title {
            font-size: clamp(2.6rem, 4vw, 3.8rem);
            font-weight: 800;
            color: #111;
            line-height: 1.05;
        }

        .page-header .page-subtitle {
            max-width: 720px;
            color: #555;
            font-size: 1rem;
        }

        .company-grid,
        .mission-grid,
        .executive-grid,
        .award-grid,
        .partner-grid {
            display: grid;
            gap: 1.6rem;
        }

        .company-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            margin-bottom: 2.5rem;
        }

        .mission-grid,
        .executive-grid,
        .award-grid {
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        }

        .card {
            background: #fff;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 14px 35px rgba(15, 23, 42, 0.06);
            border: 1px solid rgba(15, 23, 42, 0.05);
        }

        .card h3 {
            color: #111;
            font-size: 1.4rem;
            margin-bottom: 0.85rem;
        }

        .card p,
        .card li {
            color: #555;
            font-size: 0.98rem;
            line-height: 1.8;
        }

        .executive-card {
            text-align: center;
            padding: 1.8rem;
        }

        .executive-card img {
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            border-radius: 18px;
            margin-bottom: 1rem;
        }

        .executive-card h4 {
            font-size: 1.1rem;
            margin-bottom: 0.45rem;
        }

        .executive-card .role {
            color: #777;
            font-size: 0.95rem;
        }

        .award-grid .award-card {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .award-badge {
            width: fit-content;
            padding: 0.65rem 1rem;
            background: rgba(220,38,38,0.1);
            color: #b91c1c;
            font-weight: 700;
            border-radius: 999px;
        }

        .partner-grid {
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        }

        .partner-card {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 120px;
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 18px;
            background: #fff;
            padding: 1rem;
            font-weight: 600;
            color: #111;
        }

        .footer {
            background: #111;
            color: #ddd;
            padding: 3rem 20px 2rem;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr;
            gap: 2rem;
        }

        .footer-content h4 {
            color: #fff;
            margin-bottom: 1rem;
            font-size: 1rem;
        }

        .footer-content p,
        .footer-content a,
        .footer-content li {
            color: #ccc;
            font-size: 0.95rem;
            line-height: 1.8;
        }

        .footer-content a {
            text-decoration: none;
        }

        .footer-bottom {
            margin-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 1.5rem;
            color: #888;
            font-size: 0.9rem;
        }

        @media (max-width: 960px) {
            .company-grid {
                grid-template-columns: 1fr;
            }

            .footer-content {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .hero {
                height: 65vh;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <nav class="nav-container">
            <a href="/" class="nav-logo">
                <img src="https://taekyung.co.id/img/logopt-header.png" alt="Logo" />
            </a>
            <button class="hamburger" id="hamburger">
                <span></span><span></span><span></span>
            </button>
            <ul class="nav-menu" id="navMenu">
                <li><a href="/">Home</a></li>
                <li><a href="/company" class="active">Company</a></li>
                <li><a href="/facTech">Facility Technology</a></li>
                <li><a href="/products">Products</a></li>
                <li><a href="/news">News</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-content" data-aos="fade-up">
            <p class="eyebrow">Company</p>
            <h1>PT. TAEKYUNG TECHNOLOGY</h1>
            <p>
                A foreign investment manufacturing leader in Cikarang, Bekasi. We deliver automotive components,
                electronics assemblies, and advanced production services with the goal of sustainable global growth.
            </p>
            <a href="#profile" class="btn-primary">Learn more</a>
        </div>
    </section>

    <main class="main-container">
        <section id="profile" class="page-header" data-aos="fade-up">
            <span class="eyebrow">Company Profile</span>
            <h2 class="page-title">Trusted manufacturing partner since 2002</h2>
            <p class="page-subtitle">
                PT. Taekyung Technology operates on a 4,700 m² land site with 6,500 m² of factory space,
                combining precision, discipline, and long-term investment in people and processes.
            </p>
        </section>

        <section class="company-grid" data-aos="fade-up" data-aos-delay="150">
            <div class="card">
                <h3>About the Company</h3>
                <p>
                    Established in August 2002, PT. Taekyung Technology is a foreign investment company based in Cikarang,
                    Bekasi. Our team focuses on quality-driven manufacturing, international standards, and strong service for customers.
                </p>
            </div>
            <div class="card">
                <h3>Operational Strength</h3>
                <ul>
                    <li>4,700 m² land area with 6,500 m² building space</li>
                    <li>Focused on automotive, electronics, and tooling solutions</li>
                    <li>Stable revenue growth and continual production improvement</li>
                    <li>Customer-focused service backed by professional engineering</li>
                </ul>
            </div>
        </section>

        <section class="mission-grid" data-aos="fade-up" data-aos-delay="200">
            <div class="card">
                <h3>Our Vision</h3>
                <p>Develop and produce products that meet international standards while remaining safe, reliable, and environmentally friendly.</p>
            </div>
            <div class="card">
                <h3>Our Mission</h3>
                <ul>
                    <li>Integrate modern technology to improve efficiency and competitiveness.</li>
                    <li>Tailor service and solutions to customer needs professionally.</li>
                    <li>Strengthen employee competency through training and development.</li>
                    <li>Practice corporate social responsibility with local environmental care.</li>
                </ul>
            </div>
        </section>

        <section class="company-grid" data-aos="fade-up" data-aos-delay="250">
            <div class="card">
                <h3>Executive Leadership</h3>
                <p>
                    Our leadership team combines experienced management with disciplined operations,
                    ensuring quality and continuity across all production and partnership activities.
                </p>
            </div>
            <div class="executive-grid">
                <div class="executive-card card">
                    <img src="https://taekyung.co.id/img/company/executive/orang1.png" alt="President Director" />
                    <h4>Mr. Oh Kab Seok</h4>
                    <p class="role">President Director</p>
                </div>
                <div class="executive-card card">
                    <img src="https://taekyung.co.id/img/company/executive/orang2.png" alt="General Manager" />
                    <h4>Yudi A Syah</h4>
                    <p class="role">General Manager</p>
                </div>
                <div class="executive-card card">
                    <h4>Ade Supardi</h4>
                    <p class="role">President MBG</p>
                </div>
                <div class="executive-card card">
                    <h4>Imam Satriawan</h4>
                    <p class="role">PPIC Manager</p>
                </div>
            </div>
        </section>

        <section class="award-grid" data-aos="fade-up" data-aos-delay="300">
            <div class="award-card card">
                <span class="award-badge">Awards & Certifications</span>
                <h3>Penghargaan dan sertifikasi</h3>
                <p>
                    PT. Taekyung Technology is recognized for consistent manufacturing excellence, on-time delivery,
                    and compliance with international automotive quality standards.
                </p>
            </div>
            <div class="award-card card">
                <ul>
                    <li>International supplier performance</li>
                    <li>Quality management and safety certification</li>
                    <li>Continuous improvement through manufacturing innovation</li>
                </ul>
            </div>
        </section>

        <section class="partner-grid" data-aos="fade-up" data-aos-delay="350">
            <div class="partner-card">Astra Komponen Indonesia</div>
            <div class="partner-card">LG Innotek</div>
            <div class="partner-card">Panasonic</div>
            <div class="partner-card">Thailand Summit Plastech</div>
            <div class="partner-card">Mitsubishi Motors Krama Yudha</div>
        </section>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <div>
                <h4>PT. Taekyung Technology</h4>
                <p>Jl. Jababeka XVII B Blok U No.18C - 18D, Cikarang Bekasi 17831</p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="/">Home</a></li>
                    <li><a href="/company">Company</a></li>
                    <li><a href="/facTech">Facility Technology</a></li>
                    <li><a href="/products">Products</a></li>
                    <li><a href="/news">News</a></li>
                </ul>
            </div>
            <div>
                <h4>Contact</h4>
                <p><strong>P:</strong> 62-21 89836328-30 / 89836331</p>
                <p><strong>E:</strong> ariansyah_yd@taekyung.co.id</p>
            </div>
        </div>
        <div class="footer-bottom">&copy; 2025 PT. TAEKYUNG TECHNOLOGY. All rights reserved.</div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        const hamburger = document.getElementById('hamburger');
        const navMenu = document.getElementById('navMenu');

        hamburger.addEventListener('click', function () {
            navMenu.classList.toggle('show');
            hamburger.classList.toggle('active');
        });

        window.addEventListener('scroll', function () {
            document.querySelector('.header').classList.toggle('scrolled', window.scrollY > 10);
        });

        AOS.init({ duration: 900, once: true });
    </script>
</body>
</html>
