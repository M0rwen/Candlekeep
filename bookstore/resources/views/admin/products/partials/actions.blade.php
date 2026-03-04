<div class="flex items-center gap-2">
    <a href="{{ route('admin.products.edit', $product) }}"
       class="px-3 py-1 rounded-full bg-[#c9a84c] text-xs font-semibold text-[#3b2a1a] hover:bg-[#e0c162]">
        Edit
    </a>

    @if($product->deleted_at)
        <form action="{{ route('admin.products.restore', $product) }}" method="POST" onsubmit="return confirm('Restore this book?');">
            @csrf
            @method('PATCH')
            <button type="submit"
                    class="px-3 py-1 rounded-full bg-[#3b2a1a] text-xs font-semibold text-[#fdf6ec] hover:bg-[#2a1c11]">
                Restore
            </button>
        </form>
    @else
        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Soft delete this book?');">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="px-3 py-1 rounded-full bg-[#8b3a2a] text-xs font-semibold text-white hover:bg-[#702d20]">
                Delete
            </button>
        </form>
    @endif
</div>

