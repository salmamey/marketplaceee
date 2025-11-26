<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | FoodMart</title>

    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:"Poppins", sans-serif; }

        body { background:#f7f9fc; }

        /* ================= NAVBAR ================= */
        .navbar {
            width: 100%;
            padding: 14px 60px;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            background: #fff;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            position: sticky;
            top: 0;
            z-index: 999;
            transition: 0.3s;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-left img { width: 60px; }
        .nav-left h2 { font-weight:700; color:#ff6f2e; font-size: 20px; }

        main { padding: 20px; }
    </style>

</head>

<body>

    <!-- NAVBAR (HANYA LOGO) -->
    <nav class="navbar">
        <div class="nav-left">
            <img src="{{ asset('assets/logofood.png') }}">
            <h2>FOODMART</h2>
        </div>
    </nav>

    <!-- CONTENT -->
    <main>
        @yield('content')
    </main>

</body>
</html>
