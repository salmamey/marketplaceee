@extends('layouts.admin')

@section('title','Tambah Toko')

@section('content')
<div class="container mt-4">
    <h3 class="fw-bold mb-4">Tambah Toko</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.tokos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Toko</label>
            <input type="text" name="nama_toko" class="form-control" value="{{ old('nama_toko') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kontak Toko</label>
            <input type="text" name="kontak_toko" class="form-control" value="{{ old('kontak_toko') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Pemilik Toko (User)</label>
            <select name="id_user" class="form-control" required>
                <option disabled selected>Pilih Pemilik</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('id_user') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar Toko</label>
            <input type="file" name="gambar" class="form-control">
            <small class="text-muted">Opsional. Format: jpg, jpeg, png. Max 2MB</small>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.tokos.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
