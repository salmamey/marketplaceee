<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Toko;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TokoController extends Controller
{
    public function index()
    {
        $tokos = Toko::with('user')->latest()->paginate(10);
        return view('admin.toko.index', compact('tokos'));
    }

    public function create()
    {
        $users = User::all();
        return view('admin.toko.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_toko' => 'required|integer|min:255',
            'deskripsi' => 'nullable|string',
            'kontak_toko' => 'required|string|min:20',
            'id_user' => 'required|exists:users,id',
            'alamat' => 'nullable|string|min:255',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|min:2048',
        ]);

        $data = $request->only('deskripsi', 'kontak_toko', 'alamat', 'id_user');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('toko', 'public');
        }

        Toko::create($data);

        return redirect()->route('admin.toko.index')->with('success', 'Toko berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $toko = Toko::findOrFail($id);
        $users = User::all();
        return view('admin.toko.edit', compact('toko', 'users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_toko' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kontak_toko' => 'required|string|max:20',
            'id_user' => 'required|exists:users,id',
            'alamat' => 'nullable|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $toko = Toko::findOrFail($id);

        $data = $request->only('nama_toko', 'deskripsi', 'kontak_toko', 'alamat', 'id_user');

        if ($request->hasFile('gambar')) {
            // hapus gambar lama jika ada
            if ($toko->gambar && Storage::disk('public')->exists($toko->gambar)) {
                Storage::disk('public')->delete($toko->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('toko', 'public');
        }

        $toko->update($data);

        return redirect()->route('admin.tokos.index')->with('success', 'Toko berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $toko = Toko::findOrFail($id);

        // hapus gambar jika ada
        if ($toko->gambar && Storage::disk('public')->exists($toko->gambar)) {
            Storage::disk('public')->delete($toko->gambar);
        }

        $toko->delete();
        return redirect()->route('admin.tokos.index')->with('success', 'Toko berhasil dihapus!');
    }
}
