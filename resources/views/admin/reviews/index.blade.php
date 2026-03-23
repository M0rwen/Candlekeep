@extends('admin.layouts.app')

@section('title', 'Reviews – Candlekeep Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-earth">Manage Reviews</h1>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Product</th>
                        <th>Customer</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Date</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                        <tr>
                            <td class="ps-4">
                                <a href="{{ route('products.show', $review->product) }}"
                                   class="text-decoration-none fw-semibold text-earth">
                                    {{ $review->product->title }}
                                </a>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $review->user->name }}</div>
                                <div class="small text-muted">{{ $review->user->email }}</div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span style="color: {{ $i <= $review->rating ? '#C08552' : '#d0b8a8' }}; font-size: 1rem;">★</span>
                                    @endfor
                                    <small class="text-muted ms-1">({{ $review->rating }}/5)</small>
                                </div>
                            </td>
                            <td class="text-muted" style="max-width: 280px;">
                                {{ Str::limit($review->comment, 100) }}
                            </td>
                            <td class="text-muted small">
                                {{ $review->created_at->format('M d, Y H:i') }}
                            </td>
                            <td class="text-end pe-4">
                                <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this review?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1"
                                            style="font-size: 0.8rem;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <span class="fs-1 d-block mb-3">⭐</span>
                                No reviews found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($reviews->hasPages())
        <div class="card-footer bg-white border-top-0 pt-3 pb-1 d-flex justify-content-between align-items-center">
            <div class="text-muted small">
                Showing {{ $reviews->firstItem() }} to {{ $reviews->lastItem() }} of {{ $reviews->total() }} reviews
            </div>
            <div>{{ $reviews->links('pagination::bootstrap-5') }}</div>
        </div>
    @endif
</div>
@endsection
