<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Candlekeep Bookstore')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        /* ── Color Palette ─────────────────────────────────────── */
        :root {
            --cream:      #FFF8F0;
            --parchment:  #C08552;
            --crimson:    #8C5A3C;
            --burgundy:   #4B2E2B;
            --text-dark:  #2a1a14;
            --text-muted: #7a5c4a;
            --shadow-warm: rgba(75,46,43,0.12);
            --shadow-deep: rgba(75,46,43,0.22);
        }

        /* ── Base ─────────────────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; }

        body {
            background-color: var(--cream);
            color: var(--text-dark);
            font-family: 'Inter', sans-serif;
            font-size: 0.96rem;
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

        /* ── Navbar ─────────────────────────────────────────────  */
        .navbar-candlekeep {
            background-color: var(--burgundy);
            min-height: 68px;
            border-bottom: 2px solid var(--crimson);
            box-shadow: 0 4px 18px var(--shadow-deep);
        }
        .navbar-candlekeep .navbar-brand {
            color: var(--cream) !important;
            font-size: 1.35rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            transition: opacity 0.2s;
        }
        .navbar-candlekeep .navbar-brand:hover { opacity: 0.88; }

        .navbar-candlekeep .nav-link {
            color: var(--cream) !important;
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            font-size: 0.93rem;
            padding: 6px 2px !important;
            margin: 0 10px;
            position: relative;
            transition: color 0.2s;
        }
        .navbar-candlekeep .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0;
            width: 100%; height: 2px;
            background: var(--parchment);
            transform: scaleX(0);
            transform-origin: left center;
            transition: transform 0.28s ease;
        }
        .navbar-candlekeep .nav-link:hover::after,
        .navbar-candlekeep .nav-link.active::after { transform: scaleX(1); }
        .navbar-candlekeep .nav-link.active { color: var(--parchment) !important; }

        .navbar-candlekeep .btn-register {
            background: var(--crimson);
            border: none;
            color: var(--cream);
            font-weight: 600;
            font-size: 0.88rem;
            border-radius: 8px;
            padding: 7px 18px;
            transition: all 0.2s ease;
        }
        .navbar-candlekeep .btn-register:hover {
            background: #6e4430;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px var(--shadow-warm);
        }

        /* ── Buttons ──────────────────────────────────────────── */
        .btn-crimson {
            background-color: var(--crimson);
            border-color: var(--crimson);
            color: var(--cream);
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .btn-crimson:hover, .btn-crimson:focus {
            background-color: var(--burgundy);
            border-color: var(--burgundy);
            color: var(--cream);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px var(--shadow-warm);
        }
        .btn-outline-crimson {
            border: 2px solid var(--crimson);
            color: var(--crimson);
            font-weight: 600;
            background: transparent;
            transition: all 0.2s ease;
        }
        .btn-outline-crimson:hover {
            background: var(--crimson);
            color: var(--cream);
            transform: translateY(-2px);
        }
        /* legacy aliases */
        .btn-maroon  { background-color: var(--crimson); border-color: var(--crimson); color: #FFF8F0; }
        .btn-maroon:hover { background-color: var(--burgundy); border-color: var(--burgundy); color: #FFF8F0; transform: translateY(-2px); }
        .btn-earth   { background-color: var(--crimson); border-color: var(--crimson); color: #FFF8F0; transition: all 0.2s ease; }
        .btn-earth:hover { background-color: var(--burgundy); border-color: var(--burgundy); color: #FFF8F0; transform: translateY(-2px); box-shadow: 0 6px 16px var(--shadow-warm); }
        .btn-outline-earth { border: 2px solid var(--crimson); color: var(--crimson); font-weight: 600; background: transparent; transition: all 0.2s ease; }
        .btn-outline-earth:hover { background: var(--crimson); color: #FFF8F0; transform: translateY(-2px); }
        .btn-outline-maroon { border-color: var(--crimson); color: var(--crimson); transition: all 0.2s ease; }
        .btn-outline-maroon:hover { background: var(--crimson); color: #FFF8F0; }

        /* ── Cards ────────────────────────────────────────────── */
        .card {
            border: 1px solid var(--parchment);
            border-radius: 10px;
            background: var(--cream);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover, .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 32px var(--shadow-warm) !important;
        }
        .card-header {
            background: #f5e8d8;
            border-bottom: 1px solid #d4b896;
        }

        /* ── Form Inputs ──────────────────────────────────────── */
        .form-control, .form-select {
            background: var(--cream);
            border-color: var(--parchment);
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--crimson);
            box-shadow: 0 0 0 0.2rem rgba(140,90,60,0.18);
            background: #fff;
        }

        /* ── Hero ─────────────────────────────────────────────── */
        .hero-earth {
            background: linear-gradient(135deg, var(--burgundy) 0%, #6e4430 55%, var(--crimson) 100%);
            color: var(--cream);
        }

        /* ── Text Helpers ─────────────────────────────────────── */
        .text-earth, .text-maroon { color: var(--crimson) !important; }
        .text-burgundy { color: var(--burgundy) !important; }
        .text-parchment { color: var(--parchment) !important; }

        /* ── Alerts ───────────────────────────────────────────── */
        .alert-success { background: #e6f4ea; border-color: #b7dfbe; color: #1a4d2e; }

        /* ── Badges ───────────────────────────────────────────── */
        .badge.bg-primary { background-color: var(--crimson) !important; }

        /* ── Product Thumb ────────────────────────────────────── */
        .product-thumb { height: 220px; object-fit: cover; width: 100%; }

        /* ── Line Clamp ───────────────────────────────────────── */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* ── Footer ───────────────────────────────────────────── */
        .site-footer {
            background-color: var(--burgundy);
            border-top: 3px solid var(--crimson);
            color: var(--parchment);
            padding: 56px 0 0;
        }
        .site-footer h5 {
            color: var(--cream);
            font-family: 'Playfair Display', serif;
            font-size: 1.05rem;
            letter-spacing: 0.04em;
            margin-bottom: 1rem;
        }
        .site-footer a {
            color: var(--parchment);
            text-decoration: none;
            font-size: 0.92rem;
            position: relative;
            transition: color 0.2s;
        }
        .site-footer a::after {
            content: '';
            position: absolute;
            bottom: -1px; left: 0;
            width: 100%; height: 1px;
            background: #fff;
            transform: scaleX(0);
            transform-origin: left center;
            transition: transform 0.25s ease;
        }
        .site-footer a:hover { color: #fff; }
        .site-footer a:hover::after { transform: scaleX(1); }
        .site-footer ul { list-style: none; padding: 0; margin: 0; }
        .site-footer ul li { margin-bottom: 0.55rem; }
        .site-footer .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: 40px;
            padding: 18px 0;
            text-align: center;
        }
        .site-footer .footer-bottom small { color: var(--parchment); font-size: 0.83rem; }

        /* ── Scroll Reveal Animation ──────────────────────────── */
        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.55s ease, transform 0.55s ease;
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ── Price / Primary Color ────────────────────────────── */
        .text-primary { color: var(--crimson) !important; }
    </style>
    @stack('styles')
</head>
<body>

{{-- ══════════════════ NAVBAR ══════════════════ --}}
<nav class="navbar navbar-expand-lg navbar-dark navbar-candlekeep sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="navbar-logo-icon">
                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
            </svg>
            Candlekeep
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav"
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Browse Books</a>
                </li>
                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('cart.*') ? 'active' : '' }}" href="{{ route('cart.index') }}">
                            🛒 Cart
                            @php
                                $cartItems = session('cart', []);
                                $cartCount = array_sum(array_column($cartItems, 'quantity'));
                            @endphp
                            @if($cartCount > 0)
                                <span class="badge text-dark ms-1" style="background:var(--parchment);font-size:0.72rem;">{{ $cartCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">My Orders</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">Profile</a>
                    </li>
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">⚙ Admin</a>
                        </li>
                    @endif
                    <li class="nav-item ms-lg-2">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link border-0 p-0 text-decoration-none" style="color:var(--cream)!important;font-family:'Inter',sans-serif;font-weight:500;font-size:0.93rem;">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn-register" href="{{ route('register') }}">Register</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

{{-- Flash Messages --}}
@if(session('success'))
    <div class="container mt-3">
        <div class="alert alert-success mb-0 py-2 rounded-3 shadow-sm">{{ session('success') }}</div>
    </div>
@endif
@if(session('error'))
    <div class="container mt-3">
        <div class="alert alert-danger mb-0 py-2 rounded-3 shadow-sm">{{ session('error') }}</div>
    </div>
@endif

<main class="main-content">
@yield('content')
</main>

{{-- ══════════════════ FOOTER ══════════════════ --}}
<footer class="site-footer mt-5">
    <div class="container">
        <div class="row g-5">
            {{-- About --}}
            <div class="col-md-4">
                <h5 class="d-flex align-items-center gap-2">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
                    </svg>
                    Candlekeep Bookstore
                </h5>
                <p style="color:var(--parchment);font-size:0.9rem;line-height:1.7;">
                    A curated haven for book lovers. We believe every reader deserves the perfect book, and a warm place to discover it.
                </p>
            </div>
            {{-- Quick Links --}}
            <div class="col-md-4">
                <h5>Quick Links</h5>
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('products.index') }}">Browse Books</a></li>
                    @auth
                        <li><a href="{{ route('cart.index') }}">My Cart</a></li>
                        <li><a href="{{ route('orders.index') }}">My Orders</a></li>
                        <li><a href="{{ route('profile.edit') }}">My Profile</a></li>
                    @else
                        <li><a href="{{ route('login') }}">Login</a></li>
                        <li><a href="{{ route('register') }}">Register</a></li>
                    @endauth
                </ul>
            </div>
            {{-- Contact --}}
            <div class="col-md-4">
                <h5>Contact</h5>
                <ul>
                    <li style="color:var(--parchment);font-size:0.92rem;">📍 Paranaque City, Metro Manila, Philippines</li>
                    <li style="color:var(--parchment);font-size:0.92rem;">📧 <a href="mailto:contactus@candlekeep.com">contactus@candlekeep.com</a></li>
                    <li style="color:var(--parchment);font-size:0.92rem;">🕐 Mon-Sat: 9am - 8pm</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <small>&copy; {{ date('Y') }} Candlekeep Bookstore. All rights reserved.</small>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

{{-- Scroll Reveal --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const revealEls = document.querySelectorAll('.reveal');
    if (!revealEls.length) return;
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, i) => {
            if (entry.isIntersecting) {
                setTimeout(() => entry.target.classList.add('visible'), i * 80);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });
    revealEls.forEach(el => observer.observe(el));
});
</script>

@stack('scripts')
</body>
</html>
