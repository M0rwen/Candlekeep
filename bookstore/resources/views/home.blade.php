<x-app-layout>
    <div class="bg-[#3b2a1a] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 flex flex-col md:flex-row items-center gap-10">
            <div class="flex-1">
                <h1 class="text-3xl md:text-4xl font-semibold mb-4 site-logo-text">Discover Your Next Adventure at {{ config('app.name') }}</h1>
                <p class="text-sm md:text-base text-[#fdf6ec] mb-6 max-w-xl">
                    Candlelit shelves, forgotten tomes, and new releases await. Browse our curated selection of fantasy, science fiction, and modern classics.
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('products.index') }}" class="btn btn-primary">
                        Browse Books
                    </a>
                </div>
            </div>
            <div class="flex-1 grid grid-cols-2 gap-3">
                @foreach($featuredProducts->take(4) as $product)
                    <div class="bg-[#5a3a25] rounded-xl p-3 shadow-lg">
                        <div class="h-32 w-full bg-[#f5e6c8] rounded-lg mb-2 overflow-hidden flex items-center justify-center">
                            @php $cover = $product->images->first(); @endphp
                            @if($cover)
                                <img src="{{ asset('storage/' . $cover->path) }}" alt="{{ $product->title }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-xs text-[#3b2a1a] text-center px-2">
                                    No cover yet
                                </span>
                            @endif
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-wide text-[#fdf6ec]/80">
                                {{ $product->category->name ?? 'Uncategorized' }}
                            </p>
                            <p class="text-sm font-semibold">{{ $product->title }}</p>
                            <p class="text-xs text-[#fdf6ec]/80">{{ $product->author ?? '' }}</p>
                            <p class="mt-1 text-sm font-semibold text-[#c9a84c]">${{ number_format($product->price, 2) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <!-- Categories -->
        @if($categories->count())
            <section class="mb-10">
                <h2 class="site-logo-text text-xl text-[#3b2a1a] mb-4">Browse by Category</h2>
                <div class="flex flex-wrap gap-3">
                    @foreach($categories as $category)
                        <a href="{{ route('products.index', ['category' => $category->id]) }}"
                           class="px-4 py-1.5 rounded-full border border-[#c9a84c] text-sm text-[#3b2a1a] bg-[#fdf6ec] hover:bg-[#c9a84c] hover:text-white transition">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Featured Books -->
        @if($featuredProducts->count())
            <section class="mb-10">
                <h2 class="site-logo-text text-xl text-[#3b2a1a] mb-4">Featured Books</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($featuredProducts as $product)
                        <div class="bg-[#fdf6ec] rounded-xl border border-[#e6d7cc] shadow-sm overflow-hidden flex flex-col">
                            <div class="h-44 w-full bg-[#f5e6c8] overflow-hidden">
                                @php $cover = $product->images->first(); @endphp
                                @if($cover)
                                    <img src="{{ asset('storage/' . $cover->path) }}" alt="{{ $product->title }}" class="w-full h-full object-cover">
                                @else
                                    <div class="h-full w-full flex items-center justify-center text-xs text-[#3b2a1a]">
                                        Cover coming soon
                                    </div>
                                @endif
                            </div>
                            <div class="p-4 flex-1 flex flex-col">
                                <p class="text-xs uppercase tracking-wide text-[#8b3a2a] mb-1">
                                    {{ $product->category->name ?? 'Uncategorized' }}
                                </p>
                                <h3 class="text-sm font-semibold text-[#3b2a1a] leading-snug mb-1">
                                    <a href="{{ route('products.show', $product) }}">{{ $product->title }}</a>
                                </h3>
                                @if($product->author ?? false)
                                    <p class="text-xs text-[#5b4632] mb-2">
                                        {{ $product->author }}
                                    </p>
                                @endif
                                <p class="mt-auto text-sm font-semibold text-[#c9a84c] mb-3">
                                    ${{ number_format($product->price, 2) }}
                                </p>
                                <div class="flex gap-2">
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-secondary w-full justify-center">
                                        Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Latest Reviews -->
        @if($latestReviews->count())
            <section class="mb-10">
                <h2 class="site-logo-text text-xl text-[#3b2a1a] mb-4">Voices from the Stacks</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($latestReviews as $review)
                        <div class="bg-[#fdf6ec] border border-[#e6d7cc] rounded-xl p-4 shadow-sm">
                            <p class="text-xs text-[#8b3a2a] mb-1">
                                {{ $review->product->title ?? 'Unknown Book' }}
                            </p>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-semibold text-[#3b2a1a]">
                                    {{ $review->user->name ?? 'Reader' }}
                                </span>
                                <span class="text-xs text-[#c9a84c]">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            ★
                                        @else
                                            ☆
                                        @endif
                                    @endfor
                                </span>
                            </div>
                            <p class="text-xs text-[#5b4632] line-clamp-4">
                                {{ $review->comment }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    <footer class="mt-8 border-t border-[#e6d7cc] bg-[#f5e6c8]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col md:flex-row items-start gap-8">
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-3">
                    <x-application-logo class="w-10 h-10 fill-current text-[#8b3a2a]" />
                    <span class="site-logo-text text-xl text-[#3b2a1a]">
                        {{ config('app.name') }}
                    </span>
                </div>
                <p class="text-sm text-[#5b4632] max-w-sm">
                    A cozy online bookstore and digital learning hall for wanderers, scholars, and adventurers alike.
                </p>
            </div>
            <div class="flex-1 grid grid-cols-2 gap-6 text-sm text-[#3b2a1a]">
                <div>
                    <h3 class="font-semibold mb-2">Explore</h3>
                    <ul class="space-y-1">
                        <li><a href="{{ route('products.index') }}">Browse Books</a></li>
                        @auth
                            <li><a href="{{ route('orders.index') }}">My Orders</a></li>
                        @endauth
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold mb-2">Contact</h3>
                    <p class="text-xs text-[#5b4632]">
                        candlekeep@example.com<br>
                        Open daily from dusk till dawn.
                    </p>
                </div>
            </div>
        </div>
    </footer>
</x-app-layout>

