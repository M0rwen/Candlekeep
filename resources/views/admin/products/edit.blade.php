@extends('admin.layouts.app')
@section('title', 'Edit Product - Candlekeep Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-earth">Edit Product</h1>
    <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary">← Back to List</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        @if ($errors->any())
            <div class="alert alert-danger py-2 px-3">
                <ul class="mb-0 ps-3">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row g-4 mb-4">
                <div class="col-md-8">
                    <label class="form-label fw-bold">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $product->title) }}" required>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select border-success @error('status') is-invalid @enderror" required>
                        <option value="active" {{ old('status', $product->status) === 'active' ? 'selected' : '' }}>Active (Public)</option>
                        <option value="draft" {{ old('status', $product->status) === 'draft' ? 'selected' : '' }}>Draft (Hidden)</option>
                        <option value="archived" {{ old('status', $product->status) === 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                
                <div class="col-md-4">
                    <label class="form-label fw-bold">Category</label>
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                        <option value="">No Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Brand/Author</label>
                    <select name="brand_id" class="form-select @error('brand_id') is-invalid @enderror">
                        <option value="">No Brand/Author</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                    @error('brand_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">Price (₱) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price) }}" required min="0">
                    @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">Stock <span class="text-danger">*</span></label>
                    <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $product->stock) }}" required min="0">
                    @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Description</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="5" placeholder="Detailed product description...">{{ old('description', $product->description) }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row g-4 mb-4 pb-4 border-bottom">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Update Primary Cover Image</label>
                    <input type="file" name="cover_image" class="form-control mb-2 @error('cover_image') is-invalid @enderror" accept="image/*">
                    @error('cover_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text mb-3">Upload a new image to replace the current cover.</div>
                    
                    @php $cover = $product->photos->firstWhere('is_cover', true); @endphp
                    @if ($cover)
                        <div class="mt-2 p-3 bg-light rounded text-center border">
                            <span class="small d-block text-muted mb-2 fw-semibold text-uppercase">Current Cover</span>
                            <img src="{{ asset('storage/'.$cover->path) }}" class="img-thumbnail shadow-sm" style="height: 150px; object-fit: cover;">
                        </div>
                    @else
                        <div class="mt-2 p-3 bg-light rounded text-center border text-muted">
                            <span class="fs-4 d-block mb-1">📷</span>
                            <small>No cover image set.</small>
                        </div>
                    @endif
                </div>
                
                <div class="col-md-6">
                    <label class="form-label fw-bold">Add Additional Photos</label>
                    <input type="file" name="photos[]" class="form-control mb-2 @error('photos.*') is-invalid @enderror" accept="image/*" multiple>
                    @error('photos.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text mb-3">Select multiple images to add to the gallery.</div>
                    
                    @if ($product->photos->where('is_cover', false)->isNotEmpty())
                        <div class="mt-2 p-3 bg-light rounded border">
                            <span class="small d-block text-muted mb-2 fw-semibold text-uppercase">Gallery Images</span>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($product->photos->where('is_cover', false) as $photo)
                                    <img src="{{ asset('storage/'.$photo->path) }}" class="img-thumbnail shadow-sm" style="height: 80px; width: 80px; object-fit: cover;">
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="text-end">
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary me-2">Cancel</a>
                <button type="submit" class="btn btn-maroon px-5">Update Product</button>
            </div>
        </form>
    </div>
</div>
@endsection
