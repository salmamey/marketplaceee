<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Toko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
    {
        // Ambil semua produk beserta relasi kategori & toko
        $produks = Produk::with(['kategori', 'toko'])->latest()->get();
        return view('admin.produk.index', compact('produks'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        $toko = Toko::all();
        return view('admin.produk.create', compact('kategori', 'toko'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_produk' => 'required|string',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
            'id_kategori' => 'required|exists:kategoris,id_kategori',
            'id_toko'     => 'required|exists:tokos,id',
            'deskripsi'   => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('produk', 'public');
        }

        Produk::create($data);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit(Produk $produk)
    {
        $kategori = Kategori::all();
        $toko = Toko::all();
        return view('admin.produk.edit', compact('produk', 'kategori', 'toko'));
    }

    public function update(Request $request, Produk $produk)
    {
        $data = $request->validate([
            'nama_produk' => 'required|string',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
            'id_kategori' => 'required|exists:kategoris,id_kategori',
            'id_toko'     => 'required|exists:tokos,id',
            'deskripsi'   => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($produk->image && Storage::disk('public')->exists($produk->image)) {
                Storage::disk('public')->delete($produk->image);
            }
            $data['image'] = $request->file('image')->store('produk', 'public');
        }

        $produk->update($data);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil diperbarui');
    }

    public function destroy(Produk $produk)
    {
        if ($produk->image && Storage::disk('public')->exists($produk->image)) {
            Storage::disk('public')->delete($produk->image);
        }

        $produk->delete();

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus');
    }
}
