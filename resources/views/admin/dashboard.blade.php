<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Dashboard Utama</title>
    <style>
        body { font-family: 'Arial', sans-serif; background-color: #f8f9fa; color: #333; }
        .container { max-width: 1200px; margin: 2rem auto; padding: 20px; background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); }
        h1 { color: #333; border-bottom: 3px solid #ff6a00; padding-bottom: 10px; margin-bottom: 30px; display: inline-block; }
        
        /* Gaya Kartu Ringkasan (Summary Cards) */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .summary-card {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-left: 5px solid #ff6a00;
            transition: transform 0.3s;
        }

        .summary-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .summary-card h2 {
            font-size: 1.1rem;
            color: #555;
            margin-bottom: 10px;
        }

        .summary-card p {
            font-size: 2.2rem;
            font-weight: bold;
            color: #333;
        }

        /* Gaya Tautan Cepat (Quick Links) */
        .quick-links h2 {
            color: #333;
            border-bottom: 2px solid #eee;
            padding-bottom: 8px;
            margin-bottom: 20px;
        }

        .link-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .link-item {
            display: block;
            background-color: #333;
            color: white;
            padding: 15px;
            text-decoration: none;
            border-radius: 10px;
            text-align: center;
            font-weight: bold;
            transition: background-color 0.3s, transform 0.3s;
        }

        .link-item:hover {
            background-color: #ff6a00;
            transform: translateY(-2px);
        }

        .link-item span {
            display: block;
            font-size: 2rem;
            margin-bottom: 5px;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .summary-grid, .link-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Dashboard Admin</h1>
        
        <!-- Pesan Selamat Datang -->
        <p style="margin-bottom: 20px; font-size: 1.1rem;">
            Selamat datang kembali, {{ Auth::user()->name ?? 'Admin' }}. Kelola toko Anda di sini.
        </p>

        <!-- Bagian Ringkasan Statistik -->
        <div class="summary-grid">
            <div class="summary-card">
                <h2>Total Produk</h2>
                <!-- Di sini Anda akan mengganti '12' dengan $totalProducts dari Controller -->
                <p>N/A</p> 
            </div>
            
            <div class="summary-card" style="border-left-color: #28a745;">
                <h2>Penjualan Hari Ini</h2>
                <!-- Di sini Anda akan mengganti 'Rp 750.000' dengan $salesToday dari Controller -->
                <p>N/A</p>
            </div>
            
            <div class="summary-card" style="border-left-color: #007bff;">
                <h2>Pesanan Baru</h2>
                 <!-- Di sini Anda akan mengganti '5' dengan $newOrders dari Controller -->
                <p>N/A</p> 
            </div>
            
            <div class="summary-card" style="border-left-color: #ffc107;">
                <h2>Pengguna Aktif</h2>
                <!-- Di sini Anda akan mengganti '150' dengan $activeUsers dari Controller -->
                <p>N/A</p>
            </div>
        </div>

        <!-- Bagian Tautan Cepat -->
        <div class="quick-links">
            <h2>Tautan Cepat</h2>
            <div class="link-grid">
                <a href="{{ route('admin.products.index') }}" class="link-item">
                    <span>📦</span> Kelola Produk
                </a>
                
                <a href="#" class="link-item">
                    <span>🛒</span> Lihat Pesanan
                </a>
                
                <a href="{{ route('profile.settings') }}" class="link-item">
                    <span>⚙️</span> Pengaturan Akun
                </a>
                
                <a href="#" class="link-item">
                    <span>📊</span> Laporan Penjualan
                </a>
            </div>
        </div>
        
        <p style="text-align: center; margin-top: 50px;">
            <a href="{{ route('dashboard') }}" style="color: #ff6a00; text-decoration: none; font-weight: bold;">← Kembali ke Beranda Pengguna</a>
        </p>
        
    </div>
</body>
</html>