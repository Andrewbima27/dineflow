@php
    use Illuminate\Support\Str;
@endphp

@extends('layouts.app')

@section('content')

{{-- HERO --}}
<section id="home" class="relative overflow-hidden">

    {{-- Background Glow --}}
    <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-blue-300/20 blur-3xl rounded-full"></div>

    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-cyan-300/20 blur-3xl rounded-full"></div>

    <div class="max-w-7xl mx-auto px-4 md:px-6 py-16 md:py-24 lg:py-28 relative z-10">

        <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">

            {{-- LEFT --}}
            <div class="pre-reveal-left">

                <div class="hero-badge inline-flex items-center gap-2
                       px-3 py-2
                       md:px-4 md:py-2
                       rounded-full
                       bg-blue-100 text-blue-700
                       text-xs md:text-sm
                       font-semibold mb-6">

                    <i data-lucide="rocket" class="w-4 h-4"></i> Modern Food Marketplace

                </div>

                <h1 class="hero-title text-3xl
                sm:text-4xl
                md:text-5xl
                lg:text-6xl
                font-extrabold
                leading-[1.1]
                tracking-tight text-slate-900">

                    Discover Delicious
                    Foods Near You

                </h1>

                <p class="hero-desc mt-6 text-base md:text-lg text-slate-600 leading-relaxed max-w-xl">

                    DineFlow helps you explore trending foods,
                    discover local restaurants,
                    and enjoy a modern ordering experience.

                </p>

                {{-- CTA --}}
                <div class="
                hero-buttons
                flex
                flex-col
                sm:flex-row
                gap-3
                mt-8
                w-full
                ">

                    <a href="#foods"
                       class="nav-scroll w-full sm:w-auto
                       px-6 py-4
                       rounded-2xl
                       font-semibold
                       text-center bg-blue-600 text-white shadow-lg shadow-blue-500/20 hover:bg-blue-700 hover:-translate-y-1 transition-all duration-300">

                        Explore Foods

                    </a>

                    @guest
                        <a href="/register"
                        class="w-full sm:w-auto
                        px-6 py-4
                        rounded-2xl
                        font-semibold
                        text-center border border-slate-200 bg-white/70 backdrop-blur-xl hover:bg-white transition-all duration-300">

                            Become Seller

                        </a>
                    @endguest

                </div>

            </div>

            {{-- RIGHT --}}
            <div class="relative hero-image hero-float">

                <div class="absolute -top-8 -left-8 w-32 h-32 bg-blue-400/20 blur-3xl rounded-full"></div>

                <div class="relative bg-white/70 backdrop-blur-2xl border border-white/20 shadow-2xl p-4 md:p-6
                rounded-[24px] md:rounded-[40px]">

                    <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                        loading="lazy"
                        decoding="async"
                        class="rounded-[30px] w-full
                        h-[220px]
                        sm:h-[280px]
                        md:h-[400px]
                        lg:h-[500px] object-cover">

                </div>

            </div>

        </div>

    </div>

</section>

{{-- FEATURED FOODS --}}
<section id="foods" class="py-16 md:py-20 overflow-hidden">

    <div class="max-w-7xl mx-auto px-4 md:px-6">

        {{-- Header --}}
        <div class="pre-reveal flex flex-col md:flex-row
                    md:items-end
                    justify-between
                    gap-4 mb-10">

            <div>

                <p class="text-blue-600 font-semibold mb-2">

                    Featured Foods

                </p>

                <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight text-slate-900">

                    Handpicked Favorites

                </h2>

            </div>

        </div>

        {{-- Swiper --}}
        <div class="swiper featuredSwiper pre-scale">

            <div class="swiper-wrapper">

                @foreach($featuredProducts as $product)

                    <div class="swiper-slide">

                        <div class="group bg-white/70 backdrop-blur-xl border border-white/20 rounded-[30px] overflow-hidden transition-all duration-500">

                            <img src="{{ Str::startsWith($product->image, 'http')
                                ? $product->image
                                : asset('storage/' . $product->image) }}"
                                loading="lazy"
                                decoding="async"
                                class="w-full h-44 sm:h-60 md:h-72 object-cover group-hover:scale-105 transition-transform duration-700">

                            <div class="p-4 md:p-6">

                                <div class="flex items-center justify-between gap-4">

                                    <h3 class="text-base md:text-xl lg:text-2xl font-bold text-slate-900">

                                        {{ $product->name }}

                                    </h3>

                                    <span class="text-yellow-500 font-semibold">

                                        тнР
                                        {{ number_format($product->reviews->avg('rating') ?? 0, 1) }}

                                    </span>

                                </div>

                                <p class="mt-3 text-slate-500 leading-relaxed">

                                    {{ Str::limit($product->description, 70) }}

                                </p>

                                <div class="flex items-center justify-between mt-6">

                                    <span class="text-xl md:text-2xl font-extrabold text-blue-600">

                                        Rp {{ number_format($product->price) }}

                                    </span>

                                    <a href="{{ route('products.show', $product) }}"
                                       class="px-5 py-3 rounded-2xl bg-blue-600 text-white hover:bg-blue-700 transition-all duration-300">

                                        View

                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    </div>

</section>

