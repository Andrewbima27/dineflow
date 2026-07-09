@extends('layouts.app')

@section('content')

<div class="max-w-5xl mx-auto px-4 md:px-6 py-8 md:py-16">

    {{-- Header --}}
    <div class="pre-reveal mb-6 md:mb-10">

        <h1 class="text-2xl md:text-4xl font-black text-slate-900">

            Profile Settings

        </h1>

        <p class="text-sm md:text-base text-slate-500 mt-2">

            Manage your account information

        </p>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8">

        {{-- LEFT --}}
        <div class="lg:col-span-1">

            <div class="pre-scale bg-white rounded-3xl lg:rounded-[32px] shadow-sm border border-slate-100 p-6 md:p-8 text-center md:text-center">

                {{-- Avatar --}}
                @if(auth()->user()->avatar)

                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
                        class="w-28 h-28 md:w-32 md:h-32
                        rounded-full
                        object-cover
                        mx-auto
                        shadow-lg
                        transition-all duration-300
                        hover:scale-105">

                @else

                    <div class="w-28 h-28 md:w-32 md:h-32
                    rounded-full
                    bg-blue-600
                    text-white
                    flex
                    items-center
                    justify-center
                    text-4xl
                    md:text-5xl
                    font-black
                    mx-auto
                    shadow-lg
                    transition-all duration-300
                    hover:scale-105">

                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                    </div>

                @endif

                <h2 class="text-2xl md:text-2xl font-bold text-slate-900 mt-5 md:mt-6">

                    {{ auth()->user()->name }}

                </h2>

                <p class="text-sm md:text-base text-slate-500 mt-2 break-all">

                    {{ auth()->user()->email }}

                </p>

                <span class="inline-flex items-center
                px-4 py-2 mt-4
                rounded-full
                bg-blue-50
                text-blue-700
                text-sm
                font-semibold
                transition-all duration-300
                hover:scale-105">

                    {{ ucfirst(auth()->user()->roles->first()?->name ?? 'User') }}

                </span>

            </div>

        </div>

        {{-- RIGHT --}}
        <div class="lg:col-span-2 space-y-5 md:space-y-8">

            {{-- Profile Update --}}
            <div class="group pre-scale bg-white rounded-3xl lg:rounded-[32px] shadow-sm border border-slate-100 p-5 md:p-8">

                <h2 class="flex items-center gap-3 text-lg md:text-2xl font-bold text-slate-900 mb-5 md:mb-8 transition-all duration-300">

                    <i data-lucide="user-circle"
                    class="w-5 h-5 text-blue-600 transition-transform duration-300 group-hover:rotate-12">></i>

                    Update Profile

                </h2>

                @include('profile.partials.update-profile-information-form')

            </div>

            {{-- Password --}}
            <div class="group pre-scale bg-white rounded-3xl lg:rounded-[32px] shadow-sm border border-slate-100 p-5 md:p-8">

                <h2 class="flex items-center gap-3 text-lg md:text-2xl font-bold text-slate-900 mb-5 md:mb-8">

                    <i data-lucide="lock"
                    class="w-5 h-5 text-blue-600 transition-transform duration-300 group-hover:rotate-12"></i>

                    Change Password

                </h2>

                @include('profile.partials.update-password-form')

            </div>

        </div>

    </div>

</div>

@endsection
