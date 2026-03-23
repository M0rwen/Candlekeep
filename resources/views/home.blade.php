@extends('layouts.app')

@section('title', 'Candlekeep Bookstore – Discover Your Next Read')

@push('styles')
<style>
/* ── Hero ────────────────────────────────────────────────── */
.ck-hero {
    background: linear-gradient(135deg, var(--burgundy) 0%, #7a1a1a 55%, var(--crimson) 100%);
    position: relative;
    overflow: hidden;
    padding: 96px 0 80px;
    color: var(--cream);
}
/* linen texture overlay */
.ck-hero::before {
    content: '';
    position: absolute; inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='300'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='300' height='300' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
    opacity: 0.18;
    pointer-events: none;
}

/* ── Hero text animations ─────────────────────────────────── */
@keyframes heroFadeUp {
    from { opacity: 0; transform: translateY(30px); }
    to   { opacity: 1; transform: translateY(0); }
}
.hero-heading  { animation: heroFadeUp 0.7s 0.1s ease both; }
.hero-tagline  { animation: heroFadeUp 0.7s 0.35s ease both; }
.hero-search   { animation: heroFadeUp 0.7s 0.6s ease both; }

.ck-hero h1 {
    font-size: clamp(2rem, 5vw, 3.2rem);
    font-weight: 700;
    color: var(--cream);
    line-height: 1.2;
    letter-spacing: -0.01em;
}
.ck-hero .tagline {
    color: var(--parchment);
    font-weight: 300;
    font-size: 1.15rem;
    font-family: 'Inter', sans-serif;
}

/* ── Hero Search Bar ─────────────────────────────────────── */
.hero-search-form .form-control {
    background: var(--cream);
    border: none;
    border-radius: 12px 0 0 12px;
    font-size: 1rem;
    padding: 14px 20px;
    box-shadow: none;
}
.hero-search-form .form-control:focus {
    border-color: var(--crimson);
    box-shadow: 0 0 0 3px rgba(163,29,29,0.25);
}
.hero-search-form .btn-search {
    background: var(--crimson);
    color: var(--cream);
    font-weight: 600;
    border: none;
    border-radius: 0 12px 12px 0;
    padding: 14px 28px;
    font-size: 1rem;
    transition: all 0.2s ease;
}
.hero-search-form .btn-search:hover {
    background: var(--burgundy);
    transform: none;
    box-shadow: none;
}

/* ── Hero Carousel ───────────────────────────────────────── */
@keyframes slideCarousel {
    0% { transform: translateX(0); }
    100% { transform: translateX(calc(-50%)); }
}
.hero-carousel-container {
    overflow: hidden;
    white-space: nowrap;
    position: relative;
    padding: 20px 0;
    margin-top: 3rem;
}
.hero-carousel-container::before,
.hero-carousel-container::after {
    content: '';
    position: absolute;
    top: 0;
    width: 80px;
    height: 100%;
    z-index: 2;
    pointer-events: none;
}
.hero-carousel-container::before {
    left: 0;
    background: linear-gradient(to right, var(--burgundy) 0%, transparent 100%);
}
.hero-carousel-container::after {
    right: 0;
    background: linear-gradient(to left, var(--burgundy) 0%, transparent 100%);
}
.hero-carousel-track {
    display: flex;
    gap: 1.5rem;
    animation: slideCarousel 40s linear infinite;
    width: max-content;
}
.hero-carousel-track:hover {
    animation-play-state: paused;
}
.hero-carousel-item {
    width: 140px;
    height: 200px;
    border-radius: 8px;
    overflow: hidden;
    position: relative;
    box-shadow: 0 8px 16px rgba(0,0,0,0.25);
    transition: transform 0.3s ease;
    background: var(--cream);
    flex-shrink: 0;
}
.hero-carousel-item:hover {
    transform: translateY(-8px);
}
.hero-carousel-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.hero-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--parchment), #e0ad83);
    color: var(--burgundy);
    padding: 10px;
    text-align: center;
    white-space: normal;
}
.hero-placeholder svg {
    margin-bottom: 8px;
    opacity: 0.8;
}

