<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Candlekeep Bookstore')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Georgia:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --maroon:    #6b0f1a;
            --maroon-dk: #4e0b13;
            --maroon-lt: #8c1525;
            --cream:     #fdf8ee;
            --cream-dk:  #f5edda;
            --white:     #ffffff;
            --text-dark: #2c1a1d;
        }

        body {
            background-color: var(--cream);
            color: var(--text-dark);
            font-family: 'Lucida Grande', 'Lucida Sans Unicode', 'Lucida Sans', Geneva, sans-serif;
            font-size: 0.97rem;
        }

        h1, h2, h3, h4, h5, h6,
        .navbar-brand,
        .btn,
        .card-title,
        .breadcrumb-item.active {
            font-family: Georgia, 'Times New Roman', serif;
        }

        /* Navbar */
        .navbar-maroon { background-color: var(--maroon); }
        .navbar-maroon .navbar-brand { color: var(--cream) !important; letter-spacing: 0.04em; }
        .navbar-maroon .nav-link { color: rgba(255,245,235,0.88) !important; transition: color .2s; }
        .navbar-maroon .nav-link:hover { color: var(--cream) !important; }

        /* Cards */
        .card { border: 1px solid #e8dfd0; border-radius: 0.6rem; background: var(--white); }
        .card-header { background: var(--cream-dk); border-bottom: 1px solid #e0d3be; }

        /* Buttons */
        .btn-maroon { background-color: var(--maroon); border-color: var(--maroon); color: var(--cream); }
        .btn-maroon:hover, .btn-maroon:focus { background-color: var(--maroon-dk); border-color: var(--maroon-dk); color: var(--cream); }
        .btn-earth { background-color: var(--maroon); border-color: var(--maroon); color: var(--cream); }
        .btn-earth:hover { background-color: var(--maroon-dk); border-color: var(--maroon-dk); color: var(--cream); }
        .btn-outline-maroon { border-color: var(--maroon); color: var(--maroon); }
        .btn-outline-maroon:hover { background-color: var(--maroon); color: var(--cream); }

        /* Hero */
        .hero-earth {
            background: linear-gradient(135deg, var(--maroon-dk) 0%, var(--maroon) 60%, var(--maroon-lt) 100%);
            color: var(--cream);
        }

        /* Text helpers */
        .text-earth, .text-maroon { color: var(--maroon) !important; }

        /* Footer */
        .footer-earth { background-color: var(--maroon); color: var(--cream-dk); }

        /* Alerts */
        .alert-success { background: #e6f4ea; border-color: #b7dfbe; color: #1a4d2e; }

        /* Badges */
        .badge.bg-primary { background-color: var(--maroon) !important; }

        /* Inputs */
        .form-control:focus, .form-select:focus {
            border-color: var(--maroon-lt);
            box-shadow: 0 0 0 0.2rem rgba(107,15,26,0.15);
        }

        /* Price text */
        .text-primary { color: var(--maroon) !important; }

        /* Product card image */
        .product-thumb { height: 220px; object-fit: cover; width: 100%; }

        /* Hover lift on cards */
        .card-hover { transition: transform .2s, box-shadow .2s; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(107,15,26,0.12); }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-maroon">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">📚 Candlekeep Bookstore</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Products</a></li>
                @auth
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cart.index') }}">
                            🛒 Cart
                            @php
                                $cartItems = session('cart', []);
                                $cartCount = array_sum(array_column($cartItems, 'quantity'));
                            @endphp
                            @if($cartCount > 0)
                                <span class="badge bg-warning text-dark ms-1">{{ $cartCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('orders.index') }}">My Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('profile.edit') }}">Profile</a></li>
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('admin.products.index') }}">⚙ Admin</a></li>
                    @endif
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link border-0 p-0 text-decoration-none">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item">
                        <a class="btn btn-sm btn-maroon ms-2 px-3" href="{{ route('register') }}">Register</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

@if(session('success'))
    <div class="container mt-3">
        <div class="alert alert-success mb-0 py-2">{{ session('success') }}</div>
    </div>
@endif
@if(session('error'))
    <div class="container mt-3">
        <div class="alert alert-danger mb-0 py-2">{{ session('error') }}</div>
    </div>
@endif

@yield('content')

<footer class="footer-earth py-4 mt-5">
    <div class="container text-center">
        <small>&copy; {{ date('Y') }} Candlekeep Bookstore. All rights reserved.</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
@stack('scripts')
</body>
</html>
