<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Import Storage untuk menghapus gambar

class AdminProductController extends Controller
{
    // Terapkan Middleware Admin di sini
    public function __construct()
    {
        // Hanya admin yang boleh akses semua fungsi di controller ini
        $this->middleware(['auth', 'admin']);
    }

    // Tampilkan daftar produk (Untuk Admin: Ada tombol Edit/Hapus)
    public function index()
    {
        $products = Product::latest()->get();
        return view('admin.products.index', compact('products'));
    }

    // Tampilkan form tambah produk
    public function create()
    {
        return view('admin.products.create');
    }

    // Simpan produk baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            // Gunakan 'image' sebagai nullable
            'image' => 'nullable|image|mimes:jpg,png,jpeg,webp|max:2048', 
        ]);

        $data = $request->only('name', 'description', 'price');

        if ($request->hasFile('image')) {
            // Simpan gambar di folder storage/app/public/products
            $data['image'] = $request->file('image')->store('products', 'public'); 
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    // Tampilkan form edit produk
    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    // Perbarui data produk
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,webp|max:2048',
        ]);

        $data = $request->only('name', 'description', 'price');
        
        // Cek jika ada gambar baru
        if ($request->hasFile('image')) {
            // 1. Hapus gambar lama jika ada
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            // 2. Simpan gambar baru
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    // Hapus produk
    public function destroy(Product $product)
    {
        // Hapus file gambar dari storage
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus!');
    }
}