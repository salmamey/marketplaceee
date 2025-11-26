@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

<style>
body { background:#f7f9fc; font-family:"Poppins", sans-serif; margin:0; padding:0; }

/* ===== HERO ===== */
.hero-full { width:100%; height:550px; background:url('{{ asset("assets/foodmart1.jpg") }}') center/cover no-repeat; position:relative; display:flex; align-items:center; justify-content:center; color:#fff;}
.hero-overlay { position:absolute; top:0; left:0; right:0; bottom:0; background: rgba(0,0,0,0.45);}
.hero-content { position:relative; text-align:center;}
.hero-content h1 { font-size:56px; font-weight:800; margin-bottom:20px; color:#ffca28; text-shadow:3px 3px 12px rgba(0,0,0,0.5);}
.hero-content p { font-size:22px; margin-bottom:30px; text-shadow:2px 2px 8px rgba(0,0,0,0.5);}
.hero-content a { padding:14px 30px; font-size:16px; font-weight:600; border-radius:8px; text-decoration:none; margin:0 10px; transition:0.3s;}
.hero-content a.button { background:#ff6f2e; color:white; }
.hero-content a.button:hover { background:#ff8f50; }
.hero-content a.login-btn { background:#0277bd; color:white; }
.hero-content a.login-btn:hover { background:#039be5; }

/* ===== CATEGORY ===== */
.category-wrapper { padding:60px 70px; }
.category-wrapper h2 { font-size:28px; color:#4caf50; font-weight:700; margin-bottom:25px; }
.category-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:20px; }
.category-box { height:100px; border-radius:14px; display:flex; align-items:center; justify-content:flex-start; padding:15px; font-weight:700; font-size:18px; color:white; box-shadow:0 5px 20px rgba(0,0,0,0.1); transition:0.3s;}
.category-box:hover { transform:translateY(-5px); box-shadow:0 10px 25px rgba(0,0,0,0.15); }

/* ===== PRODUK TERBARU ===== */
.trend-wrapper { padding:40px 70px; }
.trend-wrapper h2 { color:#4caf50; margin-bottom:25px; }
.trend-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:22px; }
.trend-card { background:white; border-radius:14px; padding:15px; text-align:center; box-shadow:0 5px 20px rgba(0,0,0,0.08); transition:0.3s;}
.trend-card:hover { transform:translateY(-6px); box-shadow:0 8px 25px rgba(0,0,0,0.15);}
.trend-card img { width:130px; height:130px; object-fit:cover; border-radius:12px; margin-bottom:10px; }
.trend-card p { margin:5px 0; }
.price { font-size:16px; font-weight:700; color:#ff6f2e; margin-bottom:10px; }

/* Tombol Detail Produk */
.btn-detail {
    display:inline-block;
    padding:8px 20px;
    background:#4caf50;
    color:white;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
    margin-top:10px;
}
.btn-detail:hover {
    background:#45a049;
}

/* ===== FOOTER ===== */
footer { background:#1b5e20; color:white; padding:50px 70px; margin-top:60px;}
footer a { color:white; text-decoration:none; }
footer a:hover { text-decoration:underline;}
</style>

{{-- HERO --}}
<section class="hero-full">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>Foodmart</h1>
        <p>Segar, Lezat, dan Terpercaya untuk Semua Kebutuhan Harianmu</p>
        <a href="{{ route('member.dashboard') }}" class="button">Belanja Sekarang</a>
        <a href="{{ route('login') }}" class="login-btn">Login Admin / Member</a>
    </div>
</section>

{{-- CATEGORY --}}
<section class="category-wrapper">
    <h2>Kategori</h2>
    <div class="category-grid">
        @php
            $colors = ['#ff7043', '#ffca28', '#66bb6a', '#29b6f6', '#ab47bc', '#ffa726', '#8d6e63'];
        @endphp
        @foreach($kategoris as $index => $kategori)
            @php
                $bgColor = $colors[$index % count($colors)];
            @endphp
            <div class="category-box" style="background: {{ $bgColor }};">
                {{ $kategori->nama_kategori }}
            </div>
        @endforeach
    </div>
</section>

{{-- PRODUK TERBARU --}}
<section class="trend-wrapper">
    <h2>Produk Terbaru</h2>
    <div class="trend-grid">
        @forelse ($produks as $p)
            <div class="trend-card">
                <a href="{{ route('produk.show', $p->id) }}">
                    <img src="{{ asset('storage/' . $p->image) }}" alt="{{ $p->nama_produk }}">
                </a>
                <p>{{ $p->nama_produk }}</p>
                <p class="price">Rp {{ number_format($p->harga,0,',','.') }}</p>
                <a href="{{ route('produk.show', $p->id) }}" class="btn-detail">Detail Produk</a>
            </div>
        @empty
            <p class="text-muted">Belum ada produk tersedia.</p>
        @endforelse
    </div>
</section>

{{-- FOOTER --}}
<footer>
    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:30px;">
        <div>
            <h2 style="color:#ffeb3b; font-weight:800;">Foodmart</h2>
            <p style="opacity:0.9;">Supermarket modern yang menyediakan produk segar, lengkap, dan harga terjangkau untuk kebutuhan harian.</p>
        </div>
        <div>
            <h3>Navigasi</h3>
            <ul style="list-style:none; padding:0; line-height:1.9;">
                <li><a href="/">Beranda</a></li>
                <li><a href="#">Kategori Produk</a></li>
                <li><a href="{{ route('member.dashboard') }}">Belanja</a></li>
                <li><a href="{{ route('login') }}">Login Member/Admin</a></li>
            </ul>
        </div>
        <div>
            <h3>Kategori Populer</h3>
            <ul style="padding:0; line-height:1.9;">
                @foreach($kategoris as $kategori)
                    <li><a href="#">{{ $kategori->nama_kategori }}</a></li>
                @endforeach
            </ul>
        </div>
        <div>
            <h3>Hubungi Kami</h3>
            <p>☎ 021-9876-5432</p>
            <p>📍 Jakarta, Indonesia</p>
            <p>📧 support@foodmart.com</p>
        </div>
    </div>
    <hr style="border-color:rgba(255,255,255,0.2); margin:30px 0;">
    <p style="text-align:center; opacity:0.8; font-size:14px;">© {{ date('Y') }} Foodmart. All Rights Reserved.</p>
</footer>

@endsection
