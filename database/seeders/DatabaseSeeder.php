<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Toko;
use App\Models\Produk;
use App\Models\GambarProduk;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ============================
        // 1. SEEDER USER
        // ============================
        $admin = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin',
                'kontak' => '08123456789',
                'role' => 'admin',
                'is_approved' => 1,
                'password' => 'admin123',
            ]
        );

        $member = User::updateOrCreate(
            ['username' => 'member'],
            [
                'name' => 'Member',
                'kontak' => '08111111111',
                'role' => 'member',
                'is_approved' => 1,
                'password' => 'member123',
            ]
        );

        // ============================
        // 2. SEEDER KATEGORI
        // ============================
        $kategori1 = Kategori::updateOrCreate(
            ['nama_kategori' => 'Bread'],
            ['nama_kategori' => 'Bread']
        );

        $kategori2 = Kategori::updateOrCreate(
            ['nama_kategori' => 'Minuman'],
            ['nama_kategori' => 'Minuman']
        );

        $kategori3 = Kategori::updateOrCreate(
            ['nama_kategori' => 'Snack'],
            ['nama_kategori' => 'Snack']
        );

        // ============================
        // 3. SEEDER TOKO
        // ============================
        $toko1 = Toko::create([
            'nama_toko' => 'Toko Sari Roti',
            'deskripsi' => 'Toko roti segar setiap hari',
            'gambar' => null,
            'kontak_toko' => '081234567890',
            'alamat' => 'Jl. Melati No.12',
            'id_user' => $admin->id
        ]);

        $toko2 = Toko::create([
            'nama_toko' => 'Toko Sejahtera',
            'deskripsi' => 'Toko minuman & kebutuhan harian',
            'gambar' => null,
            'kontak_toko' => '081999999999',
            'alamat' => 'Jl. Mawar No.5',
            'id_user' => $member->id
        ]);

        // ============================
        // 4. SEEDER PRODUK
        // ============================
        $produk1 = Produk::create([
            'nama_produk' => 'Sari Roti Tawar',
            'id_kategori' => $kategori1->id_kategori,
            'harga' => 7000,
            'stok' => 50,
            'deskripsi' => 'Roti tawar lembut dan fresh',
            'tanggal_upload' => now(),
            'image' => null,
            'id_toko' => $toko1->id,
        ]);

        $produk2 = Produk::create([
            'nama_produk' => 'Teh Botol Sosro',
            'id_kategori' => $kategori2->id_kategori,
            'harga' => 5000,
            'stok' => 100,
            'deskripsi' => 'Minuman segar kemasan botol',
            'tanggal_upload' => now(),
            'image' => null,
            'id_toko' => $toko2->id,
        ]);

        // ============================
        // 5. SEEDER GAMBAR PRODUK
        // ============================
        GambarProduk::create([
            'id_produk' => $produk1->id,
            'nama_gambar' => 'gambar1',
            'gambar' => 'produk1_1.jpg'
        ]);

        GambarProduk::create([
            'id_produk' => $produk2->id,
            'nama_gambar' => 'gambar1',
            'gambar' => 'produk2_1.jpg'
        ]);
    }
}
