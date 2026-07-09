@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-16">

    <div class="max-w-md mx-auto">

        <div class="bg-white rounded-[32px]
                    shadow-sm border border-slate-100
                    p-8">

            {{-- Header --}}
            <div class="text-center mb-8">

                <x-auth-logo />

                <h1 class="text-3xl font-black text-slate-900 mt-5">

                    Forgot Password

                </h1>

                <p class="text-slate-500 mt-2">

                    Enter your email to receive OTP

                </p>

            </div>

            {{-- Success --}}
            @if(session('success'))

                <div class="mb-5 p-4 rounded-2xl bg-green-100 text-green-700">

                    {{ session('success') }}

                </div>

            @endif

            {{-- Form --}}
            <form method="POST"
                  action="{{ route('password.email') }}"
                  class="space-y-5">

                @csrf

                {{-- Email --}}
                <div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">

                        Email Address

                    </label>

                    <input type="email"
                           name="email"
                           required
                           class="w-full rounded-2xl border-slate-200
                                  focus:border-blue-500 focus:ring-blue-500">

                    @error('email')

                        <p class="text-red-500 text-sm mt-2">

                            {{ $message }}

                        </p>

                    @enderror

                </div>

                {{-- Button --}}
                <button type="submit"
                        class="w-full py-3.5 rounded-2xl
                               bg-blue-600 text-white font-bold
                               hover:bg-blue-700 transition">

                    Send OTP

                </button>

            </form>

        </div>

    </div>

</div>

@endsection
