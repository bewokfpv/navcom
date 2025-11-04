<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kontak – NAVCOM ID</title>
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

        /* HEADER */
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

        /* MAIN CONTENT */
        .section {
            padding: 60px 40px;
            max-width: 1100px;
            margin: auto;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 40px;
        }

        /* INFO BOX */
        .contact-info {
            background: #F8FAFC;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.08);
        }
        .contact-info h3 {
            margin-top: 0;
            font-size: 22px;
        }
        .contact-info p {
            font-size: 15px;
            line-height: 1.7;
            color: #475569;
        }

        /* FORM */
        form {
            background: #F8FAFC;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.08);
        }
        label {
            margin-bottom: 5px;
            font-weight: 600;
            display: block;
        }
        input, textarea {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            margin-bottom: 15px;
            font-size: 15px;
        }
        textarea {
            height: 150px;
        }
        button {
            background: #0A2647;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }
        button:hover {
            background: #1E40AF;
        }

        /* FOOTER */
        footer {
            background: #0A2647;
            color: white;
            text-align: center;
            padding: 25px;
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
    <h1>Hubungi Kami</h1>
</div>

<!-- ✅ CONTACT CONTENT -->
<div class="section">

    <div class="contact-grid">

        <!-- ✅ INFORMASI KONTAK -->
        <div class="contact-info">
            <h3>Informasi Kontak</h3>

            <p>
                📍 <strong>PT. Navigation Communication Indonesia</strong><br>
                Bogor, Jawa Barat
            </p>

            <p>
                📧 Email: <strong>navcom.id@gmail.com</strong><br>
                📱 WhatsApp: <strong>0812-xxxx-xxxx</strong><br>
                🌐 Website: <strong>www.navcom.id</strong>
            </p>

            <p>
                Silakan hubungi kami untuk kebutuhan Drone, Mapping, IT Networking,
                Konstruksi, dan solusi teknologi lainnya.
            </p>
        </div>

        <!-- ✅ FORM KONTAK -->
        <form>
            <h3 style="margin-top:0;">Kirim Pesan</h3>

            <label>Nama Lengkap</label>
            <input type="text" placeholder="Nama Anda">

            <label>Email</label>
            <input type="email" placeholder="Email aktif">

            <label>Pesan</label>
            <textarea placeholder="Tulis pesan Anda disini..."></textarea>

            <button type="submit">Kirim Pesan</button>
        </form>

    </div>
</div>

<!-- ✅ FOOTER -->
<footer>
    © {{ date('Y') }} PT. Navigation Communication Indonesia — NAVCOM ID
</footer>

</body>
</html>
