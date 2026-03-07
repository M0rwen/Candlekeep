@extends('layouts.app')

@section('title', 'Candlekeep Bookstore')

@section('content')
<header class="hero-earth py-5 position-relative overflow-hidden">
    <div class="container position-relative z-1">
        <div class="row align-items-center">
            <div class="col-lg-7 text-center text-lg-start">
                <h1 class="display-5 fw-bold mb-3">Welcome to Candlekeep Bookstore</h1>
                <p class="lead mb-4 opacity-90">Discover your next favourite read. Curated books for every reader.</p>
                
                {{-- MP8 Search Bar --}}
                <form action="{{ route('home') }}" method="GET" class="d-flex mx-auto mx-lg-0" style="max-width: 500px;">
                    <input type="text" name="search" class="form-control form-control-lg border-0 rounded-end-0 shadow-sm" placeholder="Search by title, author, or category..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-maroon btn-lg rounded-start-0 shadow-sm px-4">
                        Search
                    </button>
                </form>
                
            </div>
            <div class="col-lg-5 text-center d-none d-lg-block">
                <span class="display-1 opacity-25" style="font-size: 8rem;">📚</span>
            </div>
        </div>
    </div>
</header>

<section id="featured" class="py-5 bg-light">
    <div class="container">
        <div class="row">
            {{-- MP6 Filtering Sidebar --}}
            <div class="col-lg-3 mb-5 mb-lg-0">
                <div class="card shadow-sm border-0 sticky-top" style="top: 2rem; z-index: 10;">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                        <h3 class="h5 fw-bold text-earth d-flex align-items-center gap-2">
                            <span>⧉</span> Filters
                        </h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('home') }}" method="GET">
                            <!-- Preserve search query if exists -->
                            @if(request('search'))
                                <input type="hidden" name="search" value="{{ request('search') }}">
                            @endif

                            <div class="mb-4">
                                <label class="form-label fw-bold small text-uppercase text-muted">Price Range</label>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light border-end-0 text-muted">₱</span>
                                        <input type="number" name="min_price" class="form-control border-start-0 ps-0" placeholder="Min" value="{{ request('min_price') }}" min="0">
                                    </div>
                                    <span class="text-muted">-</span>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light border-end-0 text-muted">₱</span>
                                        <input type="number" name="max_price" class="form-control border-start-0 ps-0" placeholder="Max" value="{{ request('max_price') }}" min="0">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold small text-uppercase text-muted">Category</label>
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
                                <label class="form-label fw-bold small text-uppercase text-muted">Author / Brand</label>
                                <select name="brand_id" class="form-select form-select-sm">
                                    <option value="">All Authors</option>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}" @selected(request('brand_id') == $brand->id)>
                                            {{ $brand->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-earth btn-sm">Apply Filters</button>
                                @if(request()->anyFilled(['search', 'min_price', 'max_price', 'category_id', 'brand_id']))
                                    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">Clear All</a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Products Grid --}}
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h4 text-earth fw-bold mb-0">
                        @if(request('search'))
                            Search Results for "{{ request('search') }}"
                        @else
                            Discover Books
                        @endif
                    </h2>
                    <span class="text-muted font-monospace small">{{ $products->total() }} results</span>
                </div>

                @if ($products->isEmpty())
                    <div class="text-center py-5 bg-white rounded shadow-sm border">
                        <span class="display-1 opacity-25 d-block mb-3">🔍</span>
                        <h3 class="h5 text-muted mb-2">No books found matching your criteria.</h3>
                        <p class="text-muted small mb-4">Try adjusting your filters or search terms.</p>
                        <a href="{{ route('home') }}" class="btn btn-outline-earth">View all books</a>
                    </div>
                @else
                    <div class="row g-4 mb-5">
                        @foreach ($products as $product)
                            @php
                                $cover = $product->photos->firstWhere('is_cover', true) ?? $product->photos->first();
                            @endphp
                            <div class="col-md-6 col-xl-4 d-flex align-items-stretch">
                                <div class="card w-100 shadow-sm border-0 product-card transition-hover">
                                    <div class="position-relative overflow-hidden bg-light" style="height: 240px;">
                                        @if ($cover)
                                            <img src="{{ asset('storage/'.$cover->path) }}" alt="{{ $product->title }}" class="w-100 h-100 object-fit-cover transition-transform duration-300 hover-scale">
                                        @else
                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-secondary opacity-50 bg-light border-bottom">
                                                <span class="display-3">📚</span>
                                            </div>
                                        @endif
                                        
                                        @if($product->stock <= 5 && $product->stock > 0)
                                            <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2 shadow-sm">Only {{ $product->stock }} left!</span>
                                        @elseif($product->stock <= 0)
                                            <span class="badge bg-danger position-absolute top-0 end-0 m-2 shadow-sm">Out of stock</span>
                                        @endif
                                    </div>
                                    <div class="card-body d-flex flex-column p-4">
                                        <div class="mb-2">
                                            <span class="badge bg-light text-maroon border border-maroon-subtle rounded-pill fw-normal px-2 py-1 mb-2">{{ optional($product->category)->name ?? 'Uncategorized' }}</span>
                                            <h3 class="card-title h6 fw-bold text-dark mb-1 line-clamp-2" title="{{ $product->title }}">{{ $product->title }}</h3>
                                            <p class="small text-muted mb-0">{{ optional($product->brand)->name ?? 'Unknown Author' }}</p>
                                        </div>
                                        
                                        <p class="card-text small text-secondary flex-grow-1 line-clamp-3 mb-3">
                                            {{ Str::limit($product->description, 100, '...') ?: 'No description available for this title.' }}
                                        </p>
                                        
                                        <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
                                            <span class="fs-5 fw-bold text-earth">₱{{ number_format($product->price, 2) }}</span>
                                            <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-maroon px-3 rounded-pill">View</a>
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

<style>
.product-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
}
.hover-scale {
    transition: transform 0.3s ease;
}
.product-card:hover .hover-scale {
    transform: scale(1.05);
}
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
</style>
@endsection
