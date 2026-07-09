@extends('layouts.admin')

@section('content')

<div class="space-y-8">

    {{-- Hero --}}
    <div class="pre-scale relative overflow-hidden rounded-[36px]
                bg-gradient-to-r from-indigo-600 via-blue-500 to-cyan-400
                p-10 text-white shadow-2xl">

        <div class="absolute top-0 right-0 w-72 h-72
                    bg-white/10 rounded-full blur-3xl">

        </div>

        <div class="relative z-10">

            <p class="uppercase tracking-[0.3em]
                      text-sm font-semibold text-white/70">

                DineFlow Admin Panel

            </p>

            <h1 class="text-5xl font-black mt-4 leading-tight">

                User Management
                Center

            </h1>

            <p class="mt-5 text-lg text-white/80
                      max-w-2xl leading-relaxed">

                Manage buyers, sellers,
                verification, and marketplace access.

            </p>

        </div>

    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <div class="dashboard-card pre-scale bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:-translate-y-1 hover:shadow-xl transition-all duration-500">

            <p class="text-slate-500 text-sm">

                Total Users

            </p>

            <h2 class="text-4xl font-extrabold text-slate-900 mt-3">

                {{ $users->count() }}

            </h2>

        </div>

        <div class="dashboard-card pre-scale bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:-translate-y-1 hover:shadow-xl transition-all duration-500">

            <p class="text-slate-500 text-sm">

                Active Users

            </p>

            <h2 class="text-4xl font-extrabold text-green-600 mt-3">

                {{ $users->where('is_suspended', false)->count() }}

            </h2>

        </div>

        <div class="dashboard-card pre-scale bg-white rounded-3xl p-6 shadow-sm border border-slate-100 hover:-translate-y-1 hover:shadow-xl transition-all duration-500">

            <p class="text-slate-500 text-sm">

                Suspended Users

            </p>

            <h2 class="text-4xl font-extrabold text-red-500 mt-3">

                {{ $users->where('is_suspended', true)->count() }}

            </h2>

        </div>

    </div>

    {{-- Table --}}
    <div class="dashboard-card pre-scale bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-slate-50 border-b border-slate-100">

                    <tr>

                        <th class="text-left px-6 py-4 font-semibold text-slate-600">

                            User

                        </th>

                        <th class="text-left px-6 py-4 font-semibold text-slate-600">

                            Role

                        </th>

                        <th class="text-left px-6 py-4 font-semibold text-slate-600">

                            Status

                        </th>

                        <th class="text-left px-6 py-4 font-semibold text-slate-600">

                            Joined

                        </th>

                        <th class="text-left px-6 py-4 font-semibold text-slate-600">

                            Action

                        </th>

                    </tr>

                </thead>

                <tbody class="auto-animate">

                    @forelse($users as $user)

                        <tr class="pre-reveal border-b border-slate-100 hover:bg-blue-50/40 transition-all duration-300">

                            {{-- User --}}
                            <td class="px-6 py-5">

                                <div>

                                    <h3 class="font-bold text-slate-900">

                                        {{ $user->name }}

                                    </h3>

                                    <p class="text-sm text-slate-500">

                                        {{ $user->email }}

                                    </p>

                                </div>

                            </td>

                            {{-- Role --}}
                            <td class="px-6 py-5">

                                @foreach($user->roles as $role)

                                    <span class="inline-flex items-center px-3 py-2 rounded-xl bg-blue-100 text-blue-700 text-sm font-semibold transition-all duration-300 hover:scale-105">

                                        {{ ucfirst($role->name) }}

                                    </span>

                                @endforeach

                            </td>

                            {{-- Status --}}
                            <td class="px-6 py-5">

                                @if($user->is_suspended)

                                    <span class="inline-flex items-center px-3 py-2 rounded-xl bg-red-100 text-red-700 text-sm font-semibold transition-all duration-300 hover:scale-105">

                                        Suspended

                                    </span>

                                @else

                                    <span class="inline-flex items-center px-3 py-2 rounded-xl bg-green-100 text-green-700 text-sm font-semibold transition-all duration-300 hover:scale-105">

                                        Active

                                    </span>

                                @endif

                            </td>

                            {{-- Joined --}}
                            <td class="px-6 py-5 text-slate-600">

                                {{ $user->created_at->format('d M Y') }}

                            </td>

                            {{-- Action --}}
                            <td class="px-6 py-5">

                                @if($user->hasRole('admin'))

                                    <span class="inline-flex items-center px-4 py-2 rounded-xl bg-slate-400 text-white transition-all duration-300 hover:scale-105 cursor-not-allowed">
                                        Protected
                                    </span>

                                @else

                                    <div class="flex flex-wrap gap-3">

                                        @if($user->hasRole('seller') && ! $user->is_verified)

                                            <form action="{{ route('admin.users.verify', $user) }}"
                                                  method="POST"
                                                  class="confirm-action">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="px-4 py-2 rounded-xl
                                                               bg-blue-600 text-white
                                                               hover:bg-blue-700 hover:scale-105
                                                               transition-all duration-300">

                                                    Verify Seller

                                                </button>

                                            </form>

                                        @endif


                                        @if($user->is_suspended)

                                            <form action="{{ route('admin.users.unsuspend', $user) }}"
                                                  method="POST"
                                                  class="confirm-action">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="px-4 py-2 rounded-xl
                                                               bg-green-600 text-white
                                                               hover:bg-green-700 hover:scale-105
                                                               transition-all duration-300">

                                                    Unsuspend

                                                </button>

                                            </form>

                                        @else

                                            <form action="{{ route('admin.users.suspend', $user) }}"
                                                  method="POST"
                                                  class="confirm-action">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="px-4 py-2 rounded-xl
                                                               bg-red-600 text-white
                                                               hover:bg-red-700 hover:scale-105
                                                               transition-all duration-300">

                                                    Suspend

                                                </button>

                                            </form>

                                        @endif

                                    </div>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5"
                                class="px-6 py-20 text-center">

                                <div class="pre-scale flex flex-col items-center">

                                    <div class="w-24 h-24 rounded-full
                                                bg-blue-50 flex items-center
                                                justify-center mb-6">

                                        <i data-lucide="users"
                                           class="w-12 h-12 text-blue-600">

                                        </i>

                                    </div>

                                    <h3 class="text-2xl font-bold text-slate-900">

                                        No Users Found

                                    </h3>

                                    <p class="text-slate-500 mt-3">

                                        Marketplace users will appear here.

                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
