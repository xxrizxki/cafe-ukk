<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Kedai Kopi Senja')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            color: #292929;
        }

        .app {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 220px;
            min-height: 100vh;
            padding: 22px 14px;
            background: #292929;
            color: white;
            flex-shrink: 0;
        }

        .brand {
            padding: 4px 10px 25px;
            border-bottom: 1px solid #444;
            margin-bottom: 22px;
        }

        .brand h2 {
            margin: 0;
            font-size: 17px;
        }

        .brand p {
            margin: 6px 0 0;
            color: #aaa;
            font-size: 12px;
        }

        .nav-label {
            margin: 20px 10px 8px;
            color: #999;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .nav-link {
            display: block;
            padding: 11px 12px;
            margin-bottom: 4px;
            border-radius: 5px;
            color: #ccc;
            text-decoration: none;
            font-size: 13px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #484848;
            color: white;
        }

        .main {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            height: 65px;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: white;
            border-bottom: 1px solid #e5e5e5;
        }

        .topbar h1 {
            margin: 0;
            font-size: 18px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 12px;
        }

        .user-info span {
            color: #777;
        }

        .logout-button {
            padding: 8px 13px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background: white;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #f1f1f1;
        }

        .content {
            padding: 28px;
        }

        .page-description {
            margin: -12px 0 24px;
            color: #777;
            font-size: 13px;
        }

        .alert {
            padding: 12px 15px;
            margin-bottom: 18px;
            border-radius: 5px;
            font-size: 13px;
        }

        .alert-success {
            background: #e5f5e9;
            color: #24733d;
        }

        .alert-error {
            background: #fde8e8;
            color: #a52d2d;
        }

        .welcome-panel,
        .quick-card {
            padding: 22px;
            border: 1px solid #e7e7e7;
            border-radius: 7px;
            background: white;
        }

        .welcome-panel {
            margin-bottom: 22px;
        }

        .welcome-panel h2 {
            margin: 8px 0;
            font-size: 22px;
        }

        .welcome-panel p {
            color: #777;
            font-size: 13px;
        }

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 15px;
        }

        .quick-card {
            color: #292929;
            text-decoration: none;
        }

        .quick-card:hover {
            border-color: #999;
        }

        .quick-card h3 {
            margin: 0 0 8px;
            font-size: 15px;
        }

        .quick-card p {
            margin: 0;
            color: #777;
            font-size: 12px;
            line-height: 1.5;
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 165px;
                padding: 15px 8px;
            }

            .topbar {
                padding: 0 15px;
            }

            .content {
                padding: 18px 14px;
            }

            .user-info span {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="app">

        <aside class="sidebar">
            <a href="{{ route('dashboard') }}"
               style="color: inherit; text-decoration: none;">
                <div class="brand">
                    <h2>Kedai Kopi Senja</h2>
                    <p>Sistem Manajemen Kafe</p>
                </div>
            </a>

            @if (auth()->user()->role === 'kasir')

                <div class="nav-label">Operasional</div>

                <a href="{{ route('pesanan.create') }}"
                   class="nav-link {{ request()->routeIs('pesanan.create') ? 'active' : '' }}">
                    Buat Pesanan
                </a>

                <a href="{{ route('pesanan.index') }}"
                   class="nav-link {{ request()->routeIs('pesanan.index') ? 'active' : '' }}">
                    Daftar Pesanan
                </a>

            @elseif (auth()->user()->role === 'manajer')

                <div class="nav-label">Manajemen</div>

                <a href="{{ route('menu.index') }}"
                   class="nav-link {{ request()->routeIs('menu.*') ? 'active' : '' }}">
                    Menu
                </a>

                <a href="{{ route('resep.index') }}"
                   class="nav-link {{ request()->routeIs('resep.*') ? 'active' : '' }}">
                    Resep
                </a>

                <a href="{{ route('bahan.index') }}"
                   class="nav-link {{ request()->routeIs('bahan.*') ? 'active' : '' }}">
                    Bahan
                </a>

                <a href="{{ route('stok-masuk.index') }}"
                   class="nav-link {{ request()->routeIs('stok-masuk.*') ? 'active' : '' }}">
                    Stok Masuk
                </a>

                <div class="nav-label">Laporan</div>

                <a href="{{ route('laporan.margin-menu') }}"
                   class="nav-link {{ request()->routeIs('laporan.margin-menu') ? 'active' : '' }}">
                    HPP & Margin
                </a>

                <a href="{{ route('laporan.penjualan-menu') }}"
                   class="nav-link {{ request()->routeIs('laporan.penjualan-menu') ? 'active' : '' }}">
                    Penjualan
                </a>

                <a href="{{ route('laporan.stok-menipis') }}"
                   class="nav-link {{ request()->routeIs('laporan.stok-menipis') ? 'active' : '' }}">
                    Bahan Menipis
                </a>

            @endif

            {{-- Menu akun tersedia untuk semua role --}}
            <div class="nav-label">Akun</div>

            <a href="{{ route('akun.password') }}"
               class="nav-link {{ request()->routeIs('akun.password*') ? 'active' : '' }}">
                Ganti Password
            </a>

        </aside>

        <main class="main">

            <header class="topbar">
                <h1>@yield('page-title', 'Dashboard')</h1>

                <div class="user-info">
                    <span>
                        {{ auth()->user()->name }}
                        ·
                        {{ ucfirst(auth()->user()->role) }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="logout-button" type="submit">
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            <section class="content">

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-error">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                @hasSection('page-description')
                    <p class="page-description">
                        @yield('page-description')
                    </p>
                @endif

                @yield('content')

            </section>
        </main>
    </div>
</body>
</html>
