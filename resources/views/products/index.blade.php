@extends('layouts.app')

@section('title', 'All Products')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1>All Products</h1>
        </div>
        <div class="col-md-6">
            <form action="{{ route('products.search') }}" method="GET" class="d-flex">
                <input type="text" name="q" class="form-control me-2" placeholder="Search products..." value="{{ request('q') }}">
                <button type="submit" class="btn btn-outline-primary">Search</button>
            </form>
        </div>
    </div>

    @if ($products->isEmpty())
        <div class="text-center py-5">
            <p class="text-muted">No products found.</p>
        </div>
    @else
        <div class="row g-4">
            @foreach ($products as $product)
                @php
                    $cover = $product->photos->firstWhere('is_cover', true) ?? $product->photos->first();
                @endphp
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card h-100 shadow-sm">
                        @if ($cover)
                            <img src="{{ asset('storage/'.$cover->path) }}" 
                                 class="card-img-top" 
                                 style="height: 200px; object-fit: cover;"
                                 alt="{{ $product->title }}">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <span class="display-4">📖</span>
                            </div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $product->title }}</h5>
                            <p class="card-text text-muted small">{{ optional($product->category)->name ?? 'Uncategorized' }}</p>
                            <p class="card-text fw-bold text-primary">₱{{ number_format($product->price, 2) }}</p>
                            <div class="mt-auto">
                                <a href="{{ route('products.show', $product) }}" class="btn btn-primary btn-sm">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection
