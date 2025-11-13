<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CDSid</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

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

        /* --- PENTING: Highlight untuk link BERANDA --- */
        nav a:nth-child(2) { 
            color: #ff6a00;
            background-color: rgba(255, 255, 255, 0.1);
        }

        /* Pastikan link Kontak tidak ter-highlight (jika sebelumnya ter-highlight) */
        nav a:nth-child(4) { 
            color: #fff;
            background-color: transparent;
        }

        nav a:hover {
            color: #ff6a00;
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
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
            margin-top: 3rem;
        }

        footer p {
            font-size: 0.9rem;
        }
        
        /* --- STYLE BARU UNTUK BERANDA (Tentang Kami) --- */
        .tentang-kami-card {
            grid-column: span 3; /* Membuat kartu ini mengambil penuh 3 kolom di desktop */
            text-align: left;
            padding: 2.5rem;
        }
        .tentang-kami-card h2 {
            font-size: 1.8rem;
            color: #ff6a00;
            margin-bottom: 1rem;
        }
        .tentang-kami-card p {
            font-size: 1rem;
            color: #555;
            font-weight: normal; /* Override bold style */
            margin-bottom: 1rem;
        }
        .fitur-list {
            list-style: none;
            margin-top: 1.5rem;
            padding: 0;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        .fitur-list li {
            background-color: #f0f0f0;
            padding: 1rem;
            border-radius: 8px;
            font-weight: 600;
            color: #333;
            border-left: 5px solid #ff6a00;
        }
        
        /* --- [DIUBAH] STYLE BARU UNTUK SLIDER (Menggantikan .banner-image-container) --- */
        .banner-swiper {
            max-width: 1140px;
            margin: 0.5rem auto 0.5rem auto; /* Jaga margin atas & bawah */
            padding: 0 2rem; /* Jaga padding kiri & kanan */
            
            /* Penting untuk Swiper */
            overflow: hidden; 
            position: relative;
            
            /* Menjaga tampilan asli banner */
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .banner-swiper .swiper-slide img {
            width: 100%;
            height: 100%; /* Gunakan tinggi tetap, bukan max-height */
            object-fit: cover;  
        }
        
        /* Kustomisasi warna navigasi & paginasi Swiper */
        .banner-swiper .swiper-button-prev,
        .banner-swiper .swiper-button-next {
            color: #ff6a00; /* Warna oranye */
            --swiper-navigation-size: 30px; /* Opsional: perkecil panah */  
            --swiper-navigation-sides-offset: 3rem;    
            
        }
        .banner-swiper .swiper-pagination-bullet-active {
            background: #ff6a00; /* Warna oranye */
        }

        /* Responsif: Kurangi padding di perangkat kecil */
        @media (max-width: 768px) {
            .banner-swiper {
                padding: 0 1rem;
            }
            .banner-swiper .swiper-slide img {
                height: 150px; /* Perkecil tinggi slider di mobile */
            }
        }
        /* --- [AKHIR PERUBAHAN CSS] --- */
        
        /* Responsif */
        @media (max-width: 1024px) {
            .tentang-kami-card {
                grid-column: span 1; /* Di tablet/mobile, kembali 1 kolom */
                padding: 1.5rem;
            }
            .fitur-list {
                grid-template-columns: 1fr;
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
        <section class="banner-swiper swiper">
            <div class="swiper-wrapper">
                
                {{-- 
                  Ini adalah contoh slide statis.
                  Nanti, Anda bisa ganti bagian ini dengan looping dari database:
                  @foreach ($sliders as $slider)
                      <div class="swiper-slide">
                          <img src="{{ asset('storage/' . $slider->image) }}" alt="{{ $slider->title }}">
                      </div>
                  @endforeach
                --}}

                <div class="swiper-slide">
                    <img src="{{ asset('storage/banner.png') }}" alt="Banner Promo 1">
                </div>
                <div class="swiper-slide">
                    <img src="{{ asset('storage/banner2.png') }}" alt="Banner Promo 2">
                </div>
                <div class="swiper-slide">
                    <img src="{{ asset('storage/banner3.png') }}" alt="Banner Promo 3">
                </div>

            </div>
            
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>

            <div class="swiper-pagination"></div>
        </section>
        <section class="produk-list">
            {{-- Bagian <section class="produk-list"> yang kosong di atas banner sudah saya hapus --}}
            
            <div class="produk-card tentang-kami-card">
                <div class="produk-card-content" style="text-align: left;">
                    <h2>Tentang Cahya Digital Stores</h2>
                    <p>
                        Cahya Digital Stores didirikan dengan satu tujuan: menyediakan akses mudah ke produk digital berkualitas tinggi dengan harga yang paling terjangkau. Sejak tahun 2020, kami telah melayani ribuan pelanggan, membangun reputasi sebagai penyedia produk digital terpercaya, mulai dari akun streaming premium, lisensi software, hingga kelas online.
                    </p>
                    <p>
                        Kami percaya bahwa setiap orang berhak menikmati hiburan dan pendidikan digital terbaik tanpa harus merogoh kocek dalam-dalam. Setiap produk yang kami jual dijamin keaslian dan masa aktifnya. Kepuasan dan keamanan transaksi Anda adalah prioritas utama kami.
                    </p>

                    <h3 style="font-size: 1.5rem; color: #333; margin-top: 2rem; margin-bottom: 0.5rem;">Mengapa Memilih Kami?</h3>
                    <ul class="fitur-list">
                        <li>✅ Harga Paling Kompetitif</li>
                        <li>🔒 Garansi Penuh dan Layanan Pelanggan 24/7</li>
                        <li>⚡ Pengiriman Otomatis Cepat</li>
                        <li>💯 Kualitas Produk Dijamin 100% Asli</li>
                    </ul>
                    
                </div>
            </div>

            <div class="produk-card">
                <div class="produk-card-content">
                    <h2 style="color: #ff6a00;">Visi Kami</h2>
                    <p style="font-weight: normal; color: #555; margin-bottom: 0;">Menjadi platform digital store nomor 1 di Indonesia yang dikenal karena keandalan dan harga yang ramah di kantong.</p>
                </div>
            </div>

            <div class="produk-card">
                <div class="produk-card-content">
                    <h2 style="color: #ff6a00;">Misi Kami</h2>
                    <p style="font-weight: normal; color: #555; margin-bottom: 0;">Memberikan produk digital original, layanan purna jual yang cepat, dan terus memperluas katalog produk sesuai kebutuhan pasar.</p>
                </div>
            </div>

            <div class="produk-card">
                <div class="produk-card-content">
                    <h2 style="color: #ff6a00;">Jaminan</h2>
                    <p style="font-weight: normal; color: #555; margin-bottom: 0;">Kami memberikan <strong>Garansi 100% uang kembali</strong> jika produk yang Anda beli tidak sesuai atau mengalami masalah.</p>
                </div>
            </div>
            
        </section>
    </main>
    <footer>
        <p>&copy; 2025 Cahya Digital Stores.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
      const swiper = new Swiper('.banner-swiper', {
        // Opsi-opsi
        direction: 'horizontal',
        loop: true, // Membuat slider berputar
        autoplay: {
          delay: 3000, // Pindah slide setiap 3 detik
          disableOnInteraction: false,
        },

        // Paginasi (titik di bawah)
        pagination: {
          el: '.swiper-pagination',
          clickable: true, // Bisa diklik
        },

        // Navigasi (panah kiri/kanan)
        navigation: {
          nextEl: '.swiper-button-next',
          prevEl: '.swiper-button-prev',
        },
      });
    </script>
</body>
</html>