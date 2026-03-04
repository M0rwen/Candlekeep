<x-app-layout>
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8">
            <h1>{{ $product->title }}</h1>
            <p class="text-muted">Category: {{ $product->category->name ?? 'Uncategorized' }}</p>
            <p>{{ $product->description }}</p>
            <h4 class="text-success">Price: ${{ number_format($product->price, 2) }}</h4>

            @if($product->digital_file_path)
                <p><small class="badge bg-primary">Digital Product</small></p>
            @endif

            <!-- Add to Cart Form -->
            <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-3 mb-4">
                @csrf
                <div class="input-group" style="width: 200px;">
                    <input type="number" name="quantity" class="form-control" value="1" min="1">
                    <button type="submit" class="btn btn-primary">Add to Cart</button>
                </div>
            </form>

            <!-- Product Images -->
            @if($product->images->count())
                <h5 class="mt-4">Images</h5>
                <div class="row">
                    @foreach($product->images as $img)
                        <div class="col-md-4 mb-3">
                            <img src="{{ asset('storage/' . $img->path) }}" class="img-fluid rounded" alt="{{ $product->title }}">
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Manage Product (Admin Only) -->
            @auth
                @if(auth()->user()->roles()->where('name', 'admin')->exists())
                    <div class="mt-4">
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">Edit</a>
                        <form method="POST" action="{{ route('products.destroy', $product) }}" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </div>
                @endif
            @endauth
            </div>

            <!-- Reviews Sidebar -->
            <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Reviews <span class="badge bg-secondary">{{ $product->reviews->count() }}</span></h5>
                </div>
                <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                    @forelse($product->reviews as $review)
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="d-flex justify-content-between">
                                <strong>{{ $review->user->name }}</strong>
                                <small class="text-muted">{{ $review->created_at->format('M d, Y') }}</small>
                            </div>
                            <div class="mb-2">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->rating)
                                        <span class="text-warning">★</span>
                                    @else
                                        <span class="text-muted">☆</span>
                                    @endif
                                @endfor
                            </div>
                            <p class="mb-1">{{ $review->comment }}</p>

                            <!-- Delete Review (Owner or Admin) -->
                            @auth
                                @if(auth()->id() === $review->user_id || auth()->user()->roles()->where('name', 'admin')->exists())
                                    <form method="POST" action="{{ route('reviews.destroy', [$product, $review]) }}" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete review?')">Delete</button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    @empty
                        <p class="text-muted">No reviews yet. Be the first to review!</p>
                    @endforelse
                </div>
            </div>

            <!-- Review Form (Only for Purchasers) -->
            @auth
                <div class="card mt-3">
                    <div class="card-header">
                        <h5>Leave a Review</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $hasPurchased = auth()->user()->orders()
                                ->whereHas('items', function ($query) use ($product) {
                                    $query->where('product_id', $product->id);
                                })
                                ->exists();
                            $hasReviewed = $product->reviews()->where('user_id', auth()->id())->exists();
                        @endphp

                        @if($hasPurchased && !$hasReviewed)
                            <form method="POST" action="{{ route('reviews.store', $product) }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="rating" class="form-label">Rating</label>
                                    <select class="form-control @error('rating') is-invalid @enderror" name="rating" id="rating" required>
                                        <option value="">Select rating...</option>
                                        <option value="5">★★★★★ Excellent</option>
                                        <option value="4">★★★★☆ Good</option>
                                        <option value="3">★★★☆☆ Average</option>
                                        <option value="2">★★☆☆☆ Poor</option>
                                        <option value="1">★☆☆☆☆ Terrible</option>
                                    </select>
                                    @error('rating') <small class="invalid-feedback">{{ $message }}</small> @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="comment" class="form-label">Review</label>
                                    <textarea class="form-control @error('comment') is-invalid @enderror" name="comment" id="comment" rows="4" placeholder="Share your thoughts..." required></textarea>
                                    @error('comment') <small class="invalid-feedback">{{ $message }}</small> @enderror
                                </div>

                                <button type="submit" class="btn btn-primary">Submit Review</button>
                            </form>
                        @elseif($hasReviewed)
                            <p class="text-info">You have already reviewed this product.</p>
                        @else
                            <p class="text-warning">You must purchase this product before leaving a review.</p>
                        @endif
                    </div>
                </div>
            @else
                <div class="card mt-3">
                    <div class="card-body">
                        <p class="text-muted"><a href="{{ route('login') }}">Log in</a> to leave a review.</p>
                    </div>
                </div>
            @endauth
            </div>
        </div>
    </div>
</x-app-layout>
