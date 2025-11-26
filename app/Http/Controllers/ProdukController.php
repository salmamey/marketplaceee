<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Toko;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     * TAMPILKAN SEMUA PRODUK
     */
    public function index()
    {
        $produks = Produk::latest()->get();
        return view('admin.produk.index', compact('produks'));
    }

    /**
     * Show the form for creating a new resource.
     * FORM TAMBAH PRODUK
     */
    public function create()
    {
        $kategori = Kategori::all();
        $toko = Toko::all();

        return view('admin.produk.create', compact('kategori', 'toko'));
    }

    /**
     * Store a newly created resource in storage.
     * SIMPAN PRODUK BARU
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'deskripsi' => 'nullable',
            'gambar' => 'required|image|mimes:jpg,jpeg,png',
            'id_kategori' => 'required',
            'id_toko' => 'required',
        ]);

        // Upload gambar
        $gambarPath = $request->file('gambar')->store('produk', 'public');

        Produk::create([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambarPath,
            'id_kategori' => $request->id_kategori,
            'id_toko' => $request->id_toko,
        ]);

        return redirect()->route('produks.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     * DETAIL PRODUK
     */
    public function show($id)
    {
        $produk = Produk::findOrFail($id);
        return view('produk.detail', compact('produk'));
    }

    /**
     * Show the form for editing the specified resource.
     * FORM EDIT PRODUK
     */
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        $kategori = Kategori::all();
        $toko = Toko::all();

        return view('admin.produk.edit', compact('produk', 'kategori', 'toko'));
    }

    /**
     * Update the specified resource in storage.
     * UPDATE PRODUK
     */
    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'deskripsi' => 'nullable',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png',
            'id_kategori' => 'required',
            'id_toko' => 'required',
        ]);

        // Jika ada gambar baru, upload
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('produk', 'public');
            $produk->gambar = $gambarPath;
        }

        $produk->nama = $request->nama;
        $produk->harga = $request->harga;
        $produk->stok = $request->stok;
        $produk->deskripsi = $request->deskripsi;
        $produk->id_kategori = $request->id_kategori;
        $produk->id_toko = $request->id_toko;

        $produk->save();

        return redirect()->route('produks.index')->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     * HAPUS PRODUK
     */
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();

        return back()->with('success', 'Produk berhasil dihapus!');
    }
}
