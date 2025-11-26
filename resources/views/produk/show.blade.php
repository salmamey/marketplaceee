@extends('layouts.app')

@section('title', $produk->nama_produk)

@section('content')

<style>
.product-detail { display:flex; flex-wrap:wrap; gap:30px; padding:50px; background:#f7f9fc; }
.product-image { flex:1; min-width:300px; }
.product-info { flex:1; min-width:300px; }
.product-info h1 { font-size:32px; font-weight:800; margin-bottom:20px; color:#4caf50; }
.product-info p { font-size:18px; margin-bottom:10px; }
.price { font-size:22px; font-weight:700; color:#ff6f2e; margin-bottom:20px; }
.btn-wa { display:inline-block; padding:12px 25px; background:#25D366; color:white; border-radius:8px; text-decoration:none; font-weight:600; transition:0.3s; }
.btn-wa:hover { background:#1ebe57; }
</style>

<div class="product-detail">
    <div class="product-image">
        <img src="{{ asset('storage/' . $produk->image) }}" alt="{{ $produk->nama_produk }}" style="width:100%; border-radius:14px;">
    </div>

    <div class="product-info">
        <h1>{{ $produk->nama_produk }}</h1>
        <p class="price">Rp {{ number_format($produk->harga,0,',','.') }}</p>
        <p><strong>Stok:</strong> {{ $produk->stok }}</p>
        <p><strong>Kategori:</strong> {{ $produk->kategori->nama_kategori }}</p>
        <p><strong>Toko:</strong> {{ $produk->toko->nama_toko }}</p>
        <p><strong>Deskripsi:</strong> {{ $produk->deskripsi ?? '-' }}</p>

        <a class="btn-wa" target="_blank"
           href="https://wa.me/6283857332252?text=Halo%20saya%20ingin%20pesan%20{{ urlencode($produk->nama_produk) }}">
           Pesan via WhatsApp
        </a>
    </div>
</div>

@endsection
