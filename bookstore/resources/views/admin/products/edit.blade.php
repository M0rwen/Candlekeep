<x-app-layout>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="site-logo-text text-2xl text-[#3b2a1a] mb-4">Edit Book</h1>

        @if(session('success'))
            <div class="mb-4 alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-[#fdf6ec] border border-[#e6d7cc] rounded-xl p-6 shadow-sm">
            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @method('PATCH')
                @include('admin.products._form', ['product' => $product])

                @if($product->images->count())
                    <div class="mt-6">
                        <h2 class="text-sm font-semibold text-[#3b2a1a] mb-2">Existing Photos</h2>
                        <div class="flex flex-wrap gap-3">
                            @foreach($product->images as $image)
                                <div class="w-24">
                                    <img src="{{ asset('storage/'.$image->path) }}" alt="" class="w-24 h-24 object-cover rounded-md border border-[#e6d7cc] mb-1">
                                    <form action="{{ route('products.images.destroy', ['product' => $product->id, 'image' => $image->id]) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger w-full text-xs">Delete</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="mt-6 flex justify-end gap-3">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Back</a>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

