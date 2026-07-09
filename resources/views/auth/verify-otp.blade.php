@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 md:px-6 py-8 md:py-16">

    <div class="max-w-md mx-auto">

        <div class="bg-white rounded-3xl lg:rounded-[32px]
                    shadow-sm border border-slate-100
                    p-5 md:p-8">

            {{-- Header --}}
            <div class="text-center mb-6 md:mb-8">

                <x-auth-logo />

                <h1 class="text-2xl md:text-3xl font-black text-slate-900 mt-4 md:mt-5">

                    Verify OTP

                </h1>

                <p class="text-sm md:text-base text-slate-500 mt-2">

                    Enter the OTP sent to your email

                </p>

            </div>

            {{-- Success --}}
            @if(session('success'))

                <div class="mb-5 p-4 rounded-2xl bg-green-100 text-green-700 text-sm md:text-base">

                    {{ session('success') }}

                </div>

            @endif

            {{-- Form --}}
            <form method="POST"
                  action="{{ route('otp.verify') }}"
                  class="space-y-4 md:space-y-5">

                @csrf

                {{-- Email --}}
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">

                        Email Address

                    </label>

                    <input type="email"
                           name="email"
                           value="{{ session('pending_otp_email') }}"
                           required
                           class="w-full py-3 rounded-2xl border-slate-200
                                  focus:border-blue-500 focus:ring-blue-500">

                    @error('email')

                        <p class="text-red-500 text-sm mt-2">

                            {{ $message }}

                        </p>

                    @enderror

                </div>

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

                {{-- Verify --}}
                <button type="submit"
                        class="w-full py-3.5 rounded-2xl
                               bg-blue-600 text-white font-bold
                               hover:bg-blue-700 active:scale-[0.98]
                               transition-all duration-300">

                    Verify OTP

                </button>

            </form>

            {{-- Resend --}}
            <form method="POST"
                  action="{{ route('otp.resend') }}"
                  class="mt-3 md:mt-4">

                @csrf

                <input type="hidden"
                       name="email"
                       value="{{ old('email', session('pending_otp_email')) }}">

                <button type="submit"
                        class="w-full py-3 rounded-2xl
                               border border-slate-200
                               text-slate-700 font-semibold
                               hover:bg-slate-50 active:scale-[0.98]
                               transition-all duration-300">

                    Resend OTP

                </button>

            </form>

        </div>

    </div>

</div>

@endsection
