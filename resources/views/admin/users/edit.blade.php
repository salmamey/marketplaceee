@extends('layouts.admin')

@section('title', 'Edit Pengguna')

@section('content')

<h3 class="fw-bold mb-3">Edit Pengguna</h3>

<div class="card p-4">

<form action="{{ route('admin.users.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama</label>
    <input type="text" name="name" value="{{ $user->name }}" class="form-control mb-3" required>

    <label>Username</label>
    <input type="text" name="username" value="{{ $user->username }}" class="form-control mb-3" required>

    <label>Kontak</label>
    <input type="text" name="kontak" value="{{ $user->kontak }}" class="form-control mb-3">

    <label>Role</label>
    <select name="role" class="form-control mb-3" required>
        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
        <option value="member" {{ $user->role == 'member' ? 'selected' : '' }}>Member</option>
    </select>

    <label>Password <small>(Kosongkan jika tidak ingin diubah)</small></label>
    <input type="password" name="password" class="form-control mb-3">

    <label>Konfirmasi Password</label>
    <input type="password" name="password_confirmation" class="form-control mb-3">

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Kembali</a>

</form>

</div>

@endsection
