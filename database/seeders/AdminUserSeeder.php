<?php

namespace Database\Seeders;

// database/seeders/AdminUserSeeder.php

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Cek apakah akun admin sudah ada
        if (User::where('email', 'admin@example.com')->doesntExist()) {
            User::create([
                'name' => 'Administrator',
                'email' => 'admin@example.com',
                'password' => Hash::make('Anjaymabar69'), // Ganti 'password' dengan kata sandi yang kuat!
                'role' => 'admin', // Kunci utamanya di sini\
            ]);
            
        }
    }
}
