<x-app-layout>
    <div class="container">
        <h1 class="text-2xl site-logo-text text-[#3b2a1a] mt-4 mb-4">Edit Book</h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <h4>Existing Images</h4>
        <div class="row mb-3">
            @forelse($product->images as $img)
                <div class="col-md-3">
                    <div class="card mb-2">
                        <img src="{{ asset('storage/' . $img->path) }}" class="card-img-top" style="max-height:180px;object-fit:cover">
                        <div class="card-body p-2">
                            <form action="{{ route('products.images.destroy', ['product' => $product->id, 'image' => $img->id]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger w-100">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12"><em>No images uploaded.</em></div>
            @endforelse
        </div>

        <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('products._form')
            <button class="btn btn-primary mt-3">Update</button>
        </form>
    </div>
</x-app-layout>
