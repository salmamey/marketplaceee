<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Panel</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f0f4f8;
            font-family: 'Poppins', sans-serif;
        }

        .sidebar {
            height: 100vh;
            width: 250px;
            position: fixed;
            left: 0;
            top: 0;
            background: #5a6bc0;
            color: white;
            padding-top: 30px;
            box-shadow: 2px 0 12px rgba(0,0,0,0.1);
            border-top-right-radius: 20px;
            border-bottom-right-radius: 20px;
        }

        .sidebar h4 {
            font-size: 22px;
            margin-bottom: 30px;
            color: #fff;
        }

        .sidebar a, .sidebar form button {
            color: #f0f0f0;
            display: block;
            padding: 14px 24px;
            text-decoration: none;
            font-size: 16px;
            border-radius: 12px;
            margin: 4px 12px;
            background: none;
            border: none;
            width: calc(100% - 32px);
            text-align: left;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .sidebar a:hover, .sidebar form button:hover {
            background: #7f8ce0;
            color: #fff;
            padding-left: 28px;
        }

        .content {
            margin-left: 270px;
            padding: 40px;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h4 class="text-center fw-bold">Admin Panel</h4>

        <a href="{{ route('home') }}">🏠 Home</a>
        <a href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
        <a href="{{ route('admin.users.index') }}">👤 Pengguna</a>
        <a href="{{ route('admin.tokos.index') }}">🏪 Toko</a>
        <a href="{{ route('admin.kategori.index') }}">📂 Kategori</a>
        <a href="{{ route('admin.produk.index') }}">📦 Produk</a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">🚪 Logout</button>
        </form>
    </div>

    <div class="content">
        @yield('content')
    </div>

</body>
</html>
