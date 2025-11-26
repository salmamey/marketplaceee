@extends('layouts.admin')

@section('title', 'Daftar Produk')

@section('content')
<div class="container mt-4">

    <h3 class="fw-bold mb-4">Daftar Produk</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.produk.create') }}" class="btn btn-primary mb-3">Tambah Produk</a>

    <div class="card p-3 shadow-sm">
        <table class="table table-bordered table-striped align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th width="50">No</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th width="120">Gambar</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($produks as $index => $produk)
                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td>{{ $produk->nama_produk }}</td>

                    <td>{{ $produk->kategori->nama_kategori ?? '-' }}</td>

                    <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>

                    <td>{{ $produk->stok }}</td>

                    <td>
                        @php
                            $img = filter_var($produk->image, FILTER_VALIDATE_URL)
                                ? $produk->image
                                : ($produk->image ? asset('storage/' . $produk->image) : null);
                        @endphp

                        @if($img)
                            <img src="{{ $img }}" width="80" class="img-thumbnail">
                        @else
                            <span class="text-muted">Tidak ada gambar</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('admin.produk.edit', $produk->id) }}"
                           class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('admin.produk.destroy', $produk->id) }}"
                              method="POST"
                              style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin hapus produk ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada produk</td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>
@endsection
