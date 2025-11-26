@extends('member.layouts.master')

@section('content')

{{-- ============================
    SIDEBAR
============================ --}}
<div class="row">
    <div class="col-md-3">
        <div class="list-group">
            <a href="{{ route('member.dashboard') }}" class="list-group-item {{ $page=='dashboard' ? 'active' : '' }}">
                Dashboard
            </a>
            <a href="{{ route('member.toko') }}" class="list-group-item {{ $page=='toko' ? 'active' : '' }}">
                Toko
            </a>
            <a href="{{ route('member.produk') }}" class="list-group-item {{ $page=='produk' ? 'active' : '' }}">
                Produk
            </a>
        </div>
        <hr>
    </div>

    <div class="col-md-9">

        {{-- ============================
            DASHBOARD PAGE
        ============================ --}}
        @if ($page == 'dashboard')
            <h3>Dashboard Member</h3>

            @if (!$toko)
                <div class="alert alert-warning mt-3">
                    Anda belum membuat toko.
                </div>
            @else
                <h4 class="mt-4">Informasi Toko Anda</h4>
                <ul>
                    <li>Nama Toko: {{ $toko->nama_toko }}</li>
                    <li>Deskripsi: {{ $toko->deskripsi }}</li>
                    <li>Kontak: {{ $toko->kontak_toko }}</li>
                    <li>Alamat: {{ $toko->alamat }}</li>
                </ul>

                <h4 class="mt-4">Produk Toko Anda</h4>

                <table class="table table-bordered mt-2">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produk as $p)
                        <tr>
                            <td>{{ $p->id }}</td>
                            <td>{{ $p->nama_produk }}</td>
                            <td>Rp {{ number_format($p->harga) }}</td>
                            <td>{{ $p->stok }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        @endif


        {{-- ============================
            TOKO PAGE
        ============================ --}}
        @if ($page == 'toko')
            <h3>Data Toko Anda</h3>

            @if (!$toko)
                <div class="alert alert-warning mt-3">
                    Anda belum membuat toko.
                </div>
            @else
                <ul class="mt-3">
                    <li>Nama Toko: {{ $toko->nama_toko }}</li>
                    <li>Deskripsi: {{ $toko->deskripsi }}</li>
                    <li>Kontak: {{ $toko->kontak_toko }}</li>
                    <li>Alamat: {{ $toko->alamat }}</li>
                </ul>
            @endif
        @endif


  {{-- ============================
    PRODUK PAGE
============================ --}}
@if ($page == 'produk')
    <h3 class="mb-4 text-primary">Produk Anda</h3>

    <a href="{{ route('member.produk.create') }}" class="btn btn-success mb-3">
        + Tambah Produk
    </a>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover m-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Gambar</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Deskripsi</th>
                            <th width="150px">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($produk as $p)
                            <tr>
                                <td>{{ $p->id }}</td>

                                <td>
                                    @if ($p->gambar)
                                        <img src="{{ asset('storage/' . $p->gambar) }}"
                                             alt="gambar {{ $p->nama_produk }}"
                                             class="rounded-3 shadow-sm"
                                             style="width:60px; height:60px; object-fit:cover;">
                                    @else
                                        <span class="text-muted">Tidak ada</span>
                                    @endif
                                </td>

                                <td>{{ $p->nama_produk }}</td>
                                <td>{{ $p->kategori }}</td>
                                <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                                <td>{{ $p->stok }}</td>
                                <td>{{ Str::limit($p->deskripsi, 50) }}</td>

                                <td class="d-flex gap-1">
                                    <a href="{{ route('member.produk.edit', $p->id) }}"
                                       class="btn btn-primary btn-sm">Edit</a>

                                    <form action="{{ route('member.produk.destroy', $p->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">Belum ada produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
