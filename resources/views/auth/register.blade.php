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

                    Create Account

                </h1>

                <p class="text-sm md:text-base text-slate-500 mt-2">

                    Join DineFlow marketplace

                </p>

            </div>

            {{-- Form --}}
            <form method="POST"
                  action="{{ route('register') }}"
                  class="space-y-4 md:space-y-5">

                @csrf

                {{-- Name --}}
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">

                        Full Name

                    </label>

                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           class="w-full py-3 rounded-2xl border-slate-200
                                  focus:border-blue-500 focus:ring-blue-500">

                    @error('name')

                        <p class="text-red-500 text-sm mt-2">

                            {{ $message }}

                        </p>

                    @enderror

                </div>

                {{-- Email --}}
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">

                        Email Address

                    </label>

                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           class="w-full py-3 rounded-2xl border-slate-200
                                  focus:border-blue-500 focus:ring-blue-500">

                    @error('email')

                        <p class="text-red-500 text-sm mt-2">

                            {{ $message }}

                        </p>

                    @enderror

                </div>

                {{-- Role --}}
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">

                        Account Type

                    </label>

                    <select name="role"
                            required
                            class="w-full py-3 rounded-2xl border-slate-200
                                   focus:border-blue-500 focus:ring-blue-500">

                        <option value="buyer">

                            Buyer

                        </option>

                        <option value="seller">

                            Seller

                        </option>

                    </select>

                </div>

                {{-- Password --}}
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">

                        Password

                    </label>

                    <div class="relative">

                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                class="w-full py-3 pr-12 rounded-2xl border-slate-200
                                       focus:border-blue-500 focus:ring-blue-500">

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

                {{-- Confirm Password --}}
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">

                        Confirm Password

                    </label>

                    <div class="relative">

                            <input
                                type="password"
                                id="confirmPassword"
                                name="password_confirmation"
                                required
                                class="w-full py-3 pr-12 rounded-2xl border-slate-200
                                       focus:border-blue-500 focus:ring-blue-500">

                            <button
                                type="button"
                                id="toggleConfirmPassword"
                                class="absolute right-4 top-1/2 -translate-y-1/2
                                       text-slate-400 hover:text-blue-600 transition-colors duration-300">

                                <i data-lucide="eye" class="w-5 h-5"></i>

                            </button>

                        </div>

                </div>

                {{-- Submit --}}
                <button type="submit"
                        id="registerButton"
                        class="w-full py-3.5 rounded-2xl
                               bg-blue-600 text-white font-bold
                               hover:bg-blue-700 active:scale-[0.98]
                               transition-all duration-300">

                    Create Account

                </button>

                {{-- Login --}}
                <div class="text-center pt-1 md:pt-2">

                    <a href="{{ route('login') }}"
                       class="text-sm text-slate-500 hover:text-blue-600 transition">

                        Already have an account?

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

<script>

document.querySelector("form").addEventListener("submit", () => {

    const btn = document.getElementById("registerButton");

    btn.disabled = true;

    btn.innerHTML = "Creating Account...";

});

function setupPasswordToggle(buttonId, inputId) {

    const button = document.getElementById(buttonId);

    const input = document.getElementById(inputId);

    button.addEventListener("click", () => {

        const isHidden = input.type === "password";

        input.type = isHidden ? "text" : "password";

        button.innerHTML = `
            <i
                data-lucide="${isHidden ? "eye-off" : "eye"}"
                class="w-5 h-5">
            </i>
        `;

        window.renderIcons();

    });

}

setupPasswordToggle("togglePassword", "password");

setupPasswordToggle("toggleConfirmPassword", "confirmPassword");

</script>

@endsection
