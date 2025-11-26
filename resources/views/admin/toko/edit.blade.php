@extends('layouts.admin')

@section('title','Edit Toko')

@section('content')
<div class="container mt-4">
    <h3 class="fw-bold mb-4">Edit Toko</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.tokos.update', $toko->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Toko</label>
            <input type="text" name="nama_toko" class="form-control" value="{{ old('nama_toko', $toko->nama_toko) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kontak Toko</label>
            <input type="text" name="kontak_toko" class="form-control" value="{{ old('kontak_toko', $toko->kontak_toko) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Pemilik Toko (User)</label>
            <select name="id_user" class="form-control" required>
                <option disabled>Pilih Pemilik</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('id_user', $toko->id_user) == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar Toko</label>
            <input type="file" name="gambar" class="form-control">
            @if($toko->gambar)
                <img src="{{ asset('storage/' . $toko->gambar) }}" alt="{{ $toko->nama_toko }}" width="120" class="mt-2 img-thumbnail">
            @endif
            <small class="text-muted d-block">Opsional. Format: jpg, jpeg, png. Max 2MB</small>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('admin.tokos.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
