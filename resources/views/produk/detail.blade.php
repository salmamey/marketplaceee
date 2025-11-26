@extends('layouts.app')

@section('title', $produk->nama)

@section('content')

<style>
    .detail-wrapper{
        padding: 40px 70px;
        display: flex;
        gap: 40px;
    }

    .detail-img{
        width: 380px;
        height: 380px;
        object-fit: cover;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    }

    .detail-info h1{
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .price{
        font-size: 26px;
        font-weight: 700;
        color: #e63946;
        margin-bottom: 20px;
    }

    .btn-wa{
        padding: 12px 20px;
        background: #25D366;
        color: #fff;
        text-decoration: none;
        border-radius: 8px;
        font-size: 16px;
        display: inline-block;
        margin-top: 14px;
    }

    .btn-wa:hover{
        background: #1ebe5d;
    }

    .desc-box{
        margin-top: 20px;
        padding: 15px;
        background: #f8f8f8;
        border-radius: 10px;
    }
</style>

<div class="detail-wrapper">

    {{-- GAMBAR PRODUK --}}
    <img src="{{ asset('storage/'.$produk->gambar) }}" class="detail-img">

    {{-- INFORMASI PRODUK --}}
    <div class="detail-info">

        <h1>{{ $produk->nama }}</h1>

        <p class="price">
            Rp {{ number_format($produk->harga, 0, ',', '.') }}
        </p>

        <div class="desc-box">
            <h4>Deskripsi:</h4>
            <p>{{ $produk->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
        </div>

        {{-- TOMBOL PESAN WHATSAPP --}}
        <a target="_blank"
           class="btn-wa"
           href="https://wa.me/6281234567890?text=Halo%20saya%20ingin%20pesan%20{{ urlencode($produk->nama) }}%20dengan%20harga%20Rp{{ $produk->harga }}">
           Pesan via WhatsApp
        </a>

    </div>

</div>

@endsection
