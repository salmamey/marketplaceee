<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Member Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #faf8ff; /* pastel lavender background */
            font-family: "Poppins", sans-serif;
        }

        /* ===== NAVBAR SOFT PASTEL ===== */
        .navbar-custom {
            background: linear-gradient(90deg, #ffdfe5, #e8e8ff, #dff8ff, #e4ffe5);
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
            padding: 14px 22px;
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
        }

        .navbar-brand {
            font-weight: 700;
            color: #504e70;
        }

        .menu-link {
            margin-left: 18px;
            font-size: 15px;
            font-weight: 500;
            color: #4b5563;
            transition: 0.3s;
        }

        .menu-link:hover,
        .active-menu {
            color: #6366f1; /* purple pastel */
            font-weight: 600;
        }

        /* ===== PAGE WRAPPER ===== */
        .content-wrapper {
            padding: 30px;
        }

        /* ===== PASTEL CARD ===== */
        .card-pastel {
            border-radius: 18px;
            border: none;
            background: #ffffff;
            padding: 25px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.06);
            transition: 0.3s;
        }

        .card-pastel:hover {
            transform: translateY(-3px);
        }

        /* ===== SECTION TITLE ===== */
        h3 {
            font-weight: 700;
            color: #4c4b63;
        }
    </style>
</head>

<body>

    <!-- 🌸 TOP NAVIGATION BAR (PASTEL) -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <a class="navbar-brand" href="#">🌸 Member Panel</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="ms-auto d-flex align-items-center">

                <a class="menu-link {{ request()->routeIs('member.dashboard') ? 'active-menu' : '' }}"
                    href="{{ route('member.dashboard') }}">
                    Dashboard
                </a>

                <a class="menu-link {{ request()->routeIs('member.toko') ? 'active-menu' : '' }}"
                    href="{{ route('member.toko') }}">
                    Toko Saya
                </a>

                <a class="menu-link {{ request()->routeIs('member.produk') ? 'active-menu' : '' }}"
                    href="{{ route('member.produk') }}">
                    Produk Saya
                </a>

                <a class="menu-link text-danger"
                    href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Logout
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>

            </div>
        </div>
    </nav>

    <!-- 🌼 PAGE CONTENT -->
    <div class="content-wrapper">
        <h3>@yield('title')</h3>
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
