@if($products->count())

    <div class="products-grid grid grid-cols-2 lg:grid-cols-3 gap-2 md:gap-8">

        @foreach ($products as $product)

            <div class="food-card group bg-white/70 backdrop-blur-xl border border-white/20 rounded-2xl md:rounded-[30px] overflow-hidden shadow-lg hover:shadow-2xl hover:border-blue-200 hover:shadow-blue-100/80 hover:-translate-y-2 transition-all duration-500">

                <a href="{{ route('products.show', $product) }}">

                    {{-- Image --}}
                    <div class="overflow-hidden">

                        <img src="{{ Str::startsWith($product->image, 'http')
                            ? $product->image
                            : asset('storage/' . $product->image) }}"
                            loading="lazy"
                            decoding="async"
                            class="w-full h-28 md:h-64 object-cover group-hover:scale-[1.04] transition-transform duration-700">

                    </div>

                    {{-- Content --}}
                    <div class="p-3 md:p-6">

                        <div class="flex items-start justify-between gap-4">

                            <h3 class="text-[15px] md:text-2xl lg:text-2xl font-bold text-slate-900 leading-tight">

                                {{ $product->name }}

                            </h3>

                            <div class="text-right shrink-0">

                                <span class="text-[13px] md:text-base text-yellow-500 font-semibold">

                                    ⭐
                                    {{ number_format($product->reviews->avg('rating') ?? 0, 1) }}

                                </span>

                                <p class="text-[10px] md:text-xs text-slate-500 mt-1">

                                    {{ $product->reviews->count() }}
                                    reviews

                                </p>

                            </div>

                        </div>

                        <p class="hidden md:block mt-3 text-slate-500 line-clamp-2">

                            {{ Str::limit($product->description, 80) }}

                        </p>

                        <p class="hidden md:block mt-3 text-sm text-slate-500">

                            Stock:
                            <span class="font-semibold">

                                {{ $product->stock }}

                            </span>

                        </p>

                </a>

                        <div class="flex items-center justify-between mt-6">

                            <span class="text-[13px] md:text-2xl font-semibold md:font-extrabold text-slate-900">

                                Rp {{ number_format($product->price) }}

                            </span>

                            @php

                                $isWishlisted = auth()->check()
                                    ? auth()->user()
                                        ->wishlists()
                                        ->where('product_id', $product->id)
                                        ->exists()
                                    : false;

                            @endphp

                            <div class="flex items-center gap-3">

                                {{-- Wishlist --}}
                                <form action="{{ route('wishlist.store', $product) }}"
                                      method="POST">

                                    @csrf

                                    <button class="p-1.5 md:p-3 rounded-lg md:rounded-2xl bg-white border border-slate-200 hover:bg-red-500 hover:text-white hover:rotate-6 transition-all duration-300">

                                        <i data-lucide="{{ $isWishlisted ? 'heart-off' : 'heart' }}"
                                           class="w-4 h-4 md:w-5 md:h-5 {{ $isWishlisted ? 'text-red-500' : '' }}">
                                        </i>

                                    </button>

                                </form>

                                {{-- Cart --}}
                                <form action="{{ route('cart.add', $product) }}"
                                      method="POST">

                                    @csrf

                                    <button type="submit"
                                            {{ $product->stock < 1 ? 'disabled' : '' }}
                                            class="px-3 py-2 md:px-5 md:py-3 rounded-xl md:rounded-2xl text-xs md:text-base text-white transition-all duration-300
                                            {{ $product->stock < 1
                                                ? 'bg-slate-300 cursor-not-allowed'
                                                : 'bg-blue-600 hover:bg-blue-700 hover:-translate-y-1 hover:shadow-lg hover:shadow-blue-500/20' }}">

                                                <span class="md:hidden">
                                                    {{ $product->stock < 1 ? 'Out' : 'Cart' }}
                                                </span>

                                                <span class="hidden md:inline">
                                                    {{ $product->stock < 1 ? 'Out Of Stock' : 'Add To Cart' }}
                                                </span>

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

            </div>

        @endforeach

    </div>

@else

    <div class="bg-white rounded-[40px]
                p-20 text-center
                shadow-sm border border-slate-100">

        <div class="flex justify-center mb-6">

            <div class="w-24 h-24 rounded-full
                        bg-blue-50
                        flex items-center justify-center">

                <i data-lucide="search-x" class="w-12 h-12 text-blue-600"></i>

            </div>

        </div>

        <h2 class="text-3xl font-bold text-slate-900">

            No Products Found

        </h2>

        <p class="text-slate-500 mt-4 max-w-md mx-auto">

            Try searching with another keyword
            or change category filter.

        </p>

    </div>
@endif

{{-- Pagination --}}
<div class="mt-16">

    {{ $products->withQueryString()
        ->fragment('categories2')
        ->links() }}

</div>
