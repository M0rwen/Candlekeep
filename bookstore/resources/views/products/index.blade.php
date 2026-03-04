<x-app-layout>
    <div class="container">
        <div class="flex items-center justify-between mt-4 mb-3">
            <h1 class="text-2xl site-logo-text text-[#3b2a1a]">Candlekeep Collection</h1>
            @can('admin')
                <a href="{{ route('products.create') }}" class="btn btn-primary">
                    Add New Book
                </a>
            @endcan
        </div>

        @if(session('success'))
            <div class="alert alert-success mt-3">{{ session('success') }}</div>
        @endif

        <table class="table mt-3">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @foreach($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td><a href="{{ route('products.show', $product) }}">{{ $product->title }}</a></td>
                    <td>{{ $product->price }}</td>
                    <td>
                        @can('admin')
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-secondary">Edit</a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline-block">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        @else
                            <a href="{{ route('cart.add', $product) }}"
                               onclick="event.preventDefault(); document.getElementById('add-to-cart-{{ $product->id }}').submit();"
                               class="btn btn-sm btn-primary">
                                Add to Cart
                            </a>
                            <form id="add-to-cart-{{ $product->id }}" action="{{ route('cart.add', $product) }}" method="POST" class="hidden">
                                @csrf
                            </form>
                        @endcan
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
    </div>
</x-app-layout>