{{-- TRENDING FOODS --}}
<section id="categories" class="py-24">

    <div class="max-w-7xl mx-auto px-4 md:px-6">

        {{-- Section Header --}}
        <div class="pre-reveal flex items-end justify-between mb-8">

            <div>

                <p class="text-blue-600 font-semibold mb-2">
                    Trending Foods
                </p>

                <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight text-slate-900">

                    Popular This Week

                </h2>

            </div>

        </div>

        {{-- Search --}}
        <div class="mb-8 pre-reveal">

            <div class="relative max-w-xl">

                <i data-lucide="search"
                   class="w-5 h-5 absolute left-5 top-1/2 -translate-y-1/2 text-slate-400">
                </i>

                <input type="text"
                       id="search-input"
                       placeholder="Search foods..."
                       value="{{ request('search') }}"
                       class="w-full pl-14 pr-5 py-4 rounded-2xl
                              border border-slate-200
                              bg-white shadow-sm
                              focus:border-blue-500
                              focus:ring-blue-500">

            </div>

        </div>

        {{-- Categories --}}
        <div id="categories2"
             class="pre-reveal flex gap-3 mb-10 overflow-x-auto scrollbar-hide pb-2 scroll-smooth">

            <button
                data-category=""
                class="category-btn shrink-0 snap-start px-5 py-3 rounded-2xl font-medium transition-all duration-300
                {{ !request('category') ? 'bg-slate-900 text-white' : 'bg-white border border-slate-200 hover:bg-blue-600 hover:text-white' }}">

                All

            </button>

            @foreach($categories as $category)

                <button
                    data-category="{{ $category->id }}"
                    class="category-btn shrink-0 snap-start px-5 py-3 rounded-2xl font-medium transition-all duration-300 active:scale-95
                    {{ request('category') == $category->id
                        ? 'bg-slate-900 text-white'
                        : 'bg-white border border-slate-200 hover:bg-blue-600 hover:text-white' }}">

                    {{ $category->name }}

                </button>

            @endforeach

        </div>

        {{-- Products Container --}}
        <div id="products-container">

            @include('public.partials.products')

        </div>

    </div>

</section>

@push('scripts')

<script>

    const searchInput = document.getElementById('search-input');

    const productsContainer = document.getElementById('products-container');

    let selectedCategory =
        new URLSearchParams(window.location.search)
            .get('category') || '';

    let debounce;

    async function fetchProducts() {

        const search = searchInput.value;

        const url = new URL(window.location.href);

        url.searchParams.set('search', search);

        if (selectedCategory) {

            url.searchParams.set('category', selectedCategory);

        } else {

            url.searchParams.delete('category');

        }

        try {

            productsContainer.innerHTML = `
            <div class="grid grid-cols-2 lg:grid-cols-3 gap-2 md:gap-8">

            ${Array(6).fill(`
            <div class="rounded-2xl md:rounded-[30px] overflow-hidden
                        bg-white border border-slate-100
                        animate-pulse">

                <div class="h-28 md:h-64 bg-slate-200"></div>

                <div class="p-4 space-y-3">

                    <div class="h-5 bg-slate-200 rounded"></div>

                    <div class="h-4 w-2/3 bg-slate-100 rounded"></div>

                    <div class="h-10 bg-slate-100 rounded-xl mt-6"></div>

                </div>

            </div>
            `).join("")}

            </div>
            `;

            const response = await fetch(url, {

                headers: {

                    'X-Requested-With': 'XMLHttpRequest'

                }

            });

            const html = await response.text();

            productsContainer.innerHTML = html;

            requestAnimationFrame(() => {

                window.refreshUI();

            });

        } catch (error) {

            console.error(error);

        }
    }

    searchInput.addEventListener('keyup', () => {

        clearTimeout(debounce);

        debounce = setTimeout(() => {

            fetchProducts();

        }, 400);

    });

    document.querySelectorAll('.category-btn')
        .forEach(button => {

            button.addEventListener('click', () => {

                selectedCategory =
                    button.dataset.category;

                document.querySelectorAll('.category-btn')
                    .forEach(btn => {

                        btn.classList.remove(
                            'bg-slate-900',
                            'text-white'
                        );

                        btn.classList.add(
                            'bg-white',
                            'border',
                            'border-slate-200'
                        );

                    });

                button.classList.remove(
                    'bg-white',
                    'border',
                    'border-slate-200'
                );

                button.classList.add(
                    'bg-slate-900',
                    'text-white'
                );

                fetchProducts();

            });

        });

    document.addEventListener('click', async (e) => {

        const link = e.target.closest('.pagination a');

        if (!link) return;

        e.preventDefault();

        try {

            const response = await fetch(link.href, {

                headers: {

                    'X-Requested-With': 'XMLHttpRequest'

                }

            });

            const html = await response.text();

            productsContainer.innerHTML = html;

            requestAnimationFrame(() => {

                window.refreshUI();

            });

            window.history.pushState({}, '', link.href);

        } catch (error) {

            console.error(error);

        }

    });

    window.initSwiper = () => {

        if (!document.querySelector('.featuredSwiper')) return;

        if(window.featuredSwiper){
            window.featuredSwiper.destroy(true,true);
        }

        window.featuredSwiper = new window.Swiper('.featuredSwiper', {

            slidesPerView: 1.2,

            spaceBetween: 16,

            loop: true,

            autoplay: {

                delay: 3500,

                disableOnInteraction: false,

            },

            breakpoints: {
                480:{slidesPerView:1.5,spaceBetween:16},
                640:{slidesPerView:2.2,spaceBetween:20},
                1024:{slidesPerView:3,spaceBetween:24},
            }

        });

    };

</script>

@endpush

@endsection
