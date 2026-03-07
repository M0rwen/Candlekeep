@extends('admin.layouts.app')
@section('title', 'Product Trash – Candlekeep Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-earth">Trashed Products</h1>
    <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary">← Back to Active Products</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Deleted On</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td class="ps-4 text-muted">#{{ $product->id }}</td>
                            <td class="fw-semibold text-dark">{{ $product->title }}</td>
                            <td class="text-muted">₱{{ number_format($product->price, 2) }}</td>
                            <td class="text-muted small">{{ $product->deleted_at->format('M d, Y h:i A') }}</td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-1">
                                    <form action="{{ route('admin.products.restore', $product->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success px-3">Restore</button>
                                    </form>
                                    <form action="{{ route('admin.products.force-delete', $product->id) }}" method="POST" onsubmit="return confirm('WARNING: This will permanently delete the product and its images. This action cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger px-3">Permanently Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <span class="fs-1 d-block mb-3">🗑️</span>
                                The trash is empty.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($products->hasPages())
        <div class="card-footer bg-white border-top-0 pt-3 pb-1">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
