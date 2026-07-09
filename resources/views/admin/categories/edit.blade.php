@extends('layouts.admin')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="pre-scale relative overflow-hidden rounded-[36px]
                bg-gradient-to-r from-emerald-600 via-green-500 to-lime-400
                p-10 text-white shadow-2xl mb-8">

        <div class="absolute top-0 right-0 w-72 h-72
                    bg-white/10 rounded-full blur-3xl">

        </div>

        <div class="relative z-10">

            <p class="uppercase tracking-[0.3em]
                      text-sm font-semibold text-white/70">

                DineFlow Categories

            </p>

            <h1 class="text-5xl font-black mt-4">

                Edit Category

            </h1>

            <p class="mt-5 text-white/80 text-lg">

                Update marketplace category information.

            </p>

        </div>

    </div>

    <form action="{{ route('categories.update', $category) }}"
          method="POST"
          class="pre-reveal bg-white/70 backdrop-blur-2xl border border-white/20 rounded-[32px] shadow-xl p-10 space-y-8">

        @csrf
        @method('PUT')

        {{-- Name --}}
        <div>

            <label class="font-semibold text-slate-700">

                Category Name

            </label>

            <input type="text"
                   name="name"
                   value="{{ $category->name }}"
                   class="w-full mt-3 rounded-2xl border-white/20 bg-white/70 backdrop-blur-xl shadow-sm focus:border-blue-500 focus:ring-blue-500">

        </div>

        {{-- Submit --}}
        <button class="inline-flex items-center gap-3 px-6 py-4 rounded-2xl
        bg-blue-600 text-white font-semibold
        shadow-lg shadow-blue-500/20
        hover:bg-blue-700 hover:-translate-y-1
        transition-all duration-300">

            Update Category

        </button>

    </form>

</div>

@endsection
