<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>NAVCOM ID – Navigation Communication Indonesia</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: white;
            color: #0A2647;
        }

        /* NAVBAR */
        header {
            background: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        nav a {
            margin-left: 25px;
            text-decoration: none;
            color: #0A2647;
            font-weight: 600;
        }
        nav a:hover {
            color: #1E40AF;
        }

        /* ✅ HERO DENGAN OVERLAY GELAP */
        .hero {
            position: relative;
            background: url('/img/hero.jpg') center/cover no-repeat;
            padding: 180px 40px;
            color: white;
        }

        .hero::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.55); /* ✅ overlay gelap supaya teks terlihat */
            backdrop-filter: blur(2px);
        }

        /* ✅ GLASS DI ATAS OVERLAY */
        .glass {
            position: relative;
            z-index: 2;
            background: rgba(255,255,255,0.10);
            padding: 30px 35px;
            max-width: 550px;
            border-radius: 18px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.25);
        }

        .glass h1 {
            margin: 0;
            font-size: 48px;
            font-weight: 700;
            color: white;
        }

        .glass p {
            font-size: 16px;
            margin-top: 15px;
            line-height: 1.6;
            color: #f2f2f2;
        }

        .section {
            padding: 60px 40px;
            max-width: 1200px;
            margin: auto;
        }
        .section h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 32px;
            color: #0A2647;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
        }

        .feature-box {
            background: #F8FAFC;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.10);
            transition: 0.25s;
        }

        .feature-box:hover {
            transform: translateY(-5px);
            box-shadow: 0px 8px 25px rgba(0,0,0,0.15);
        }

        /* ✅ HERO 2 */
        .hero2 {
            position: relative;
            background: url('/img/hero2.jpg') center/cover no-repeat;
            padding: 140px 40px;
            text-align: center;
            color: white;
            margin-top: 40px;
        }

        .hero2::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.45);
        }

        .hero2 h2, .hero2 p {
            position: relative;
            z-index: 2;
        }

        footer {
            background: #0A2647;
            color: white;
            padding: 25px;
            text-align: center;
            margin-top: 40px;
        }
        .footer-links a {
            margin: 0 10px;
            color: #93c5fd;
            text-decoration: none;
            font-weight: 600;
        }

        .footer-links a:hover {
            color: white;
        }

    </style>
</head>
<body>

<!-- ✅ NAVBAR -->
<header>
    <div style="font-size:24px;font-weight:700;">NAVCOM ID</div>
    <nav>
        <a href="/">Beranda</a>
        <a href="/tentang">Tentang</a>
        <a href="/layanan">Layanan</a>
        <a href="/produk">Produk</a>
        <a href="/galeri">Galeri</a>
        <a href="/kontak">Kontak</a>
    </nav>
</header>

<!-- ✅ HERO SECTION -->
<div class="hero">
    <div class="glass">
        <h1>Building High-Tech Connections</h1>
        <p>
            Solusi drone, IT networking, konstruksi, dan pemetaan modern untuk kebutuhan industri.
            NAVCOM ID hadir sebagai perusahaan teknologi terpercaya di Indonesia.
        </p>
    </div>
</div>

<!-- ✅ FITUR UTAMA -->
<div class="section">
    <h2>Layanan Unggulan Kami</h2>

    <div class="features">
        <div class="feature-box">
            <h3>Pemetaan Udara</h3>
            <p>Survey, LIDAR, mapping & inspeksi industri menggunakan drone.</p>
        </div>

        <div class="feature-box">
            <h3>IT Networking</h3>
            <p>Fiber Optic, CCTV, server, dan instalasi digital modern.</p>
        </div>

        <div class="feature-box">
            <h3>Konstruksi</h3>
            <p>Kontraktor interior, eksterior, dan infrastruktur profesional.</p>
        </div>
    </div>
</div>

<!-- ✅ HERO 2 -->
<div class="hero2">
    <h2>Professional Drone Technology</h2>
    <p>Mendukung berbagai sektor industri dengan UAV generasi terbaru.</p>
</div>

<!-- ✅ FOOTER -->
<footer>
    © {{ date('Y') }} PT. Navigation Communication Indonesia — NAVCOM ID
    <div class="footer-links">
        <a href="/admin/login">Login Admin</a>
        <a href="/karyawan/login">Login Karyawan</a>
    </div>
</footer>

</body>
</html>
