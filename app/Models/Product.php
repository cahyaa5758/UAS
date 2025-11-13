<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    
    /**
     * Kolom yang dapat diisi secara massal (mass assignable).
     * Pastikan semua kolom yang dikirim dari form ada di sini.
     */
    protected $fillable = [
        'name',
        'description',
        'price',
        'image', // Tambahkan ini agar dapat menyimpan path gambar
        // Tambahkan kolom lain jika ada, seperti 'stock' atau 'category_id'
    ];
}