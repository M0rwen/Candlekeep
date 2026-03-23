<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin – Candlekeep')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        /* ── Color Palette ─────────────────────────────────────── */
        :root {
            --cream:       #FFF8F0;
            --parchment:   #C08552;
            --crimson:     #8C5A3C;
            --burgundy:    #4B2E2B;
            --text-dark:   #2a1a14;
            --text-muted:  #7a5c4a;
            --shadow-warm: rgba(75,46,43,0.12);
            --shadow-deep: rgba(75,46,43,0.22);
        }

        /* ── Base ─────────────────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; }

        body {
            background-color: var(--cream);
            color: var(--text-dark);
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
        }

        h1, h2, h3, h4, h5, h6,
        .navbar-brand,
        .card-title,
        .serif {
            font-family: 'Playfair Display', Georgia, serif;
        }

        /* ── Page Fade-In ─────────────────────────────────────── */
        @keyframes fadeInPage {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        main, .main-content {
            animation: fadeInPage 0.55s ease both;
        }

        /* ── Navbar ──────────────────────────────────────────── */
        .navbar-admin {
            background-color: var(--burgundy);
            min-height: 68px;
            border-bottom: 2px solid var(--crimson);
            box-shadow: 0 4px 18px var(--shadow-deep);
        }
        .navbar-admin .navbar-brand {
            color: var(--cream) !important;
            font-size: 1.3rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            transition: opacity 0.2s;
        }
        .navbar-admin .navbar-brand:hover { opacity: 0.88; }

        .navbar-admin .nav-link {
            color: var(--cream) !important;
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            font-size: 0.91rem;
            padding: 6px 2px !important;
            margin: 0 8px;
            position: relative;
            transition: color 0.2s;
        }
        .navbar-admin .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0;
            width: 100%; height: 2px;
            background: var(--parchment);
            transform: scaleX(0);
            transform-origin: left center;
            transition: transform 0.28s ease;
        }
        .navbar-admin .nav-link:hover::after,
        .navbar-admin .nav-link.active::after { transform: scaleX(1); }
        .navbar-admin .nav-link.active { color: var(--parchment) !important; font-weight: 600; }

        /* ── Buttons ──────────────────────────────────────────── */
        .btn-earth, .btn-maroon {
            background-color: var(--crimson);
            border-color: var(--crimson);
            color: #FFF8F0;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .btn-earth:hover, .btn-maroon:hover,
        .btn-earth:focus, .btn-maroon:focus {
            background-color: var(--burgundy);
            border-color: var(--burgundy);
            color: #FFF8F0;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px var(--shadow-warm);
        }
        .btn-outline-earth, .btn-outline-maroon {
            border: 2px solid var(--crimson);
            color: var(--crimson);
            font-weight: 600;
            background: transparent;
            transition: all 0.2s ease;
        }
        .btn-outline-earth:hover, .btn-outline-maroon:hover {
            background: var(--crimson);
            color: #FFF8F0;
            transform: translateY(-2px);
        }
        /* Map Bootstrap defaults to our theme */
        .btn-primary { background-color: var(--crimson); border-color: var(--crimson); color: #FFF8F0; font-weight: 600; }
        .btn-primary:hover, .btn-primary:focus { background-color: var(--burgundy); border-color: var(--burgundy); color: #FFF8F0; }
        .btn-outline-primary { border-color: var(--crimson); color: var(--crimson); font-weight: 600; }
        .btn-outline-primary:hover { background-color: var(--crimson); border-color: var(--crimson); color: #FFF8F0; }
        .btn-success { background-color: #5a7a52; border-color: #5a7a52; color: #FFF8F0; font-weight: 600; }
        .btn-success:hover { background-color: #3d5738; border-color: #3d5738; color: #FFF8F0; }

        /* ── Cards ────────────────────────────────────────────── */
        .card {
            border: 1px solid #e0cbbf;
            border-radius: 10px;
            background: #ffffff;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-header {
            background: #f5e8d8;
            border-bottom: 1px solid #d4b896;
            font-family: 'Playfair Display', serif;
        }

        /* ── Tables ───────────────────────────────────────────── */
        .table thead th {
            background: #f5e8d8;
            color: var(--text-dark);
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            font-size: 0.85rem;
            letter-spacing: 0.03em;
        }
        .table-hover tbody tr:hover {
            background-color: rgba(192,133,82,0.07);
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(255,248,240,0.6);
        }

        /* ── Form Inputs ──────────────────────────────────────── */
        .form-control, .form-select {
            background: var(--cream);
            border-color: #d0b8a8;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--crimson);
            box-shadow: 0 0 0 0.2rem rgba(140,90,60,0.18);
            background: #fff;
        }

        /* ── Text Helpers ─────────────────────────────────────── */
        .text-earth, .text-maroon { color: var(--crimson) !important; }
        .text-burgundy { color: var(--burgundy) !important; }
        .text-parchment { color: var(--parchment) !important; }

        /* ── Badges ───────────────────────────────────────────── */
        .badge.bg-secondary { background-color: #8a7065 !important; }

        /* ── Sidebar label ─────────────────────────────────────*/
        .sidebar-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: rgba(255,248,240,0.55);
            padding: 0.5rem 1rem 0.2rem;
        }

        /* ── Alerts ───────────────────────────────────────────── */
        .alert-success { background: #e6f4ea; border-color: #b7dfbe; color: #1a4d2e; }
        .alert-danger  { background: #fde8e0; border-color: #e8bdb0; color: #4B2E2B; }

        /* ── DataTables Overrides ─────────────────────────────── */
        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            border-color: #d0b8a8;
            border-radius: 6px;
            padding: 4px 10px;
        }
        .dataTables_wrapper .dataTables_filter input:focus,
        .dataTables_wrapper .dataTables_length select:focus {
            border-color: var(--crimson);
            box-shadow: 0 0 0 0.15rem rgba(140,90,60,0.18);
            outline: none;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: var(--crimson) !important;
            border-color: var(--crimson) !important;
            color: #FFF8F0 !important;
            border-radius: 6px;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #f5e8d8 !important;
            border-color: #d4b896 !important;
            color: var(--burgundy) !important;
            border-radius: 6px;
        }

        /* ── Pagination ───────────────────────────────────────── */
        .pagination .page-item.active .page-link {
            background-color: var(--crimson);
            border-color: var(--crimson);
            color: #FFF8F0;
        }
        .pagination .page-link {
            color: var(--crimson);
        }
        .pagination .page-link:hover {
            background-color: #f5e8d8;
            border-color: #d4b896;
            color: var(--burgundy);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-admin sticky-top">
    <div class="container-fluid px-4">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
            </svg>
            Candlekeep Admin
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav"
                aria-controls="adminNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a href="{{ route('admin.products.index') }}"
                       class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                        📦 Products
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.categories.index') }}"
                       class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        📁 Categories
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.users.index') }}"
                       class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        👥 Users
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.reviews.index') }}"
                       class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                        ⭐ Reviews
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.orders.index') }}"
                       class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        🧾 Orders
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.reports.index') }}"
                       class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                        📊 Reports
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link">🛍 Shop</a>
                </li>
                <li class="nav-item ms-lg-2">
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="nav-link btn btn-link border-0 p-0 text-decoration-none"
                                style="color:var(--cream)!important;font-family:'Inter',sans-serif;font-weight:500;font-size:0.91rem;">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="py-4 main-content">
    <div class="container-fluid px-4">
        @if (session('success'))
            <div class="alert alert-success py-2 mb-3 rounded-3 shadow-sm">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger py-2 mb-3 rounded-3 shadow-sm">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
@stack('scripts')
</body>
</html>
