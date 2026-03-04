@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label for="title" class="block text-sm font-medium text-[#3b2a1a] mb-1">Title</label>
        <input id="title" name="title" type="text" value="{{ old('title', $product->title) }}"
               class="w-full rounded-md border @error('title') border-red-500 @else border-[#c9a84c] @enderror bg-[#f5e6c8] text-[#3b2a1a] px-3 py-2">
        @error('title')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="author" class="block text-sm font-medium text-[#3b2a1a] mb-1">Author</label>
        <input id="author" name="author" type="text" value="{{ old('author', $product->author) }}"
               class="w-full rounded-md border @error('author') border-red-500 @else border-[#c9a84c] @enderror bg-[#f5e6c8] text-[#3b2a1a] px-3 py-2">
        @error('author')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="price" class="block text-sm font-medium text-[#3b2a1a] mb-1">Price</label>
        <input id="price" name="price" type="number" step="0.01" value="{{ old('price', $product->price) }}"
               class="w-full rounded-md border @error('price') border-red-500 @else border-[#c9a84c] @enderror bg-[#f5e6c8] text-[#3b2a1a] px-3 py-2">
        @error('price')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="stock" class="block text-sm font-medium text-[#3b2a1a] mb-1">Stock</label>
        <input id="stock" name="stock" type="number" step="1" value="{{ old('stock', $product->stock) }}"
               class="w-full rounded-md border @error('stock') border-red-500 @else border-[#c9a84c] @enderror bg-[#f5e6c8] text-[#3b2a1a] px-3 py-2">
        @error('stock')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-4">
    <label for="category_id" class="block text-sm font-medium text-[#3b2a1a] mb-1">Category</label>
    <select id="category_id" name="category_id"
            class="w-full rounded-md border @error('category_id') border-red-500 @else border-[#c9a84c] @enderror bg-[#f5e6c8] text-[#3b2a1a] px-3 py-2">
        <option value="">Select category...</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mt-4">
    <label for="description" class="block text-sm font-medium text-[#3b2a1a] mb-1">Description</label>
    <textarea id="description" name="description" rows="4"
              class="w-full rounded-md border @error('description') border-red-500 @else border-[#c9a84c] @enderror bg-[#f5e6c8] text-[#3b2a1a] px-3 py-2">{{ old('description', $product->description) }}</textarea>
    @error('description')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label for="cover_photo" class="block text-sm font-medium text-[#3b2a1a] mb-1">
            Cover Photo {{ $product->exists ? '(optional)' : '(required)' }}
        </label>
        <input id="cover_photo" name="cover_photo" type="file"
               class="w-full text-sm text-[#3b2a1a]">
        @error('cover_photo')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror

        @if($product->cover_photo)
            <div class="mt-3">
                <p class="text-xs text-[#5b4632] mb-1">Current cover:</p>
                <img src="{{ asset('storage/'.$product->cover_photo) }}" alt="{{ $product->title }}"
                     class="w-24 h-32 object-cover rounded-md border border-[#e6d7cc]">
            </div>
        @endif
    </div>

    <div>
        <label for="photos" class="block text-sm font-medium text-[#3b2a1a] mb-1">Additional Photos</label>
        <input id="photos" name="photos[]" type="file" multiple
               class="w-full text-sm text-[#3b2a1a]">
        @error('photos.*')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>
</div>

