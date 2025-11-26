<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:users,username',
            'name'     => 'required|string|max:255',
            'kontak'   => 'nullable|string|max:20',
            'password' => 'required|string|min:6',
        ]);

        // Default role = member
        $role = 'member';

        // Buat user dengan status pending
        User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'kontak'   => $request->kontak,
            'role'     => $role,
            'password' => Hash::make($request->password),
            'is_approved' => 0, // member harus disetujui admin
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil! Menunggu persetujuan admin.');
    }
}
