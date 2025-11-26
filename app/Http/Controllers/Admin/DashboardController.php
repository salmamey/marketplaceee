<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Toko;
use App\Models\Kategori;
use App\Models\Produk;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalUser'         => User::count(),
            'totalToko'         => Toko::count(),
            'totalProduk'       => Produk::count(),
            'totalKategori'     => Kategori::count(),

            // Data tabel
            'users'             => User::latest()->take(5)->get(),
            'tokos'             => Toko::latest()->take(5)->get(),
            'produks'           => Produk::latest()->take(5)->get(),
            'kategoris'         => Kategori::latest()->take(5)->get(),

            // 🔔 Notifikasi untuk user yang belum di-approve
            'pendingUsers'      => User::where('is_approved', 0)->count(),
            'listPendingUsers'  => User::where('is_approved', 0)->latest()->get(),
        ]);
    }
}
