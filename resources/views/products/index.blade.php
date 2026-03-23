@extends('layouts.app')

@section('title', 'All Books – Candlekeep Bookstore')

@push('styles')
<style>
.products-header {
    background: linear-gradient(135deg, var(--burgundy) 0%, var(--crimson) 100%);
    padding: 48px 0 40px;
    color: var(--cream);
}
.products-header h1 {
    font-size: clamp(1.6rem, 3vw, 2.4rem);
    color: var(--cream);
}
.products-header .tagline { color: var(--parchment); font-size: 0.97rem; }

.ck-book-card {
    background: var(--cream);
    border: 1.5px solid var(--parchment);
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    height: 100%;
}
.ck-book-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 36px rgba(109,35,35,0.15) !important;
}
.ck-book-card .cover-wrap { height: 230px; overflow: hidden; background: #e8d9c0; }
.ck-book-card .cover-wrap img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease; }
.ck-book-card:hover .cover-wrap img { transform: scale(1.05); }
.ck-book-card .card-body { padding: 16px; flex: 1; display: flex; flex-direction: column; }
.ck-book-card .book-title {
    font-family: 'Playfair Display', serif;
    font-weight: 700;
    color: var(--burgundy);
    font-size: 0.97rem;
    line-height: 1.35;
    margin-bottom: 3px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.ck-book-card .book-author { color: var(--crimson); font-size: 0.82rem; font-weight: 500; }
.ck-book-card .book-price { font-weight: 700; color: var(--crimson); font-size: 1.05rem; }
.ck-book-card .btn-view {
    background: var(--crimson);
    color: var(--cream);
    font-size: 0.82rem;
    font-weight: 600;
    border: none;
    border-radius: 20px;
    padding: 5px 14px;
    transition: all 0.2s ease;
    text-decoration: none;
}
.ck-book-card .btn-view:hover {
    background: var(--burgundy);
    transform: translateY(-1px);
}
.ck-book-card .book-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-top: 1px solid var(--parchment);
    padding-top: 10px;
    margin-top: auto;
}
</style>
@endpush

@section('content')
<div class="products-header">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb mb-0" style="font-size:0.83rem;">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color:var(--parchment);">Home</a></li>
                <li class="breadcrumb-item active" style="color:var(--cream);">All Books</li>
            </ol>
        </nav>
        <h1 class="mb-1">All Books</h1>
        <p class="tagline mb-0">Browse our complete collection of carefully curated titles.</p>
    </div>
</div>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-7">
            <form action="{{ route('products.search') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="q" class="form-control"
                       placeholder="Search books…" value="{{ request('q') }}">
                <button type="submit" class="btn btn-crimson px-4">Search</button>
            </form>
        </div>
    </div>

    @if ($products->isEmpty())
        <div class="text-center py-5" style="background:var(--cream);border:2px dashed var(--parchment);border-radius:16px;">
            <span style="font-size:3.5rem;display:block;margin-bottom:12px;opacity:0.4;">📭</span>
            <h3 style="color:var(--burgundy);font-family:'Playfair Display',serif;">No books found.</h3>
            <p style="color:var(--text-muted);">Try a different search term.</p>
            <a href="{{ route('products.index') }}" class="btn btn-outline-crimson mt-1 px-4 rounded-pill">View all books</a>
        </div>
    @else
        <div class="row g-4">
            @foreach ($products as $product)
                @php
                    $cover = $product->photos->firstWhere('is_cover', true) ?? $product->photos->first();
                @endphp
                <div class="col-6 col-md-4 col-lg-3 d-flex reveal">
                    <div class="ck-book-card w-100">
                        <div class="cover-wrap">
                            @if ($cover)
                                <img src="{{ asset('storage/'.$cover->path) }}" alt="{{ $product->title }}">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="opacity:0.35; color:var(--burgundy);">
                                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                                </div>
                            @endif
                        </div>
                        <div class="card-body">
                            <span class="badge rounded-pill mb-1"
                                  style="background:rgba(163,29,29,0.1);color:var(--crimson);font-size:0.72rem;">
                                {{ optional($product->category)->name ?? 'Uncategorized' }}
                            </span>
                            <h5 class="book-title">{{ $product->title }}</h5>
                            <p class="book-author mb-2">{{ optional($product->brand)->name ?? 'Unknown Author' }}</p>
                            <div class="book-footer">
                                <span class="book-price">₱{{ number_format($product->price, 2) }}</span>
                                <a href="{{ route('products.show', $product) }}" class="btn-view">View →</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $products->links() }}</div>
    @endif
</div>
@endsection
