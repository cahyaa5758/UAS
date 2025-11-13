<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CDSid - Produk</title>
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
            gap: 1.5rem;
        }

        nav a {
            text-decoration: none;
            color: #fff;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 5px;
        }

        /* Menandai link Produk sebagai aktif */
        nav a[href="{{ route('produk') }}"] { 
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
            padding: 5rem 2rem;
            margin-bottom: 3rem;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            animation: fadeInUp 1s ease;
        }
        
        .hero .cta-button {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            padding: 15px 30px;
            border: none;
            cursor: pointer;
            border-radius: 30px;
            font-size: 1.1rem;
            font-weight: 700;
            display: inline-block;
            text-decoration: none;
            margin-top: 1rem;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
            transition: all 0.3s ease;
        }
        
        .hero .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 123, 255, 0.4);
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
            max-width: 1050px;
            margin: 3rem auto 0;
            padding: 0 2rem 2rem;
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
        
        .produk-card.hidden {
            display: none; 
        }

        .produk-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .produk-card img {
            width: 100%;
            height: 200px;
            object-fit: contain;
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

        .produk-card .product-description {
            font-size: 0.95rem;
            color: #666;
            margin-bottom: 0.75rem;
            font-weight: normal;
        }

        .produk-card p {
            font-size: 1.1rem;
            color: #ff6a00;
            font-weight: bold;
            margin-bottom: 1.5rem;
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
        
        .search-box {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .search-box input[type="text"] {
            padding: 8px 15px;
            border: none;
            border-radius: 20px;
            font-size: 1rem;
            width: 180px;
            transition: width 0.3s ease, background-color 0.3s ease;
            background-color: rgba(255, 255, 255, 0.9);
            color: #333;
        }

        .search-box input[type="text"]:focus {
            width: 220px;
            outline: none;
            box-shadow: 0 0 5px rgba(255, 106, 0, 0.5);
        }

        .search-button {
            background: linear-gradient(135deg, #ff6a00 0%, #ff8c00 100%);
            color: white;
            padding: 8px 12px;
            border: none;
            cursor: pointer;
            border-radius: 20px;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s ease;
            width: auto;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        .search-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(255, 106, 0, 0.4);
        }
        
        /* Modal Styles */
        .modal-overlay {
            display: none; 
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            z-index: 1001;
            justify-content: center;
            align-items: center;
            padding: 1rem;
        }

        .modal-content {
            background: #fff;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            position: relative;
            width: 100%;
            max-width: 500px;
            animation: modalFadeIn 0.3s ease-out;
        }
        
        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(-30px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .modal-close {
            position: absolute;
            top: 10px;
            right: 20px;
            font-size: 2.5rem;
            color: #aaa;
            cursor: pointer;
            line-height: 1;
            transition: color 0.3s ease;
        }

        .modal-close:hover {
            color: #333;
        }

        .modal-content h2 {
            text-align: center;
            margin-bottom: 1.5rem;
            color: #333;
        }
        
        #modalProductDetails {
            background-color: #f9f9f9;
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        
        #modalProductName {
            font-size: 1.3rem;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        #modalProductPrice {
            font-size: 1.2rem;
            color: #ff6a00;
            font-weight: bold;
            margin: 0;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #555;
        }

        .form-group input[type="tel"],
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            box-sizing: border-box;
        }
        
        .form-group input[type="tel"]:focus,
        .form-group select:focus {
            outline: none;
            border-color: #ff6a00;
            box-shadow: 0 0 5px rgba(255, 106, 0, 0.3);
        }

        .modal-confirm-button {
            background: linear-gradient(135deg, #5cb85c 0%, #4caf50 100%);
            color: white;
            padding: 15px 30px;
            border: none;
            cursor: pointer;
            border-radius: 30px;
            font-size: 1.1rem;
            font-weight: 700;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(92, 184, 92, 0.4);
            margin-top: 1rem; 
        }

        .modal-confirm-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(92, 184, 92, 0.4);
        }

        /* Responsif */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 1rem;
            }

            nav {
                gap: 1rem;
            }
            
            .search-box {
                width: 90%;
                justify-content: center;
            }

            .search-box input[type="text"] {
                width: 70%;
                max-width: 250px;
            }
            
            .search-box input[type="text"]:focus {
                width: 75%;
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
            @auth
                <a href="{{ route('profile.settings') }}">Pengaturan Akun</a>
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="admin-link">
                        Admin
                    </a>
                @endif
            @endauth

            <a href="{{ route('dashboard') }}">Beranda</a>
            <a href="{{ route('produk') }}">Produk</a>
            <a href="{{ route('kontak') }}">Kontak</a>
        </nav>

        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Cari Produk..."> 
            <button class="search-button" aria-label="Cari">🔍</button>
        </div>
    </div>
</header>

<main>
    
    <section class="produk-list" id="productListContainer"> 
        
        @if ($products->isEmpty())
            <div style="grid-column: 1 / -1; text-align: center; padding: 3rem;">
                <p style="font-size: 1.2rem; color: #888;">Belum ada produk yang tersedia saat ini.</p>
            </div>
        @else
            @foreach ($products as $product)
                <div class="produk-card" data-product-id="{{ $product->id }}">
                    <img src="{{ asset('storage/' . $product->image) }}" 
                        alt="{{ $product->name }}" 
                        onerror="this.onerror=null;this.src='https://placehold.co/400x200/cccccc/333333?text=No+Image';">
                    
                    <div class="produk-card-content">
                        <h2>{{ $product->name }}</h2>
                        <p class="product-description">{{ $product->description ?? 'Deskripsi produk ini belum tersedia.' }}</p>
                        <p>Rp {{ number_format($product->price, 0, ',', '.') }}</p> 
                        <button 
                            class="buy-button"
                            data-name="{{ $product->name }}"
                            data-price="Rp {{ number_format($product->price, 0, ',', '.') }}"
                            >Beli Sekarang
                        </button>
                    </div>
                </div>
            @endforeach
        @endif
        
    </section>
</main>

<footer>
    <p>&copy; 2025 Cahya Digital Stores. Semua Hak Dilindungi.</p>
</footer>

<div id="purchaseModalOverlay" class="modal-overlay">
    <div class="modal-content">
        <span class="modal-close" id="modalCloseButton">&times;</span>
        
        <h2>Detail Pembelian</h2>
        
        <div id="modalProductDetails">
            <h3 id="modalProductName">Nama Produk Akan Muncul Di Sini</h3>
            <p id="modalProductPrice">Harga Akan Muncul Di Sini</p>
        </div>
        
        <form id="purchaseForm">
            <div class="form-group">
                <label for="whatsappNumber">Nomor WhatsApp (Aktif):</label>
                <input type="tel" id="whatsappNumber" name="whatsappNumber" placeholder="Contoh: 08123456789" required>
            </div>
            <div class="form-group">
                <label for="paymentMethod">Metode Pembayaran:</label>
                <select id="paymentMethod" name="paymentMethod" required>
                    <option value="">Pilih Pembayaran</option>
                    <option value="qris">QRIS (Gopay, OVO, Dana, ShopeePay)</option>
                    <option value="bank_transfer">Transfer Bank (BCA/BRI)</option>
                </select>
            </div>
            <button type="submit" class="modal-confirm-button">Konfirmasi Pesanan</button>
        </form>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        
        // --- Logika Search ---
        const searchInput = document.getElementById('searchInput');
        const produkCards = document.querySelectorAll('.produk-card');

        searchInput.addEventListener('input', function() {
            const searchTerm = searchInput.value.toLowerCase().trim();

            produkCards.forEach(card => {
                const titleElement = card.querySelector('h2');
                
                if (titleElement) {
                    const productTitle = titleElement.textContent.toLowerCase();

                    if (productTitle.includes(searchTerm)) {
                        card.classList.remove('hidden'); 
                    } else {
                        card.classList.add('hidden'); 
                    }
                }
            });
        });

        
        // --- LOGIKA MODAL PEMBELIAN ---
        
        const modalOverlay = document.getElementById('purchaseModalOverlay');
        const modalCloseButton = document.getElementById('modalCloseButton');
        const modalProductName = document.getElementById('modalProductName');
        const modalProductPrice = document.getElementById('modalProductPrice');
        const purchaseForm = document.getElementById('purchaseForm');

        // Mengambil semua tombol 'Beli Sekarang'
        const buyButtons = document.querySelectorAll('.buy-button');

        function openModal(productName, productPrice) {
            modalProductName.textContent = productName;
            modalProductPrice.textContent = productPrice;
            modalOverlay.style.display = 'flex'; 
        }

        function closeModal() {
            modalOverlay.style.display = 'none';
        }

        // Tambahkan event listener ke SETIAP tombol 'Beli Sekarang'
        buyButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Ambil data dari data-* attribute pada tombol
                const productName = this.getAttribute('data-name');
                const productPrice = this.getAttribute('data-price');
                
                openModal(productName, productPrice);
            });
        });

        modalCloseButton.addEventListener('click', closeModal);

        modalOverlay.addEventListener('click', function(event) {
            if (event.target === modalOverlay) {
                closeModal();
            }
        });
        
        // Menangani pengiriman form (Simulasi)
        purchaseForm.addEventListener('submit', function(event) {
            event.preventDefault(); 
            
            const waNumber = document.getElementById('whatsappNumber').value;
            const payment = document.getElementById('paymentMethod').value;
            const productName = modalProductName.textContent; 

            console.log(`Pesanan Diterima (Simulasi):\nProduk: ${productName}\nNomor WA: ${waNumber}\nPembayaran: ${payment}`);
            
            // Di lingkungan Laravel nyata, Anda akan melakukan AJAX request atau redirect ke link WhatsApp API di sini.
            alert(`Pesanan ${productName} berhasil dikonfirmasi! Kami akan segera menghubungi Anda di ${waNumber} untuk detail pembayaran.`);
            
            closeModal(); 
            purchaseForm.reset(); 
        });

    });
</script>
</body>
</html>