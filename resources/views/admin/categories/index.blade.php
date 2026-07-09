@extends('layouts.admin')

@section('content')

<div class="space-y-8">

    {{-- Hero --}}
    <div class="pre-scale relative overflow-hidden rounded-[36px]
                bg-gradient-to-r from-emerald-600 via-green-500 to-lime-400
                p-10 text-white shadow-2xl">

        <div class="absolute top-0 right-0 w-72 h-72
                    bg-white/10 rounded-full blur-3xl">

        </div>

        <div class="relative z-10 flex flex-col lg:flex-row
                    lg:items-center lg:justify-between gap-8">

            <div>

                <p class="uppercase tracking-[0.3em]
                          text-sm font-semibold text-white/70">

                    DineFlow Categories

                </p>

                <h1 class="text-5xl font-black mt-4 leading-tight">

                    Product Categories
                    Center

                </h1>

                <p class="mt-5 text-lg text-white/80
                          max-w-2xl leading-relaxed">

                    Manage food categories
                    for the marketplace ecosystem.

                </p>

            </div>

            <a href="{{ route('categories.create') }}"
               class="inline-flex items-center justify-center gap-3
                      px-6 py-4 rounded-2xl
                      bg-white text-emerald-600
                      font-bold shadow-xl
                      hover:scale-105 hover:-translate-y-1 transition-all duration-300">

                <i data-lucide="plus" class="w-5 h-5"></i>

                Add Category

            </a>

        </div>

    </div>

    <div class="dashboard-card pre-scale bg-white/70 backdrop-blur-2xl border border-white/20 rounded-[32px] shadow-xl overflow-hidden">

        <table class="w-full">

            <thead class="bg-slate-50/70 border-b border-slate-100">

                <tr>

                    <th class="text-left px-6 py-4">
                        Name
                    </th>

                    <th class="text-left px-6 py-4">
                        Slug
                    </th>

                    <th class="text-right px-6 py-4">
                        Action
                    </th>

                </tr>

            </thead>

            <tbody class="auto-animate">

                @forelse($categories as $category)

                    <tr class="pre-reveal border-b border-slate-100 hover:bg-emerald-50/50 transition-all duration-300">

                        <td class="px-6 py-4">

                            {{ $category->name }}

                        </td>

                        <td class="px-6 py-4 text-slate-500">

                            {{ $category->slug }}

                        </td>

                        <td class="px-6 py-4">

                            <div class="flex justify-end gap-3">

                                <a href="{{ route('categories.edit', $category) }}"
                                   class="w-24 h-11 rounded-2xl bg-yellow-100 text-yellow-600 flex items-center justify-center hover:bg-yellow-500 hover:text-white hover:scale-110 transition-all duration-300">

                                    Edit <i data-lucide="pencil" class="w-4 h-4 ml-1"></i>

                                </a>

                                <form action="{{ route('categories.destroy', $category) }}"
                                      method="POST" class="confirm-action">

                                    @csrf
                                    @method('DELETE')

                                    <button class="w-24 h-11 rounded-2xl bg-red-100 text-red-600 flex items-center justify-center hover:bg-red-500 hover:text-white hover:scale-110 transition-all duration-300">

                                        Delete <i data-lucide="trash-2" class="w-4 h-4 ml-1"></i>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="3"
                            class="px-6 py-20 text-center">

                            <div class="pre-scale flex flex-col items-center">

                                <div class="w-24 h-24 rounded-full
                                            bg-emerald-50 flex items-center
                                            justify-center mb-6">

                                    <i data-lucide="layout-grid"
                                       class="w-12 h-12 text-emerald-600">

                                    </i>

                                </div>

                                <h3 class="text-2xl font-bold text-slate-900">

                                    No Categories Found

                                </h3>

                                <p class="text-slate-500 mt-3">

                                    Product categories will appear here.

                                </p>

                            </div>

                        </td>

                    </tr>

                    @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
