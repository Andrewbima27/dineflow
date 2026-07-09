@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 md:px-6 py-8 md:py-20 pb-24 lg:pb-20">

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-14">

        {{-- Image --}}
        <div>

            <img src="{{ Str::startsWith($product->image,'http')
                    ? $product->image
                    : asset('storage/'.$product->image) }}"
                    class="
                    w-full
                    h-[220px]
                    sm:h-[320px]
                    md:h-[500px]
                    lg:h-[600px]
                    object-cover
                    rounded-3xl
                    lg:rounded-[40px]
                    shadow-xl
                    ">

        </div>

        {{-- Content --}}
        <div>

            {{-- Category --}}
            <span class="px-3 py-1.5 text-[11px] md:text-sm rounded-full bg-blue-100 text-blue-700 font-semibold">

                {{ $product->category->name }}

            </span>

            {{-- Title --}}
            <h1 class="text-2xl sm:text-4xl lg:text-5xl
            font-extrabold
            leading-tight
            mt-5 text-slate-900">

                {{ $product->name }}

            </h1>

            {{-- Rating --}}
            <div class="
            flex
            flex-wrap
            items-center
            gap-3
            mt-4
            ">

                <span class="text-yellow-500 font-bold text-base">

                    ⭐
                    {{ number_format($product->reviews->avg('rating') ?? 0, 1) }}

                </span>

                <span class="text-sm text-slate-500">

                    {{ $product->reviews->count() }}
                    reviews

                </span>

            </div>

            {{-- Price --}}
            <h2 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-blue-600 mt-8">

                Rp {{ number_format($product->price) }}

            </h2>

            {{-- Stock --}}
            <p class="mt-4 text-slate-500">

                Stock:

                <span class="font-bold

                    {{ $product->stock < 1

                        ? 'text-red-500'

                        : 'text-green-600'
                    }}">

                    {{ $product->stock < 1

                        ? 'Out Of Stock'

                        : $product->stock . ' Available'
                    }}

                </span>

            </p>

            {{-- Description --}}
            <div class="mt-6 leading-relaxed text-slate-600 text-sm md:text-lg">

                {{ $product->description }}

            </div>

            {{-- Add To Cart --}}
            <form action="{{ route('cart.add', $product) }}"
                  method="POST"
                  class="mt-10 lg:mt-10">

                @csrf

                <button
                    {{ $product->stock < 1 ? 'disabled' : '' }}

                    class="w-full
                    sm:w-auto px-8 py-4 rounded-2xl text-white font-semibold transition

                    {{ $product->stock < 1

                        ? 'bg-slate-300 cursor-not-allowed'

                        : 'bg-blue-600 hover:bg-blue-700'
                    }}">

                    {{ $product->stock < 1

                        ? 'Out Of Stock'

                        : 'Add To Cart'
                    }}

                </button>

            </form>

        </div>

    </div>
    {{-- Seller Card --}}
    <div class="bg-white rounded-3xl p-4 md:p-6 shadow-sm border border-slate-100 mt-10">

        <h2 class="text-xl font-bold mb-5">

            Sold By

        </h2>

        <div class="
        flex
        flex-col
        sm:flex-row
        sm:items-center
        sm:justify-between
        gap-4
        ">

            <div class="flex items-center gap-4">

                @if($product->seller?->avatar)

                    <img
                        src="{{ asset('storage/' . $product->seller->avatar) }}"
                        class="w-12 h-12 md:w-16 md:h-16 rounded-3xl object-cover">

                @else

                    <div class="w-16 h-16 rounded-3xl bg-blue-600
                                text-white flex items-center justify-center
                                font-bold text-2xl">

                        {{ strtoupper(substr($product->seller->name,0,1)) }}

                    </div>

                @endif

                <div>

                    <h3 class="font-bold text-base md:text-lg">

                        {{ $product->seller->name }}

                    </h3>

                    <div class="flex items-center gap-2 mt-1">

                        <span
                            class="px-2 py-1 rounded-full
                                   bg-green-100 text-green-700
                                   text-xs font-semibold">

                            Verified Seller

                        </span>

                    </div>

                    <p class="text-slate-500 text-xs md:text-sm mt-1">

                        {{ $product->seller->products()->count() }}
                        products

                    </p>

                </div>

            </div>

        </div>

    </div>

    {{-- Review Form --}}
    @if($canReview)

        <div class="bg-white rounded-3xl p-5 md:p-8 shadow-sm border border-slate-100 mt-10">

            <h2 class="text-2xl font-bold mb-6">

                Write Review

            </h2>

            <form action="{{ route('reviews.store', $product) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-5">

                @csrf

                <select name="rating"
                        class="w-full rounded-2xl border-slate-200">

                    <option value="">
                        Select Rating
                    </option>

                    <option value="5">⭐ 5</option>
                    <option value="4">⭐ 4</option>
                    <option value="3">⭐ 3</option>
                    <option value="2">⭐ 2</option>
                    <option value="1">⭐ 1</option>

                </select>

                <div class="mt-5">

                    <label class="font-semibold">
                        Review Photos
                    </label>

                    <input
                        type="file"
                        name="images[]"
                        multiple
                        accept="image/*"
                        class="block w-full mt-3 rounded-2xl
                               border border-slate-200
                               bg-white
                               p-3
                               cursor-pointer
                               file:mr-4
                               file:py-2
                               file:px-4
                               file:rounded-xl
                               file:border-0
                               file:bg-blue-600
                               file:text-white
                               file:font-semibold
                               hover:file:bg-blue-700
                               transition">

                </div>

                <textarea name="comment"
                          rows="4"
                          placeholder="Share your food experience..."
                          class="w-full rounded-2xl border-slate-200"></textarea>

                <button class="w-full sm:w-auto px-6 py-3 rounded-2xl bg-blue-600 text-white hover:bg-blue-700 transition">

                    Submit Review

                </button>

            </form>

        </div>

    @elseif(auth()->guest())

        <div class="bg-slate-100 rounded-3xl p-4 md:p-6 text-slate-600 mt-10">

            Please login as buyer to leave a review.

        </div>

    @elseif(!auth()->user()->hasRole('buyer'))

        <div class="bg-yellow-50 text-yellow-700 rounded-3xl p-4 md:p-6 mt-10">

            Only buyers can leave reviews.

        </div>

    @else

        <div class="bg-blue-50 text-blue-700 rounded-3xl p-4 md:p-6 mt-10">

            You can review this food after your order is delivered.

        </div>

    @endif

    {{-- Reviews --}}
    <div class="mt-24">

        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-slate-900 mb-10">

            Customer Reviews

        </h2>

        <div class="space-y-6">

            @forelse($product->reviews as $review)

                <div class="bg-white rounded-3xl p-4 md:p-6 shadow-sm border border-slate-100">

                    <div class="
                    flex
                    flex-col
                    sm:flex-row
                    sm:items-center
                    sm:justify-between
                    gap-3
                    mb-4
                    ">

                        <div>

                            <h3 class="font-semibold text-sm md:text-base text-slate-900">
                                {{ $review->user->name }}
                            </h3>

                            <div class="flex items-center gap-2 mt-1">

                                <span class="text-yellow-500 font-semibold">
                                    ⭐ {{ $review->rating }}
                                </span>

                                <span class="px-2 py-1 rounded-full
                                            bg-green-100 text-green-700 text-xs font-semibold">

                                    Verified Purchase

                                </span>

                            </div>

                        </div>

                        <p class="text-sm text-slate-400">

                            {{ $review->created_at->diffForHumans() }}

                        </p>

                    </div>

                    {{-- Comment --}}
                    <p class="text-sm md:text-base text-slate-600 leading-relaxed">

                        {{ $review->comment }}

                    </p>

                    {{-- Review Photos --}}
                    @if($review->images && count($review->images))

                        <div class="grid grid-cols-2
                        sm:grid-cols-3
                        md:grid-cols-4 gap-3 mt-5">

                            @foreach($review->images as $image)

                                <img
                                    src="{{ asset('storage/' . $image) }}"
                                    class="rounded-2xl
                                    h-20
                                    sm:h-28
                                    w-full
                                    object-cover">

                            @endforeach

                        </div>

                    @endif

                </div>

            @empty

                <div class="bg-white rounded-3xl p-10 shadow-sm border border-slate-100 text-center">

                    <h3 class="text-2xl font-bold text-slate-900">

                        No Reviews Yet

                    </h3>

                    <p class="text-slate-500 mt-3">

                        Be the first to review this product <i data-lucide="message-circle-more" class="w-5 h-5 mb-1 inline-block align-middle ml-1"></i>

                    </p>

                </div>

            @endforelse

        </div>

    </div>

</div>

<div class="lg:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-slate-200 p-4 z-50">

    <form action="{{ route('cart.add', $product) }}"
          method="POST">

        @csrf

        <button
            {{ $product->stock < 1 ? 'disabled' : '' }}
            class="w-full py-4 rounded-2xl text-white font-semibold
            {{ $product->stock < 1
                ? 'bg-slate-300'
                : 'bg-blue-600' }}">

            {{ $product->stock < 1
                ? 'Out Of Stock'
                : 'Add To Cart - Rp '.number_format($product->price) }}

        </button>

    </form>

</div>

@endsection
