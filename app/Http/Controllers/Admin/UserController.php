<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LIST SEMUA USER
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('admin.users.index', compact('users'));
    }

    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH USER
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        return view('admin.users.create');
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN USER BARU
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'username'  => 'required|string|max:255|unique:users,username',
            'kontak'    => 'nullable|string|max:20',
            'role'      => 'required|in:admin,member',
            'password'  => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name'        => $request->name,
            'username'    => $request->username,
            'kontak'      => $request->kontak,
            'role'        => $request->role,
            'password'    => Hash::make($request->password),
            'is_approved' => $request->role === 'admin' ? 1 : 0, // admin langsung approved
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | FORM EDIT USER
    |--------------------------------------------------------------------------
    */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE USER
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'username'  => 'required|string|max:255|unique:users,username,'.$user->id,
            'kontak'    => 'nullable|string|max:20',
            'role'      => 'required|in:admin,member',
            'password'  => 'nullable|string|min:6|confirmed',
        ]);

        $user->name     = $request->name;
        $user->username = $request->username;
        $user->kontak   = $request->kontak;
        $user->role     = $request->role;

        // Jika password diisi → di-hash
        if (!empty($request->password)) {
            $user->password = Hash::make($request->password);
        }

        // Kalau role-nya admin → auto approve
        if ($request->role === 'admin') {
            $user->is_approved = 1;
        }

        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil diupdate.');
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS USER
    |--------------------------------------------------------------------------
    */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | LIST USER YANG MENUNGGU APPROVAL
    |--------------------------------------------------------------------------
    */
    public function pending()
    {
        $users = User::where('is_approved', 0)->orderBy('created_at', 'desc')->get();
        return view('admin.users.pending', compact('users'));
    }

    /*
    |--------------------------------------------------------------------------
    | APPROVE USER
    |--------------------------------------------------------------------------
    */
    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->is_approved = 1;
        $user->save();

        return redirect()->back()->with('success', 'User berhasil diapprove.');
    }
}
