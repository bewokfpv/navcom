<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Layanan – NAVCOM ID</title>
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

        /* HEADER BANNER */
        .page-header {
            background: #0A2647;
            color: white;
            text-align: center;
            padding: 80px 40px;
        }

        .page-header h1 {
            margin: 0;
            font-size: 42px;
        }

        /* CONTENT */
        .section {
            padding: 60px 40px;
            max-width: 1200px;
            margin: auto;
        }
        .section h2 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 30px;
        }

        /* SERVICE CARDS */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
        }

        .service-card {
            background: #F8FAFC;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.08);
            transition: 0.25s;
        }
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 8px 20px rgba(0,0,0,0.15);
        }

        .service-card h3 {
            margin-top: 0;
            font-size: 20px;
            color: #0A2647;
        }

        .service-card p {
            font-size: 15px;
            line-height: 1.6;
            color: #475569;
        }

        /* FOOTER */
        footer {
            background: #0A2647;
            color: white;
            padding: 25px;
            text-align: center;
            margin-top: 40px;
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

<!-- ✅ HEADER -->
<div class="page-header">
    <h1>Layanan Kami</h1>
</div>

<!-- ✅ MAIN CONTENT -->
<div class="section">
    <h2>Solusi Profesional NAVCOM ID</h2>

    <div class="services-grid">

        <div class="service-card">
            <h3>Aerial Mapping & Survey</h3>
            <p>
                Layanan pemetaan udara menggunakan drone berteknologi tinggi untuk kebutuhan pemetaan,
                perencanaan proyek, pertanian, dan industri berat.
            </p>
        </div>

        <div class="service-card">
            <h3>LiDAR & Thermal Mapping</h3>
            <p>
                Pemetaan 3D, analisis panas, GIS, dan inspeksi infrastruktur dengan sensor LiDAR + kamera thermal.
            </p>
        </div>

        <div class="service-card">
            <h3>Inspection & Surveillance</h3>
            <p>
                Inspeksi tower listrik, PLTS, pabrik, jembatan, gedung, serta monitoring keamanan berbasis drone.
            </p>
        </div>

        <div class="service-card">
            <h3>Forestry & Batimetri</h3>
            <p>
                Pemetaan vegetasi, pengukuran area kehutanan, serta pemetaan perairan dangkal.
            </p>
        </div>

        <div class="service-card">
            <h3>Industrial UAV Solutions</h3>
            <p>
                Solusi UAV untuk sektor industri: oil & gas, manufaktur, konstruksi, dan pertambangan.
            </p>
        </div>

        <div class="service-card">
            <h3>IT Networking & Fiber Optic</h3>
            <p>
                Instalasi jaringan LAN/WAN, Fiber Optic, server, CCTV, dan infrastruktur teknologi digital.
            </p>
        </div>

        <div class="service-card">
            <h3>Interior & Exterior Design</h3>
            <p>
                Jasa desain dan pengerjaan interior & eksterior untuk kantor, rumah, dan bangunan komersial.
            </p>
        </div>

        <div class="service-card">
            <h3>Konstruksi & Kontraktor</h3>
            <p>
                Pembangunan infrastruktur, renovasi, dan pengerjaan proyek konstruksi berskala besar maupun kecil.
            </p>
        </div>

    </div>
</div>

<!-- ✅ FOOTER -->
<footer>
    © {{ date('Y') }} PT. Navigation Communication Indonesia — NAVCOM ID
</footer>

</body>
</html>
