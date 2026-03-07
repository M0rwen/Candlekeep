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
    <link href="https://fonts.googleapis.com/css2?family=Georgia:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --maroon:    #6b0f1a;
            --maroon-dk: #4e0b13;
            --cream:     #fdf8ee;
            --cream-dk:  #f5edda;
            --white:     #ffffff;
            --text-dark: #2c1a1d;
        }

        body {
            background-color: var(--cream);
            color: var(--text-dark);
            font-family: 'Lucida Grande', 'Lucida Sans Unicode', 'Lucida Sans', Geneva, sans-serif;
            font-size: 0.95rem;
        }

        h1, h2, h3, h4, h5, h6, .navbar-brand, .btn { font-family: Georgia, 'Times New Roman', serif; }

        .navbar-admin { background-color: var(--maroon); }
        .navbar-admin .navbar-brand { color: var(--cream) !important; letter-spacing: 0.04em; }
        .navbar-admin .nav-link { color: rgba(255,245,235,0.88) !important; transition: color .2s; }
        .navbar-admin .nav-link:hover { color: var(--cream) !important; }

        .card { border: 1px solid #e0d3be; border-radius: 0.6rem; background: var(--white); }
        .card-header { background: var(--cream-dk); border-bottom: 1px solid #e0d3be; }

        .btn-maroon { background-color: var(--maroon); border-color: var(--maroon); color: var(--cream); }
        .btn-maroon:hover { background-color: var(--maroon-dk); border-color: var(--maroon-dk); color: var(--cream); }
        .text-earth { color: var(--maroon) !important; }

        .table thead th { background: var(--cream-dk); color: var(--text-dark); }
        .badge.bg-success { background-color: #198754 !important; }
        .badge.bg-secondary { background-color: #6c757d !important; }

        .form-control:focus, .form-select:focus {
            border-color: #8c1525;
            box-shadow: 0 0 0 0.2rem rgba(107,15,26,0.15);
        }

        .sidebar-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: rgba(255,245,235,0.55);
            padding: 0.5rem 1rem 0.2rem;
        }

        .alert-success { background: #e6f4ea; border-color: #b7dfbe; color: #1a4d2e; }
        .alert-danger  { background: #fde8ea; border-color: #f5bec3; color: #6b0f1a; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-admin">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">📚 Candlekeep Admin</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav"
                aria-controls="adminNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a href="{{ route('admin.products.index') }}" class="nav-link">Products</a></li>
                <li class="nav-item">
                    <a href="{{ route('admin.categories.index') }}" class="nav-link text-white {{ request()->routeIs('admin.categories.*') ? 'active bg-white bg-opacity-10 fw-bold rounded' : '' }} ps-4 py-2 my-1">
                        <span class="d-inline-block" style="width: 25px;">📁</span> Categories
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.users.index') }}" class="nav-link text-white {{ request()->routeIs('admin.users.*') ? 'active bg-white bg-opacity-10 fw-bold rounded' : '' }} ps-4 py-2 my-1">
                        <span class="d-inline-block" style="width: 25px;">👥</span> Users
                    </a>
                </li>
                <li class="nav-item"><a href="{{ route('admin.reviews.index') }}" class="nav-link">Reviews</a></li>
                <li class="nav-item"><a href="{{ route('admin.orders.index') }}" class="nav-link">Orders</a></li>
                <li class="nav-item"><a href="{{ route('admin.reports.index') }}" class="nav-link">Reports</a></li>
                <li class="nav-item"><a href="{{ route('home') }}" class="nav-link">🛍 Shop</a></li>
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="nav-link btn btn-link border-0 p-0 text-decoration-none">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="py-4">
    <div class="container-fluid px-4">
        @if (session('success'))
            <div class="alert alert-success py-2 mb-3">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger py-2 mb-3">{{ session('error') }}</div>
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
