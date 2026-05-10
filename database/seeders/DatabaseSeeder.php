<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Barang;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        User::create([
            'name'     => 'Administrator',
            'username' => 'admin',
            'email'    => 'admin@peminjaman.com',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'User Demo',
            'username' => 'user',
            'email'    => 'user@peminjaman.com',
            'password' => Hash::make('user123'),
            'role'     => 'user',
        ]);

        // Barang
        Barang::create([
            'kode'     => 'BRG001',
            'nama'     => 'Laptop Dell XPS 13',
            'kategori' => 'Elektronik',
            'jumlah'   => 5,
            'kondisi'  => 'Baik',
        ]);

        Barang::create([
            'kode'     => 'BRG002',
            'nama'     => 'Projektor Epson',
            'kategori' => 'Elektronik',
            'jumlah'   => 3,
            'kondisi'  => 'Baik',
        ]);

        Barang::create([
            'kode'     => 'BRG003',
            'nama'     => 'Kamera Canon EOS',
            'kategori' => 'Elektronik',
            'jumlah'   => 2,
            'kondisi'  => 'Baik',
        ]);

        Barang::create([
            'kode'     => 'BRG004',
            'nama'     => 'Kursi Lipat',
            'kategori' => 'Furniture',
            'jumlah'   => 10,
            'kondisi'  => 'Baik',
        ]);

        Barang::create([
            'kode'     => 'BRG005',
            'nama'     => 'Bola Futsal',
            'kategori' => 'Olahraga',
            'jumlah'   => 4,
            'kondisi'  => 'Baik',
        ]);
    }
}
