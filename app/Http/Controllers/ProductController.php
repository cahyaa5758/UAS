<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Fungsi ini TIDAK memiliki middleware admin.
    // Ini digunakan untuk rute '/produk' (Pengguna Biasa)
    public function index()
    {
        $products = Product::latest()->get();
        // Return view publik
        return view('produk.index', compact('products')); 
    }
    
    // Anda bisa tambahkan metode show(Product $product) jika ada halaman detail produk
}