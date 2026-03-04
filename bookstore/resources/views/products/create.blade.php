<x-app-layout>
    <div class="container">
        <h1 class="text-2xl site-logo-text text-[#3b2a1a] mt-4 mb-4">Add a New Candlekeep Book</h1>

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('products._form')
            <button class="btn btn-primary mt-3">Create</button>
        </form>
    </div>
</x-app-layout>
