<?php

namespace App\Http\Controllers;

use App\Models\Product; // Digunakan untuk menghitung total produk
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    public function __construct()
    {
        // Kunci semua fungsi di controller ini.
        // HANYA pengguna yang sudah login (auth) DAN role-nya 'admin' yang bisa mengaksesnya.
        $this->middleware(['auth', 'admin']); 
    }

    /**
     * Menampilkan Dashboard utama Admin dengan data statistik.
     */
    public function index()
    {
        // --- LOGIKA MENGAMBIL DATA STATISTIK ---
        
        // 1. Total Produk (Contoh Nyata dari Model Product)
        $totalProducts = Product::count();
        
        // 2. Data Statistik Lainnya (Data Placeholder/Contoh)
        // Di aplikasi nyata, Anda akan menggunakan model seperti Order, User, dll.
        $salesToday = 750000; // Contoh: ganti dengan query Penjualan Hari Ini
        $newOrders = 5; // Contoh: ganti dengan query Pesanan Baru
        $activeUsers = 150; // Contoh: ganti dengan query Pengguna Aktif
        
        // --- DATA PASSED KE VIEW ---
        return view('admin.dashboard', compact(
            'totalProducts', 
            'salesToday', 
            'newOrders', 
            'activeUsers'
        ));
    }
}