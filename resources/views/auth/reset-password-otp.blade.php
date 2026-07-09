@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 md:px-6 py-8 md:py-16">

    <div class="max-w-md mx-auto">

        <div class="bg-white rounded-3xl lg:rounded-[32px]
                    shadow-sm border border-slate-100
                    p-5 md:p-8">

            {{-- Header --}}
            <div class="text-center mb-6 md:mb-8">

                <h1 class="text-2xl md:text-3xl font-black text-slate-900">

                    Reset Password

                </h1>

                <p class="text-sm md:text-base text-slate-500 mt-2">

                    Verify OTP and create a new password

                </p>

            </div>

            <form method="POST"
                  action="{{ route('password.otp.update') }}"
                  class="space-y-4 md:space-y-5">

                @csrf

                {{-- Email --}}
                <input type="hidden"
                       name="email"
                       value="{{ session('pending_otp_email') }}">

                {{-- OTP --}}
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">

                        OTP Code

                    </label>

                    <input type="text"
                           name="otp"
                           required
                           maxlength="6"
                           inputmode="numeric"
                           class="w-full py-4 rounded-2xl border-slate-200
                                  text-center tracking-[4px] md:tracking-[10px]
                                  text-xl md:text-2xl font-bold
                                  focus:border-blue-500 focus:ring-blue-500">

                    @error('otp')

                        <p class="text-red-500 text-sm mt-2">

                            {{ $message }}

                        </p>

                    @enderror

                </div>

                {{-- Password --}}
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">

                        New Password

                    </label>

                    <input type="password"
                           name="password"
                           required
                           class="w-full py-3 rounded-2xl border-slate-200
                                  focus:border-blue-500 focus:ring-blue-500">

                </div>

                {{-- Confirm --}}
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">

                        Confirm Password

                    </label>

                    <input type="password"
                           name="password_confirmation"
                           required
                           class="w-full py-3 rounded-2xl border-slate-200
                                  focus:border-blue-500 focus:ring-blue-500">

                </div>

                <button type="submit"
                        class="w-full py-3.5 rounded-2xl
                               bg-blue-600 text-white font-bold
                               hover:bg-blue-700 active:scale-[0.98]
                               transition-all duration-300">

                    Reset Password

                </button>

            </form>

        </div>

    </div>

</div>

@endsection
