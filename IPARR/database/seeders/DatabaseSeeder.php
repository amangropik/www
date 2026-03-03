<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Membuat akun Super Admin untuk pengurus IPARR
        User::create([
            'name' => 'Admin IPARR Rasana Rasyidah',
            'email' => 'admin@rasanarasyidah.com',
            'password' => Hash::make('password123'), // Password standarnya
            'role' => 'admin',
        ]);

        // (Opsional) Membuat satu akun contoh untuk alumni
        User::create([
            'name' => 'Alumni Contoh',
            'email' => 'alumni@rasanarasyidah.com',
            'password' => Hash::make('password123'),
            'role' => 'alumni',
        ]);
    }
}
