<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{


    // Method untuk menampilkan halaman Produk
    public function produk()
    {
        // Pastikan Anda memiliki file: resources/views/produk.blade.php
        return view('produk');
    }
}

