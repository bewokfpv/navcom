<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tentang Kami – NAVCOM ID</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #ffffff;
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

        .page-header {
            background: #0A2647;
            color: white;
            text-align: center;
            padding: 80px 40px;
        }

        .section {
            padding: 60px 40px;
            max-width: 1000px;
            margin: auto;
        }

        .glass-wrapper {
            background: #0A2647;
            padding: 60px 40px;
        }

        .visi-misi {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }

        .glass-card {
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.18);
            backdrop-filter: blur(12px);
            padding: 25px;
            border-radius: 15px;
            color: white;
        }

        footer {
            background: #0A2647;
            color: white;
            text-align: center;
            padding: 25px;
        }
    </style>
</head>
<body>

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

<div class="page-header">
    <h1>Tentang Kami</h1>
</div>

<div class="section">
    <h2>Profil Perusahaan</h2>
    <p>
        PT. Navigation Communication Indonesia (NAVCOM ID) adalah perusahaan yang bergerak 
        di bidang teknologi drone, IT networking, konstruksi, dan solusi digital modern.
    </p>
</div>

<div class="section">
    <h2>Sejarah</h2>
    <p>
        Berawal dari tim teknisi muda yang berpengalaman, NAVCOM ID berkembang menjadi perusahaan 
        profesional yang menangani pemetaan udara, inspeksi, konstruksi, hingga pengadaan UAV industri.
    </p>
</div>

<div class="glass-wrapper">
    <h2 style="text-align:center;color:white;">Visi & Misi</h2>

    <div class="visi-misi">
        <div class="glass-card">
            <h3>Visi</h3>
            <p>
                Menjadi penyedia solusi teknologi dan kontraktor terpercaya di Indonesia.
            </p>
        </div>

        <div class="glass-card">
            <h3>Misi</h3>
            <p>
                • Menghadirkan teknologi UAV modern.<br><br>
                • Memberikan layanan cepat dan profesional.<br><br>
                • Mendukung transformasi digital nasional.<br><br>
                • Meningkatkan kualitas SDM dan pelayanan.
            </p>
        </div>
    </div>
</div>

<footer>
    © {{ date('Y') }} PT. Navigation Communication Indonesia — NAVCOM ID
</footer>

</body>
</html>
