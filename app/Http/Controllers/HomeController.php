<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 12 produk terbaru
        $produks = Produk::latest()->take(12)->get();

        // Ambil semua kategori
        $kategoris = Kategori::all();

        // Kirim ke view
        return view('home', compact('produks', 'kategoris'));
    }
    public function show(Produk $produk)
{
    return view('produk.show', compact('produk'));
}

}
