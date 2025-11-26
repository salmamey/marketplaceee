@extends('layouts.admin')

@section('title','Kelola Toko')

@section('content')
<h3 class="mb-4 fw-bold">Daftar Toko</h3>

<a href="{{ route('admin.tokos.create') }}" class="btn btn-primary mb-3">+ Tambah Toko</a>

<div class="card">
    <table class="table table-bordered mb-0">
        <thead class="table-dark">
            <tr>
                <th>Gambar</th> <!-- Tambah kolom gambar -->
                <th>Nama Toko</th>
                <th>Pemilik</th>
                <th>Kontak</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tokos as $t)
            <tr>
                <td>
                    @if($t->gambar)
                        <img src="{{ asset('storage/'.$t->gambar) }}" alt="{{ $t->nama_toko }}" width="80">
                    @else
                        -
                    @endif
                </td>
                <td>{{ $t->nama_toko }}</td>
                <td>{{ $t->user->username ?? '-' }}</td>
                <td>{{ $t->kontak_toko }}</td>
                <td>
                    <a href="{{ route('admin.tokos.edit',$t->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('admin.tokos.destroy',$t->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
