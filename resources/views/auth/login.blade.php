@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 md:px-6 py-8 md:py-16">

    <div class="max-w-md mx-auto">

        <div class="pre-scale bg-white rounded-3xl lg:rounded-[32px]
                    shadow-sm border border-slate-100
                    p-5 md:p-8">

            {{-- Header --}}
            <div class="text-center mb-6 md:mb-8">

                <x-auth-logo />

                <h1 class="text-2xl md:text-3xl font-black text-slate-900 mt-4 md:mt-5">

                    Welcome Back

                </h1>

                <p class="text-sm md:text-base text-slate-500 mt-2">

                    Login to your DineFlow account

                </p>

            </div>

            {{-- Session Status --}}
            @if (session('status'))

                <div class="mb-6 p-4 rounded-2xl bg-green-100 text-green-700">

                    {{ session('status') }}

                </div>

            @endif

            {{-- Form --}}
            <form method="POST"
                  action="{{ route('login') }}"
                  class="space-y-4 md:space-y-5">

                @csrf

                {{-- Email --}}
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">

                        Email Address

                    </label>

                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           class="w-full rounded-2xl border-slate-200 py-3 focus:border-blue-500 focus:ring-blue-500">

                    @error('email')

                        <p class="text-red-500 text-sm mt-2">

                            {{ $message }}

                        </p>

                    @enderror

                </div>

                {{-- Password --}}
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">

                        Password

                    </label>
                    <div class="relative">
                        <input type="password"
                            id="password"
                            name="password"
                            required
                            class="w-full rounded-2xl border-slate-200 py-3 pr-12 focus:border-blue-500 focus:ring-blue-500">

                        <button
                            type="button"
                            id="togglePassword"
                            class="absolute right-4 top-1/2 -translate-y-1/2
                                   text-slate-400 hover:text-blue-600 transition-colors duration-300">

                            <i data-lucide="eye" class="w-5 h-5"></i>

                        </button>

                    </div>

                    @error('password')

                        <p class="text-red-500 text-sm mt-2">

                            {{ $message }}

                        </p>

                    @enderror

                </div>

                {{-- Remember --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                    <label class="flex items-center gap-3">

                        <input type="checkbox"
                               name="remember"
                               class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">

                        <span class="text-sm text-slate-600">

                            Remember me

                        </span>

                    </label>

                    @if (Route::has('password.request'))

                        <a href="{{ route('password.request') }}"
                           class="text-sm text-blue-600 hover:text-blue-700 break-words">

                            Forgot password?

                        </a>

                    @endif

                </div>

                {{-- Submit --}}
                <button type="submit"
                        id="loginButton"
                        class="w-full py-3.5 rounded-2xl
                               bg-blue-600 text-white font-bold
                               hover:bg-blue-700 active:scale-[0.98]
                               transition-all duration-300">

                    Login

                </button>

                {{-- Register --}}
                <div class="text-center pt-1 md:pt-2">

                    <a href="{{ route('register') }}"
                       class="text-sm text-slate-500 hover:text-blue-600 transition">

                        Don't have an account?

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

<script>

document.querySelector("form")
.addEventListener("submit",()=>{

const btn=document.getElementById("loginButton");

btn.disabled=true;

btn.innerHTML="Signing In...";

});

const togglePassword = document.getElementById("togglePassword");
const password = document.getElementById("password");

togglePassword.addEventListener("click", () => {

    const isHidden = password.type === "password";

    password.type = isHidden ? "text" : "password";

    togglePassword.innerHTML = `
        <i data-lucide="${isHidden ? 'eye-off' : 'eye'}"
           class="w-5 h-5 text-slate-500"></i>
    `;

    window.renderIcons();

});

</script>

@endsection
