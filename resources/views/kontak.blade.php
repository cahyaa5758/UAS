<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CDSid</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background: linear-gradient(135deg, #333 0%, #555 100%);
            color: #fff;
            padding: 1rem 0;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo {
            font-weight: 700;
            font-size: 1.5rem;
        }

        .logo .normal {
            color: #fff;
        }

        .logo .highlight {
            color: #ff6a00;
            /* text-shadow: 0 0 10px rgba(255, 106, 0, 0.5); */
        }

        nav {
            display: flex;
            gap: 2rem;
        }

        nav a {
            text-decoration: none;
            color: #fff;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 5px;
        }

        /* Highlight untuk link Beranda */
        nav a:nth-child(2) { 
            /* Hapus highlight Beranda di sini */
            color: #fff;
            background-color: transparent;
        }
        
        /* Highlight untuk link Kontak */
        nav a:nth-child(4) { 
            color: #ff6a00;
            background-color: rgba(255, 255, 255, 0.1);
        }

        nav a:hover {
            color: #ff6a00;
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }
                        /* STYLE KHUSUS ADMIN LINK */
        .admin-link {
            color: #ffc107 !important;
            font-weight: 700 !important;
        }


        .hero {
            background: linear-gradient(135deg, #ff6a00 0%, #ff8c00 100%);
            color: #fff;
            text-align: center;
            padding: 4rem 2rem;
            margin-bottom: 2rem;
        }

        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            animation: fadeInUp 1s ease;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            animation: fadeInUp 1s ease 0.2s both;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        main {
            flex: 1;
        }

        .produk-list {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .produk-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: all 0.3s ease;
            text-align: center;
            position: relative;
        }

        .produk-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .produk-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .produk-card:hover img {
            transform: scale(1.05);
        }

        .produk-card-content {
            padding: 1.5rem;
        }

        .produk-card h2 {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .produk-card p {
            font-size: 1.1rem;
            color: #ff6a00;
            font-weight: bold;
            margin-bottom: 1rem;
        }

        button {
            background: linear-gradient(135deg, #5cb85c 0%, #4caf50 100%);
            color: white;
            padding: 12px 24px;
            border: none;
            cursor: pointer;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(92, 184, 92, 0.4);
        }
        

        footer {
            background-color: #333;
            color: #fff;
            text-align: center;
            padding: 1.5rem;
            margin-top: 0rem;
        }

        footer p {
            font-size: 0.9rem;
        }

        /* --- STYLE BARU UNTUK KONTAK --- */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .label-kontak {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #333;
            font-size: 1rem;
        }

        .input-kontak {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .input-kontak:focus {
            outline: none;
            border-color: #ff6a00;
            box-shadow: 0 0 8px rgba(255, 106, 0, 0.2);
        }

        .kontak-form-card {
            /* Agar formulir kontak mengambil 2/3 lebar di desktop */
            grid-column: span 2; 
            text-align: left; /* Teks di dalam kartu formulir rata kiri */
        }
        
        .kontak-info p {
            font-weight: normal; /* Override bold style dari produk-card p */
            color: #333; 
            margin-bottom: 0.2rem;
        }
        
        .kontak-info .highlight-text {
            color: #ff6a00;
            font-weight: bold;
            font-size: 1.15rem;
            margin-top: 0.5rem;
            display: block;
        }

        /* Responsif */
        @media (max-width: 1024px) {
            /* Di tablet, kartu formulir kembali 1 kolom */
            .kontak-form-card {
                grid-column: span 1;
            }
        }
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 1rem;
            }

            nav {
                gap: 1rem;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .produk-list {
                grid-template-columns: 1fr;
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">
                <span class="normal">CAHYA</span><span class="highlight"> DIGITAL STORES</span>
            </div>
            <nav>
                <a href="{{ route('profile.settings') }}">Pengaturan Akun</a>
                <a href="{{ route('dashboard') }}">Beranda</a>
                <a href="{{ route('produk') }}">Produk</a>
                <a href="{{ route('kontak') }}">Kontak</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="produk-list">
            
            <div class="produk-card kontak-form-card">
                <div class="produk-card-content" style="text-align: left;">
                    <h2 style="font-size: 1.5rem; margin-bottom: 1rem; color: #ff6a00;">Kirim Pesan Langsung</h2>
                    
                    <form action="#" method="POST">
                        <div class="form-group">
                            <label for="nama" class="label-kontak">Nama Lengkap:</label>
                            <input type="text" id="nama" name="nama" required class="input-kontak">
                        </div>
                        
                        <div class="form-group">
                            <label for="email" class="label-kontak">Email:</label>
                            <input type="email" id="email" name="email" required class="input-kontak">
                        </div>
                        
                        <div class="form-group">
                            <label for="pesan" class="label-kontak">Pesan Anda:</label>
                            <textarea id="pesan" name="pesan" rows="4" required class="input-kontak"></textarea>
                        </div>

                        <button type="submit" style="margin-top: 1.5rem;">Kirim Pesan</button>
                    </form>
                </div>
            </div>

            <div class="produk-card">
                <div class="produk-card-content">
                    <h2 style="font-size: 1.5rem; margin-bottom: 0.5rem; color: #333;">Informasi Kontak</h2>
                    <div class="kontak-info" style="margin-bottom: 1.5rem;">
                        
                        <p style="font-weight: 600;">WhatsApp (Fast Respon)</p>
                        <span class="highlight-text">0823-2915-6371</span>
                        <a href="https://wa.me/6282329156371" target="_blank"
                           style="display: block; margin-top: 10px; font-size: 0.9rem; color: #4caf50; text-decoration: none;">(Klik untuk chat)</a>
                        
                        <hr style="margin: 1rem 0; border: 0; border-top: 1px solid #eee;">
                        
                        <p style="font-weight: 600;">Email Bisnis</p>
                        <span class="highlight-text" style="font-size: 1rem;">241221001@mhs.stiki.ac.id</span>
                        <a href="mailto:241221001@mhs.stiki.ac.id" 
                           style="display: block; margin-top: 5px; font-size: 0.9rem; color: #4caf50; text-decoration: none;">(Kirim Email)</a>
                    </div>
                    
                  
                </div>
            </div>
            
        </section>
    </main>
    <footer>
        <p>&copy; 2025 Cahya Digital Stores. Semua Hak Dilindungi.</p>
    </footer>
</body>
</html>
