@extends('layouts.admin')

@section('content')

<div class="space-y-8">

    {{-- Hero --}}
    <div class="pre-scale relative overflow-hidden rounded-[36px]
                bg-gradient-to-r from-slate-700 via-slate-800 to-slate-900
                p-10 text-white shadow-2xl">

        <div class="absolute top-0 right-0 w-72 h-72
                    bg-white/10 rounded-full blur-3xl">

        </div>

        <div class="relative z-10">

            <p class="uppercase tracking-[0.3em]
                      text-sm font-semibold text-white/70">

                DineFlow Platform

            </p>

            <h1 class="text-5xl font-black mt-4 leading-tight">

                System Settings
                Center

            </h1>

            <p class="mt-5 text-lg text-white/80
                      max-w-2xl leading-relaxed">

                Configure marketplace preferences,
                delivery settings, and platform information.

            </p>

        </div>

    </div>

    <form action="{{ route('admin.settings.update') }}"
          method="POST"
          class="auto-animate">

        @csrf
        @method('PATCH')
        {{-- Settings Grid --}}
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">

            {{-- Marketplace Settings --}}
            <div class="dashboard-card group pre-scale bg-white/70 backdrop-blur-2xl
                        border border-white/20 rounded-[32px]
                        shadow-xl p-8">

                <div class="flex items-center gap-4 mb-8">

                    <div class="w-14 h-14 rounded-3xl
                                bg-blue-100 text-blue-600
                                flex items-center justify-center
                                transition-all duration-300
                                group-hover:rotate-6">

                        <i data-lucide="store" class="w-7 h-7"></i>

                    </div>

                    <div>

                        <h2 class="text-2xl font-black text-slate-900">

                            Marketplace

                        </h2>

                        <p class="text-slate-500 mt-1">

                            Platform information

                        </p>

                    </div>

                </div>

                <div class="space-y-6">

                    <div>

                        <label class="text-sm font-semibold text-slate-600">

                            Marketplace Name

                        </label>

                        <input type="text"
                            name="marketplace_name"
                            value="{{ $setting->marketplace_name }}"
                            class="w-full mt-2 rounded-2xl
                            border-slate-200
                            bg-white/70
                            transition-all duration-300
                            focus:scale-[1.02]
                            focus:border-blue-500
                            focus:ring-2
                            focus:ring-blue-200">

                    </div>

                    <div>

                        <label class="text-sm font-semibold text-slate-600">

                            Support Email

                        </label>

                        <input type="email"
                            name="support_email"
                            value="{{ $setting->support_email }}"
                            class="w-full mt-2 rounded-2xl
                            border-slate-200
                            bg-white/70
                            transition-all duration-300
                            focus:scale-[1.02]
                            focus:border-blue-500
                            focus:ring-2
                            focus:ring-blue-200">

                    </div>

                </div>

            </div>

            {{-- Delivery Settings --}}
            <div class="dashboard-card group pre-scale bg-white/70 backdrop-blur-2xl
                        border border-white/20 rounded-[32px]
                        shadow-xl p-8">

                <div class="flex items-center gap-4 mb-8">

                    <div class="w-14 h-14 rounded-3xl
                                bg-orange-100 text-orange-600
                                flex items-center justify-center
                                transition-all duration-300
                                group-hover:rotate-6">

                        <i data-lucide="bike" class="w-7 h-7"></i>

                    </div>

                    <div>

                        <h2 class="text-2xl font-black text-slate-900">

                            Delivery

                        </h2>

                        <p class="text-slate-500 mt-1">

                            Shipping preferences

                        </p>

                    </div>

                </div>

                <div class="space-y-6">

                    <div>

                        <label class="text-sm font-semibold text-slate-600">

                            Default Delivery Fee

                        </label>

                        <input type="number"
                            name="delivery_fee"
                            value="{{ $setting->delivery_fee }}"
                            class="w-full mt-2 rounded-2xl
                            border-slate-200
                            bg-white/70
                            transition-all duration-300
                            focus:scale-[1.02]
                            focus:border-blue-500
                            focus:ring-2
                            focus:ring-blue-200">

                    </div>

                </div>

            </div>

            {{-- System Status --}}
            <div class="dashboard-card group pre-scale bg-white/70 backdrop-blur-2xl
                        border border-white/20 rounded-[32px]
                        shadow-xl p-8">

                <div class="flex items-center gap-4 mb-8">

                    <div class="w-14 h-14 rounded-3xl
                                bg-green-100 text-green-600
                                flex items-center justify-center
                                transition-all duration-300
                                group-hover:rotate-6">

                        <i data-lucide="activity" class="w-7 h-7"></i>

                    </div>

                    <div>

                        <h2 class="text-2xl font-black text-slate-900">

                            Platform Status

                        </h2>

                        <p class="text-slate-500 mt-1">

                            Marketplace monitoring

                        </p>

                    </div>

                </div>

                <div class="space-y-4">

                    <div class="flex items-center justify-between">

                        <span class="text-slate-600">

                            Marketplace Status

                        </span>

                        <span class="inline-flex items-center
                        px-4 py-2
                        rounded-2xl
                        bg-green-100
                        text-green-700
                        text-sm
                        font-bold
                        transition-all duration-300
                        hover:scale-105">

                            Online

                        </span>

                    </div>

                    <div class="flex items-center justify-between">

                        <span class="text-slate-600">

                            Payment Gateway

                        </span>

                        <span class="inline-flex items-center
                        px-4 py-2
                        rounded-2xl
                        bg-blue-100
                        text-blue-700
                        text-sm
                        font-bold
                        transition-all duration-300
                        hover:scale-105">

                            Active

                        </span>

                    </div>

                </div>

            </div>

            {{-- Save --}}
            <div class="dashboard-card pre-scale bg-gradient-to-r
                        from-blue-600 to-cyan-500
                        rounded-[32px] shadow-2xl p-8 text-white">

                <h2 class="text-3xl font-black">

                    Save Configuration

                </h2>

                <p class="text-white/80 mt-4 leading-relaxed">

                    Update and maintain marketplace
                    configuration settings.

                </p>

                <button id="saveSettingButton" class="mt-8 inline-flex items-center gap-3
                            px-6 py-4 rounded-2xl
                            bg-white text-blue-600
                            font-bold shadow-xl
                            hover:scale-105
                            hover:-translate-y-1
                            active:scale-95
                            transition-all duration-300">

                    <i data-lucide="save" class="w-5 h-5"></i>

                    Save Changes

                </button>

            </div>

        </div>
    </form>
</div>

<script>

document.querySelector("form").addEventListener("submit",()=>{

const btn=document.getElementById("saveSettingButton");

btn.disabled=true;

btn.innerHTML=`
<i data-lucide="loader-circle" class="w-5 h-5 animate-spin"></i>
Saving...
`;

window.renderIcons();

});

</script>

@endsection
