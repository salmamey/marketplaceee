<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Toko;
use App\Models\Produk;
use Illuminate\Support\Facades\Auth;

class MemberController extends Controller
{
    // ========================
    // DASHBOARD
    // ========================
    public function dashboard()
    {
        $userId = Auth::id();

        // Ambil toko milik user
        $toko = Toko::where('id_user', $userId)->first();

        // Ambil produk berdasarkan toko
        $produk = $toko
            ? Produk::where('id_toko', $toko->id)->get()
            : collect();

        return view('member.dashboard', compact('toko', 'produk'));
    }


    // ========================
    // TOKO
    // ========================
    public function toko()
    {
        $userId = Auth::id();
        $toko = Toko::where('id_user', $userId)->first();

        return view('member.toko', compact('toko'));
    }

    public function tokoTambah()
    {
        return view('member.toko_form', ['toko' => null]);
    }

    public function tokoSimpan(Request $request)
    {
        $userId = Auth::id();

        $toko = new Toko();
        $toko->id_user = $userId;
        $toko->nama_toko = $request->nama_toko;
        $toko->deskripsi = $request->deskripsi;
        $toko->kontak = $request->kontak;   // FIX nama field
        $toko->alamat = $request->alamat;

        // upload gambar toko
        if ($request->hasFile('gambar')) {
            $toko->gambar = $request->file('gambar')->store('toko', 'public');
        }

        $toko->save();

        return redirect()->route('member.dashboard')->with('success', 'Toko berhasil dibuat');
    }

    public function tokoEdit($id)
    {
        $toko = Toko::findOrFail($id);

        if ($toko->id_user != Auth::id()) abort(403);

        return view('member.toko_form', compact('toko'));
    }

    public function tokoUpdate(Request $request, $id)
    {
        $toko = Toko::findOrFail($id);

        if ($toko->id_user != Auth::id()) abort(403);

        $toko->nama_toko = $request->nama_toko;
        $toko->deskripsi = $request->deskripsi;
        $toko->kontak = $request->kontak;
        $toko->alamat = $request->alamat;

        if ($request->hasFile('gambar')) {
            $toko->gambar = $request->file('gambar')->store('toko', 'public');
        }

        $toko->save();

        return redirect()->route('member.dashboard')->with('success', 'Toko berhasil diupdate');
    }


    // ========================
    // PRODUK
    // ========================
    public function produkTambah()
    {
        $toko = Toko::where('id_user', Auth::id())->first();

        return view('member.produk_form', [
            'produk' => null,
            'toko' => $toko
        ]);
    }

    public function produkSimpan(Request $request)
    {
        $toko = Toko::where('id_user', Auth::id())->firstOrFail();

        $produk = new Produk();
        $produk->id_toko = $toko->id;
        $produk->nama_produk = $request->nama_produk;
        $produk->kategori = $request->kategori;
        $produk->harga = $request->harga;
        $produk->stok = $request->stok;
        $produk->deskripsi = $request->deskripsi;

        // upload gambar produk
        if ($request->hasFile('gambar')) {
            $produk->gambar = $request->file('gambar')->store('produk', 'public');
        }

        $produk->save();

        return redirect()->route('member.dashboard')->with('success', 'Produk berhasil ditambahkan');
    }

    public function produkEdit($id)
    {
        $produk = Produk::findOrFail($id);
        $toko = Toko::where('id_user', Auth::id())->first();

        return view('member.produk_form', compact('produk', 'toko'));
    }

    public function produkUpdate(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $produk->nama_produk = $request->nama_produk;
        $produk->kategori = $request->kategori;
        $produk->harga = $request->harga;
        $produk->stok = $request->stok;
        $produk->deskripsi = $request->deskripsi;

        if ($request->hasFile('gambar')) {
            $produk->gambar = $request->file('gambar')->store('produk', 'public');
        }

        $produk->save();

        return redirect()->route('member.dashboard')->with('success', 'Produk berhasil diupdate');
    }

    public function produkHapus($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();

        return redirect()->route('member.dashboard')->with('success', 'Produk berhasil dihapus');
    }
}
