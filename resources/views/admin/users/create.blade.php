@extends('layouts.admin')

@section('title', 'Tambah Pengguna')

@section('content')

<h3 class="fw-bold mb-3">Tambah Pengguna</h3>

<div class="card p-4 shadow-sm border-0 rounded-4">

    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf

        {{-- NAMA --}}
        <div class="mb-3">
            <label class="fw-semibold">Nama</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        {{-- USERNAME --}}
        <div class="mb-3">
            <label class="fw-semibold">Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        {{-- KONTAK --}}
        <div class="mb-3">
            <label class="fw-semibold">Kontak</label>
            <input type="text" name="kontak" class="form-control">
        </div>

        {{-- PASSWORD --}}
        <div class="mb-3">
            <label class="fw-semibold">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        {{-- PASSWORD CONFIRMATION --}}
        <div class="mb-3">
            <label class="fw-semibold">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        {{-- ROLE --}}
        <div class="mb-3">
            <label class="fw-semibold">Role</label>
            <select name="role" class="form-control" required>
                <option value="">-- Pilih Role --</option>
                <option value="admin">Admin</option>
                <option value="member">Member</option>
            </select>
        </div>

        {{-- BUTTON --}}
        <div class="d-flex gap-2 mt-3">
            <button class="btn btn-success px-4">Simpan</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary px-4">Kembali</a>
        </div>

    </form>

</div>

@endsection
