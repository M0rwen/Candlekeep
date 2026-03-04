<x-app-layout>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="site-logo-text text-2xl text-[#3b2a1a] mb-4">Add New Book</h1>

        <div class="bg-[#fdf6ec] border border-[#e6d7cc] rounded-xl p-6 shadow-sm">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @include('admin.products._form', ['product' => $product])

                <div class="mt-6 flex justify-end gap-3">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Create Book</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

