<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller; // pastikan ini benar
use Illuminate\Http\Request;
use App\Models\Toko;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class TokoController extends Controller
{
    // Gunakan middleware auth agar member harus login
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Tampilkan form create toko
    public function create()
    {
        $toko = Toko::where('id_user', Auth::id())->first();

        if ($toko) {
            return redirect()->route('member.dashboard')
                ->with('success', 'Anda sudah memiliki toko.');
        }

        return view('member.toko.create');
    }

    // Simpan toko baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_toko' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kontak_toko' => 'required|string|max:20',
            'alamat' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $gambar = $request->hasFile('gambar') ? $request->file('gambar')->store('toko','public') : null;

        Toko::create([
            'id_user' => Auth::id(),
            'nama_toko' => $request->nama_toko,
            'deskripsi' => $request->deskripsi,
            'kontak_toko' => $request->kontak_toko,
            'alamat' => $request->alamat,
            'gambar' => $gambar,
        ]);

        return redirect()->route('member.dashboard')
            ->with('success', 'Toko berhasil dibuat!');
    }

    // Tampilkan form edit toko
    public function edit($id)
    {
        $toko = Toko::where('id_user', Auth::id())->findOrFail($id);
        return view('member.toko.edit', compact('toko'));
    }

    // Update toko
    public function update(Request $request, $id)
    {
        $toko = Toko::where('id_user', Auth::id())->findOrFail($id);

        $request->validate([
            'nama_toko' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kontak_toko' => 'required|string|max:20',
            'alamat' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $gambar = $toko->gambar;

        if ($request->hasFile('gambar')) {
            if ($toko->gambar && Storage::disk('public')->exists($toko->gambar)) {
                Storage::disk('public')->delete($toko->gambar);
            }
            $gambar = $request->file('gambar')->store('toko','public');
        }

        $toko->update([
            'nama_toko' => $request->nama_toko,
            'deskripsi' => $request->deskripsi,
            'kontak_toko' => $request->kontak_toko,
            'alamat' => $request->alamat,
            'gambar' => $gambar,
        ]);

        return redirect()->route('member.dashboard')
            ->with('success', 'Toko berhasil diupdate!');
    }
}
