@extends('admin.layouts.app')

@section('title', 'Categories - Candlekeep Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-earth">Categories</h1>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-maroon btn-sm">+ Add Category</a>
</div>

<div class="card shadow-sm border-0 bg-white">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Total Products</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="ps-4 text-muted">#{{ $category->id }}</td>
                            <td class="fw-bold">{{ $category->name }}</td>
                            <td class="text-muted small font-monospace">{{ $category->slug }}</td>
                            <td>
                                <span class="badge bg-secondary rounded-pill">{{ $category->products_count }}</span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary px-2 py-1">Edit</a>
                                    
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" {{ $category->products_count > 0 ? 'disabled' : '' }} title="{{ $category->products_count > 0 ? 'Cannot delete: Products exist in this category' : '' }}">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <span class="fs-1 d-block mb-3">📁</span>
                                No categories found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    @if($categories->hasPages())
        <div class="card-footer bg-white border-top-0 pt-3 pb-1 d-flex justify-content-between align-items-center">
            <div class="text-muted small">
                Showing {{ $categories->firstItem() }} to {{ $categories->lastItem() }} of {{ $categories->total() }} categories
            </div>
            <div>{{ $categories->links('pagination::bootstrap-5') }}</div>
        </div>
    @endif
</div>
@endsection
