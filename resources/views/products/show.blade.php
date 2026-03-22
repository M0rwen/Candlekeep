@extends('layouts.app')

@section('title', $product->title)

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
            <li class="breadcrumb-item active">{{ $product->title }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="product-gallery">
                @php
                    $cover = $product->photos->firstWhere('is_cover', true) ?? $product->photos->first();
                @endphp
                
                @if ($cover)
                    <div class="main-image mb-3">
                        <img src="{{ asset('storage/'.$cover->path) }}" 
                             alt="{{ $product->title }}" 
                             class="img-fluid rounded shadow-sm">
                    </div>
                @else
                    <div class="main-image mb-3 bg-light rounded d-flex align-items-center justify-content-center" style="height: 400px;">
                        <div class="text-center text-muted">
                            <span class="display-1">📖</span>
                            <p class="mb-0">No image available</p>
                        </div>
                    </div>
                @endif

                @if ($product->photos->count() > 1)
                    <div class="thumbnail-images">
                        <div class="row g-2">
                            @foreach ($product->photos as $photo)
                                <div class="col-3">
                                    <img src="{{ asset('storage/'.$photo->path) }}" 
                                         alt="{{ $product->title }}" 
                                         class="img-fluid rounded cursor-pointer thumbnail"
                                         onclick="changeMainImage('{{ asset('storage/'.$photo->path) }}')">
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-6">
            <div class="product-details">
                <h1 class="h2 mb-3">{{ $product->title }}</h1>
                
                <div class="mb-3">
                    <span class="badge bg-success">{{ $product->status }}</span>
                    @if ($product->category)
                        <span class="badge bg-secondary ms-2">{{ $product->category->name }}</span>
                    @endif
                    @if ($product->brand)
                        <span class="badge bg-info ms-2">{{ $product->brand->name }}</span>
                    @endif
                </div>

                <div class="price-section mb-4">
                    <h2 class="h3 text-primary">₱{{ number_format($product->price, 2) }}</h2>
                    @if ($product->stock > 0)
                        <p class="text-success"><i class="fas fa-check-circle"></i> In Stock ({{ $product->stock }} available)</p>
                    @else
                        <p class="text-danger"><i class="fas fa-times-circle"></i> Out of Stock</p>
                    @endif
                </div>

                <div class="description mb-4">
                    <h4>Description</h4>
                    <p>{{ $product->description ?: 'No description available.' }}</p>
                </div>

                <div class="purchase-actions">
                    @if ($product->stock > 0)
                        <form action="{{ route('cart.add') }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="input-group mb-3" style="max-width: 200px;">
                                <input type="number" name="quantity" class="form-control" value="1" min="1" max="{{ $product->stock }}">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </form>
                        <form action="{{ route('cart.add') }}" method="POST" class="d-inline ms-2">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <input type="hidden" name="redirect_to_cart" value="1">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-bolt"></i> Buy Now
                            </button>
                        </form>
                    @else
                        <button class="btn btn-secondary" disabled>
                            <i class="fas fa-times"></i> Out of Stock
                        </button>
                    @endif
                </div>

                @auth
                    @if ($product->reviews()->where('user_id', auth()->id())->exists())
                        <div class="mt-4">
                            <a href="#reviews" class="btn btn-outline-primary">
                                <i class="fas fa-star"></i> Update Your Review
                            </a>
                        </div>
                    @elseif (auth()->user()->hasPurchased($product))
                        <div class="mt-4">
                            <a href="#review-form" class="btn btn-outline-primary">
                                <i class="fas fa-star"></i> Write a Review
                            </a>
                        </div>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12">
            <div class="reviews-section">
                <h3>Customer Reviews</h3>
                
                @auth
                    @if (auth()->user()->hasPurchased($product) && !$product->reviews()->where('user_id', auth()->id())->exists())
                        <div class="review-form mb-4" id="review-form">
                            <h5>Write a Review</h5>
                            <form action="{{ route('reviews.store', $product) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="rating" class="form-label">Rating</label>
                                    <select name="rating" id="rating" class="form-control" required>
                                        <option value="">Select Rating</option>
                                        <option value="5">5 Stars</option>
                                        <option value="4">4 Stars</option>
                                        <option value="3">3 Stars</option>
                                        <option value="2">2 Stars</option>
                                        <option value="1">1 Star</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="comment" class="form-label">Comment</label>
                                    <textarea name="comment" id="comment" class="form-control" rows="4" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Submit Review</button>
                            </form>
                        </div>
                    @endif
                @endauth

                @if ($product->reviews->count() > 0)
                    <div class="reviews-list">
                        @foreach ($product->reviews as $review)
                            <div class="review-item mb-3 p-3 border rounded">
                                <div class="d-flex justify-content-between mb-2">
                                    <strong>{{ $review->user->name }}</strong>
                                    <div class="rating">
                                        @for($i = 1; $i <= 5; $i++)
                                            <span class="text-warning">{{ $i <= $review->rating ? '★' : '☆' }}</span>
                                        @endfor
                                    </div>
                                </div>
                                <p class="mb-1">{{ $review->comment }}</p>
                                <small class="text-muted">{{ $review->created_at->format('M d, Y') }}</small>
                                
                                @auth
                                    @if ($review->user_id === auth()->id())
                                        <div class="mt-2">
                                            <button class="btn btn-sm btn-outline-primary" onclick="editReview({{ $review->id }})">
                                                Edit
                                            </button>
                                        </div>
                                    @endif
                                @endauth
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">No reviews yet. Be the first to review this product!</p>
                @endif
            </div>
        </div>
    </div>

    @if ($relatedProducts->count() > 0)
        <div class="row mt-5">
            <div class="col-12">
                <h3>Related Products</h3>
                <div class="row g-4">
                    @foreach ($relatedProducts as $relatedProduct)
                        <div class="col-6 col-md-3">
                            <div class="card h-100">
                                @php
                                    $relatedCover = $relatedProduct->photos->firstWhere('is_cover', true) ?? $relatedProduct->photos->first();
                                @endphp
                                @if ($relatedCover)
                                    <img src="{{ asset('storage/'.$relatedCover->path) }}" 
                                         class="card-img-top" 
                                         style="height: 150px; object-fit: cover;"
                                         alt="{{ $relatedProduct->title }}">
                                @else
                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 150px;">
                                        <span class="display-4">📖</span>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <h6 class="card-title">{{ $relatedProduct->title }}</h6>
                                    <p class="card-text fw-bold text-primary">₱{{ number_format($relatedProduct->price, 2) }}</p>
                                    <a href="{{ route('products.show', $relatedProduct) }}" class="btn btn-sm btn-outline-primary">View</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>

<script>
function changeMainImage(imageSrc) {
    document.querySelector('.main-image img').src = imageSrc;
}



function editReview(reviewId) {
    // Implement edit review functionality
    console.log('Edit review:', reviewId);
}
</script>
@endsection
