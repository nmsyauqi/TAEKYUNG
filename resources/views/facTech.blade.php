<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Facility Technology | PT. TAEKYUNG TECHNOLOGY</title>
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
            max-width: 720px;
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
            gap: 1rem;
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

        .facility-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.6rem;
            margin-bottom: 2.5rem;
        }

        .facility-card {
            background: #fff;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 14px 35px rgba(15, 23, 42, 0.06);
            border: 1px solid rgba(15, 23, 42, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .facility-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 38px rgba(15, 23, 42, 0.1);
        }

        .facility-card h3 {
            font-size: 1.3rem;
            margin-bottom: 0.8rem;
            color: #111;
        }

        .facility-card p,
        .facility-card li {
            color: #555;
            line-height: 1.85;
            font-size: 0.97rem;
        }

        .facility-card ul {
            list-style: disc inside;
            margin-top: 0.8rem;
        }

        .facility-card strong {
            color: #111;
        }

        .detail-list {
            display: grid;
            gap: 1.2rem;
            margin-top: 0.5rem;
        }

        .facility-preview {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .facility-preview img {
            width: 100%;
            border-radius: 18px;
            object-fit: cover;
            height: 260px;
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
                <li><a href="/company">Company</a></li>
                <li><a href="/facTech" class="active">Facility Technology</a></li>
                <li><a href="/products">Products</a></li>
                <li><a href="/news">News</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-content" data-aos="fade-up">
            <p class="eyebrow">Facility Technology</p>
            <h1>Manufacturing systems built for precision</h1>
            <p>
                Explore our production technology portfolio across injection molding, spray painting, assembly lines,
                maintenance workshops, and tooling equipment for seamless supply to global customers.
            </p>
            <a href="#facilities" class="btn-primary">Explore facilities</a>
        </div>
    </section>

    <main class="main-container">
        <section id="facilities" class="page-header" data-aos="fade-up">
            <span class="eyebrow">Technology</span>
            <h2 class="page-title">Advanced facility capability</h2>
            <p class="page-subtitle">
                Our facility technology lineup supports high-quality components with controlled processes, clean operation,
                and precision engineering from raw materials to finished assemblies.
            </p>
        </section>

        <section class="facility-grid" data-aos="fade-up" data-aos-delay="150">
            <article class="facility-card">
                <h3>Injection Machine</h3>
                <p>
                    High-performance injection molding capacity for plastic parts.
                </p>
                <ul>
                    <li>Wide range of injection machines</li>
                    <li>Repeatable mold cycles</li>
                    <li>Close process monitoring</li>
                </ul>
            </article>
            <article class="facility-card">
                <h3>Manual Spray Paint</h3>
                <p>
                    Flexible manual painting line for smaller runs and precision finishing.
                </p>
                <ul>
                    <li>Wiping & input area</li>
                    <li>Spray both stations</li>
                    <li>Flash conveyor and oven box</li>
                </ul>
            </article>
            <article class="facility-card">
                <h3>Auto Spray Paint</h3>
                <p>
                    Automated painting line designed for consistency and throughput.
                </p>
                <ul>
                    <li>Wiping & input area</li>
                    <li>Spray booth</li>
                    <li>Clean room and oven handling</li>
                </ul>
            </article>
            <article class="facility-card">
                <h3>Line Assembly</h3>
                <p>
                    End-to-end assembly lines for automotive and electronic parts.
                </p>
                <ul>
                    <li>Pad print, hot melt, and ultrasonic</li>
                    <li>Laser operations</li>
                    <li>Conveyor systems with 6 lines</li>
                </ul>
            </article>
            <article class="facility-card">
                <h3>Mold Maintenance</h3>
                <p>
                    Specialized tooling shop to keep molds and fixtures at peak performance.
                </p>
                <ul>
                    <li>EDM and milling machines</li>
                    <li>Grinding and welding capability</li>
                    <li>Argon welding and precision lathe work</li>
                </ul>
            </article>
            <article class="facility-card">
                <h3>Equipment Tools Parts</h3>
                <p>
                    Precision tooling for automotive component production.
                </p>
                <ul>
                    <li>CF console and cover assemblies</li>
                    <li>Seat hinge and rear cover panels</li>
                    <li>Quality part delivery for OEM partners</li>
                </ul>
            </article>
        </section>

        <section class="facility-preview" data-aos="fade-up" data-aos-delay="250">
            <img src="https://taekyung.co.id/img/facility/auto_spraypaint/spraybooth.png" alt="Auto Spray Paint" />
            <img src="https://taekyung.co.id/img/facility/manual_spray/oven2.png" alt="Manual Spray Paint" />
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