/* ── Showcase Carousel ───────────────────────────────────── */
.showcase-section {
    background: var(--cream);
    padding: 60px 0 20px;
    overflow: hidden;
}
.showcase-header {
    text-align: center;
    margin-bottom: 30px;
}
.showcase-header h2 {
    color: var(--burgundy);
    font-size: 2rem;
    font-weight: 700;
    font-family: 'Playfair Display', serif;
}
.showcase-carousel-container {
    overflow: hidden;
    position: relative;
    white-space: nowrap;
    padding: 20px 0 40px;
}
.showcase-carousel-track {
    display: flex;
    gap: 2rem;
    animation: slideCarousel 50s linear infinite;
    width: max-content;
}
.showcase-carousel-track:hover {
    animation-play-state: paused;
}
.showcase-card {
    width: 260px;
    white-space: normal;
    background: #fff;
    border: 1px solid var(--parchment);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    transition: transform 0.3s ease, box-shadow 0.3s;
    text-decoration: none;
    color: inherit;
    display: flex;
    flex-direction: column;
    flex-shrink: 0;
}
.showcase-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 16px 24px rgba(109,35,35,0.12);
    color: inherit;
}
.showcase-card .cover-wrap {
    height: 300px;
    width: 100%;
    background: #fdfaf5;
}
.showcase-info {
    padding: 16px;
    display: flex;
    flex-direction: column;
    flex: 1;
}
.showcase-info .title {
    font-family: 'Playfair Display', serif;
    font-weight: 700;
    color: var(--burgundy);
    font-size: 1.1rem;
    margin-bottom: 4px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.showcase-info .author {
    color: var(--crimson);
    font-size: 0.85rem;
    margin-bottom: 12px;
}
.showcase-info .price {
    margin-top: auto;
    font-weight: 700;
    color: var(--crimson);
    font-size: 1.15rem;
}

/* ── Filters sidebar ─────────────────────────────────────── */
#ck-filters {
    background: var(--parchment);
    border-radius: 12px;
    padding: 24px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.07);
    position: sticky;
    top: 84px;
    z-index: 9;
}
#ck-filters .filter-label {
    color: var(--burgundy);
    font-weight: 700;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.07em;
    margin-bottom: 0.4rem;
    display: block;
}
#ck-filters .form-control,
#ck-filters .form-select {
    background: var(--cream);
    border: 1.5px solid #cbb891;
    font-size: 0.9rem;
}
#ck-filters .form-control:focus,
#ck-filters .form-select:focus {
    border-color: var(--crimson);
    box-shadow: 0 0 0 0.15rem rgba(163,29,29,0.18);
}
#ck-filters h3 {
    color: var(--burgundy);
    font-size: 1.05rem;
    margin-bottom: 1.2rem;
    border-bottom: 2px solid #cbb891;
    padding-bottom: 0.6rem;
}
.btn-apply-filters {
    background: var(--crimson);
    color: var(--cream);
    border: none;
    border-radius: 8px;
    font-weight: 600;
    width: 100%;
    padding: 9px;
    transition: all 0.2s ease;
}
.btn-apply-filters:hover {
    background: var(--burgundy);
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(109,35,35,0.2);
}

/* ── Book Cards ─────────────────────────────────────────── */
.ck-book-card {
    background: var(--cream);
    border: 1.5px solid var(--parchment);
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    height: 100%;
}
.ck-book-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 36px rgba(109,35,35,0.16) !important;
}
.ck-book-card .cover-wrap {
    height: 240px;
    overflow: hidden;
    background: #e8d9c0;
    position: relative;
}
.ck-book-card .cover-wrap img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}
.ck-book-card:hover .cover-wrap img { transform: scale(1.05); }
.ck-book-card .card-body { padding: 18px 18px 14px; flex: 1; display: flex; flex-direction: column; }
.ck-book-card .book-title {
    font-family: 'Playfair Display', serif;
    font-weight: 700;
    color: var(--burgundy);
    font-size: 1rem;
    line-height: 1.35;
    margin-bottom: 4px;
}
.ck-book-card .book-author {
    color: var(--crimson);
    font-size: 0.84rem;
    font-weight: 500;
    margin-bottom: 8px;
}
.ck-book-card .book-desc {
    font-size: 0.83rem;
    color: #6b5050;
    line-height: 1.5;
    flex: 1;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin-bottom: 12px;
}
.ck-book-card .book-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-top: 1px solid var(--parchment);
    padding-top: 10px;
    margin-top: auto;
}
.ck-book-card .book-price {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--crimson);
}
.ck-book-card .btn-view {
    background: var(--crimson);
    color: var(--cream);
    font-size: 0.82rem;
    font-weight: 600;
    border: none;
    border-radius: 20px;
    padding: 6px 16px;
    transition: all 0.2s ease;
    text-decoration: none;
}
.ck-book-card .btn-view:hover {
    background: var(--burgundy);
    transform: translateY(-1px);
}

