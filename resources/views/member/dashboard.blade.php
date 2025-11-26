@extends('layouts.member')

@section('content')
<div class="container mt-5">
    <h3 class="mb-4 text-primary">Dashboard Member</h3>

    <!-- ==================== INFO TOKO ==================== -->
    <div class="card mb-4 shadow-sm border-0 rounded-4" style="background-color: #fef9f9;">
        <div class="card-header d-flex justify-content-between align-items-center bg-light rounded-top-4">
            <strong>Info Toko Anda</strong>
            <a href="{{ $toko ? route('member.toko.edit', $toko->id) : route('member.toko.create') }}"
               class="btn btn-primary btn-sm shadow-sm">
                Kelola Toko
            </a>
        </div>
        <div class="card-body">
            @if($toko)
                <p><strong>Nama Toko:</strong> {{ $toko->nama_toko }}</p>
                <p><strong>Deskripsi:</strong> {{ $toko->deskripsi }}</p>
                <p><strong>Kontak:</strong> {{ $toko->kontak }}</p>
                <p><strong>Alamat:</strong> {{ $toko->alamat }}</p>

                @if($toko->gambar)
                    <p><strong>Gambar:</strong></p>
                    <img src="{{ asset('storage/toko/' . $toko->gambar) }}"
                        alt="Gambar Toko"
                        class="rounded-4 shadow-sm"
                        style="width:250px; height:auto; object-fit:cover">
                @else
                    <p class="text-muted">Tidak ada gambar toko.</p>
                @endif
            @else
                <p class="text-muted">Anda belum mengatur informasi toko.</p>
            @endif
        </div>
    </div>

    <!-- ==================== PRODUK ==================== -->
    <div class="card shadow-sm border-0 rounded-4" style="background-color: #fcfcfc;">
        <div class="card-header d-flex justify-content-between align-items-center bg-light rounded-top-4">
            <strong>Produk Toko Anda</strong>
            <a href="{{ route('member.produk.create') }}" class="btn btn-success btn-sm shadow-sm">Tambah Produk</a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover m-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Deskripsi</th>
                            <th>Gambar</th>
                            <th width="150px">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($produk as $p)
                        <tr>
                            <td>{{ $p->id }}</td>
                            <td>{{ $p->nama_produk }}</td>
                            <td>{{ $p->kategori }}</td>
                            <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                            <td>{{ $p->stok }}</td>
                            <td>{{ Str::limit($p->deskripsi, 50) }}</td>
                            <td>
                                @if($p->gambar)
                                    <img src="{{ asset('storage/produk/' . $p->gambar) }}"
                                        alt="gambar"
                                        class="rounded-3"
                                        style="width:50px; height:50px; object-fit:cover">
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="d-flex gap-1">
                                <a href="{{ route('member.produk.edit', $p->id) }}" class="btn btn-primary btn-sm shadow-sm">Edit</a>

                                <form action="{{ route('member.produk.hapus', $p->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin hapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm shadow-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted">Belum ada produk.</td></tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>

<style>
    h3 { font-weight: 600; }
    .card-header strong { font-size: 1.05rem; }
    .table th, .table td { vertical-align: middle; }
    .table-hover tbody tr:hover { background-color: #f1f5f9; }
    .btn-sm { border-radius: 0.35rem; }
</style>
@endsection
