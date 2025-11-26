@extends('layouts.member')

@section('content')
<div class="container mt-4">
    <h3>Edit Toko</h3>

    <form action="{{ route('member.toko.update', $toko->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama_toko" class="form-label">Nama Toko</label>
            <input type="text" id="nama_toko" name="nama_toko" class="form-control" value="{{ old('nama_toko', $toko->nama_toko) }}">
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" class="form-control">{{ old('deskripsi', $toko->deskripsi) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="kontak" class="form-label">Kontak</label>
            <input type="text" id="kontak" name="kontak" class="form-control" value="{{ old('kontak', $toko->kontak) }}">
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <input type="text" id="alamat" name="alamat" class="form-control" value="{{ old('alamat', $toko->alamat) }}">
        </div>

        <div class="mb-3">
            <label for="gambar" class="form-label">Gambar Toko</label><br>

            @if($toko->gambar)
                <img src="{{ asset('storage/toko/' . $toko->gambar) }}" width="120" class="mb-2">
            @endif

            <input type="file" id="gambar" name="gambar" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