/* ── Empty Bookshelf ─────────────────────────────────────── */
@keyframes shelfSway {
    0%, 100% { transform: rotate(-1deg); }
    50%       { transform: rotate(1deg); }
}
.empty-shelf-icon {
    animation: shelfSway 3s ease-in-out infinite;
    display: inline-block;
}
.empty-state {
    background: var(--cream);
    border: 2px dashed var(--parchment);
    border-radius: 16px;
    padding: 64px 32px;
    text-align: center;
}
.empty-state h3 {
    color: var(--burgundy);
    font-family: 'Playfair Display', serif;
    font-size: 1.4rem;
    margin-top: 16px;
}
.empty-state p { color: #7a5c5c; }
</style>
@endpush

@section('content')

{{-- ══════════════════ HERO ══════════════════ --}}
<header class="ck-hero">
    <div class="container position-relative z-1">
        <div class="row align-items-center mb-4">
            <div class="col-lg-12 text-center">
                <h1 class="hero-heading">Welcome to<br>Candlekeep Bookstore</h1>
                <p class="tagline hero-tagline mt-3 mb-5 mx-auto" style="max-width: 600px;">
                    Discover your next favourite read. Curated books for every kind of reader, from timeless classics to hidden gems.
                </p>
                <div class="hero-search d-flex justify-content-center">
                    <form action="{{ route('home') }}" method="GET"
                          class="d-flex hero-search-form"
                          style="max-width: 560px; width: 100%;">
                        <input type="text" name="search"
                               class="form-control form-control-lg"
                               placeholder="Search by title, author, or category…"
                               value="{{ request('search') }}">
                        <button type="submit" class="btn-search">Search</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Auto-scrolling Book Carousel -->
        <div class="hero-carousel-container hero-search">
            <div class="hero-carousel-track" style="gap: 0;">
                <div class="d-flex" style="gap: 1.5rem; padding-right: 1.5rem;">
                    @if(count($products->items()) > 0)
                        @for($i=0; $i < 4; $i++)
                            @foreach($products->items() as $product)
                                <a href="{{ route('products.show', $product) }}" class="hero-carousel-item" aria-label="{{ $product->title }}">
                                    @php $c = $product->photos->firstWhere('is_cover', true) ?? $product->photos->first(); @endphp
                                    @if($c)
                                        <img src="{{ asset('storage/'.$c->path) }}" alt="{{ $product->title }}" loading="lazy">
                                    @else
                                        <div class="hero-placeholder">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                                        </div>
                                    @endif
                                </a>
                            @endforeach
                        @endfor
                    @endif
                </div>
                <div class="d-flex" style="gap: 1.5rem; padding-right: 1.5rem;">
                    @if(count($products->items()) > 0)
                        @for($i=0; $i < 4; $i++)
                            @foreach($products->items() as $product)
                                <a href="{{ route('products.show', $product) }}" class="hero-carousel-item" aria-label="{{ $product->title }}">
                                    @php $c = $product->photos->firstWhere('is_cover', true) ?? $product->photos->first(); @endphp
                                    @if($c)
                                        <img src="{{ asset('storage/'.$c->path) }}" alt="{{ $product->title }}" loading="lazy">
                                    @else
                                        <div class="hero-placeholder">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                                        </div>
                                    @endif
                                </a>
                            @endforeach
                        @endfor
                    @endif
                </div>
            </div>
        </div>
    </div>
</header>

{{-- ══════════════════ SHOWCASE CAROUSEL ══════════════════ --}}
<section class="showcase-section">
    <div class="container-fluid px-0">
        <div class="showcase-header">
            <h2>Our Collection</h2>
            <p style="color:var(--text-muted);">Explore our latest and most popular selections sliding endlessly.</p>
        </div>
        <div class="showcase-carousel-container">
            <div class="showcase-carousel-track" style="gap: 0;">
                <div class="d-flex" style="gap: 2rem; padding-right: 2rem;">
                    @if(count($products->items()) > 0)
                        @for($i=0; $i < 3; $i++)
                            @foreach($products->items() as $product)
                                <a href="{{ route('products.show', $product) }}" class="showcase-card">
                                    <div class="cover-wrap">
                                        @php $c = $product->photos->firstWhere('is_cover', true) ?? $product->photos->first(); @endphp
                                        @if($c)
                                            <img src="{{ asset('storage/'.$c->path) }}" alt="{{ $product->title }}" loading="lazy">
                                        @else
                                            <div class="hero-placeholder w-100 h-100">
                                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                                                <span class="small fw-semibold mt-2">{{ Str::limit($product->title, 20) }}</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="showcase-info">
                                        <h3 class="title" title="{{ $product->title }}">{{ $product->title }}</h3>
                                        <div class="author">{{ optional($product->brand)->name ?? 'Unknown Author' }}</div>
                                        <div class="price">₱{{ number_format($product->price, 2) }}</div>
                                    </div>
                                </a>
                            @endforeach
                        @endfor
                    @endif
                </div>
                <div class="d-flex" style="gap: 2rem; padding-right: 2rem;">
                    @if(count($products->items()) > 0)
                        @for($i=0; $i < 3; $i++)
                            @foreach($products->items() as $product)
                                <a href="{{ route('products.show', $product) }}" class="showcase-card">
                                    <div class="cover-wrap">
                                        @php $c = $product->photos->firstWhere('is_cover', true) ?? $product->photos->first(); @endphp
                                        @if($c)
                                            <img src="{{ asset('storage/'.$c->path) }}" alt="{{ $product->title }}" loading="lazy">
                                        @else
                                            <div class="hero-placeholder w-100 h-100">
                                                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                                                <span class="small fw-semibold mt-2">{{ Str::limit($product->title, 20) }}</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="showcase-info">
                                        <h3 class="title" title="{{ $product->title }}">{{ $product->title }}</h3>
                                        <div class="author">{{ optional($product->brand)->name ?? 'Unknown Author' }}</div>
                                        <div class="price">₱{{ number_format($product->price, 2) }}</div>
                                    </div>
                                </a>
                            @endforeach
                        @endfor
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>


{{-- ══════════════════ BOOKS SECTION ══════════════════ --}}
<section id="featured" class="py-5" style="background:var(--cream);">
    <div class="container">
        <div class="row g-5">

            {{-- Filters Sidebar --}}
            <div class="col-lg-3 mb-4 mb-lg-0">
                <div id="ck-filters">
                    <h3>⧉ Filters</h3>
                    <form action="{{ route('home') }}" method="GET">
                        @if(request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif

                        <div class="mb-4">
                            <label class="filter-label">Price Range</label>
                            <div class="d-flex align-items-center gap-2">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text border-end-0" style="background:var(--cream);color:var(--burgundy);">₱</span>
                                    <input type="number" name="min_price" class="form-control border-start-0 ps-0"
                                           placeholder="Min" value="{{ request('min_price') }}" min="0">
                                </div>
                                <span style="color:var(--burgundy);">–</span>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text border-end-0" style="background:var(--cream);color:var(--burgundy);">₱</span>
                                    <input type="number" name="max_price" class="form-control border-start-0 ps-0"
                                           placeholder="Max" value="{{ request('max_price') }}" min="0">
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="filter-label">Category</label>
                            <select name="category_id" class="form-select form-select-sm">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="filter-label">Author / Brand</label>
                            <select name="brand_id" class="form-select form-select-sm">
                                <option value="">All Authors</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}" @selected(request('brand_id') == $brand->id)>
                                        {{ $brand->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn-apply-filters">Apply Filters</button>
                        @if(request()->anyFilled(['search','min_price','max_price','category_id','brand_id']))
                            <a href="{{ route('home') }}"
                               class="btn btn-outline-secondary btn-sm w-100 mt-2"
                               style="border-color:var(--parchment);color:var(--burgundy);">
                                Clear All
                            </a>
                        @endif
                    </form>
                </div>
            </div>

            {{-- Products Grid --}}
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold mb-0" style="color:var(--burgundy);font-size:1.5rem;">
                        @if(request('search'))
                            Results for "{{ request('search') }}"
                        @else
                            Discover Books
                        @endif
                    </h2>
                    <span class="badge rounded-pill px-3 py-2"
                          style="background:var(--parchment);color:var(--burgundy);font-size:0.83rem;font-weight:600;">
                        {{ $products->total() }} books
                    </span>
                </div>

                @if ($products->isEmpty())
                    <div class="empty-state">
                        <div class="empty-shelf-icon">
                            <svg width="110" height="80" viewBox="0 0 110 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="5"   y="56" width="100" height="8" rx="3" fill="#E5D0AC"/>
                                <rect x="5"   y="70" width="100" height="6" rx="3" fill="#C8A97A" opacity="0.6"/>
                                <!-- empty slots -->
                                <rect x="15"  y="30" width="18" height="26" rx="2" fill="#E5D0AC" opacity="0.4"/>
                                <rect x="38"  y="22" width="18" height="34" rx="2" fill="#E5D0AC" opacity="0.3"/>
                                <rect x="61"  y="28" width="18" height="28" rx="2" fill="#E5D0AC" opacity="0.4"/>
                                <rect x="84"  y="34" width="16" height="22" rx="2" fill="#E5D0AC" opacity="0.3"/>
                                <!-- question marks -->
                                <text x="22"  y="49" fill="#A31D1D" opacity="0.5" font-size="12" font-weight="bold">?</text>
                                <text x="45"  y="49" fill="#A31D1D" opacity="0.4" font-size="12" font-weight="bold">?</text>
                                <text x="68"  y="49" fill="#A31D1D" opacity="0.5" font-size="12" font-weight="bold">?</text>
                            </svg>
                        </div>
                        <h3>No books found on this shelf.</h3>
                        <p>Try adjusting your filters or clearing your search.</p>
                        <a href="{{ route('home') }}" class="btn btn-outline-crimson mt-2 px-4 py-2 rounded-pill">
                            View all books
                        </a>
                    </div>
                @else
                    <div class="row g-4 mb-5">
                        @foreach ($products as $product)
                            @php
                                $cover = $product->photos->firstWhere('is_cover', true) ?? $product->photos->first();
                            @endphp
                            <div class="col-md-6 col-xl-4 d-flex align-items-stretch reveal">
                                <div class="ck-book-card w-100">
                                    <div class="cover-wrap">
                                        @if ($cover)
                                            <img src="{{ asset('storage/'.$cover->path) }}"
                                                 alt="{{ $product->title }}">
                                        @else
                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="opacity:0.4; color:var(--burgundy);">
                                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                                            </div>
                                        @endif
                                        @if($product->stock <= 5 && $product->stock > 0)
                                            <span class="badge position-absolute top-0 end-0 m-2"
                                                  style="background:var(--parchment);color:var(--burgundy);">
                                                Only {{ $product->stock }} left
                                            </span>
                                        @elseif($product->stock <= 0)
                                            <span class="badge bg-danger position-absolute top-0 end-0 m-2">Out of Stock</span>
                                        @endif
                                    </div>
                                    <div class="card-body">
                                        <span class="badge rounded-pill mb-2"
                                              style="background:rgba(163,29,29,0.1);color:var(--crimson);font-size:0.75rem;font-weight:600;">
                                            {{ optional($product->category)->name ?? 'Uncategorized' }}
                                        </span>
                                        <h3 class="book-title line-clamp-2">{{ $product->title }}</h3>
                                        <p class="book-author">{{ optional($product->brand)->name ?? 'Unknown Author' }}</p>
                                        <p class="book-desc">
                                            {{ Str::limit($product->description, 100, '…') ?: 'No description available.' }}
                                        </p>
                                        <div class="book-footer">
                                            <span class="book-price">₱{{ number_format($product->price, 2) }}</span>
                                            <a href="{{ route('products.show', $product) }}" class="btn-view">View →</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($products->hasPages())
                        <div class="d-flex justify-content-center">
                            {{ $products->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</section>

@endsection
