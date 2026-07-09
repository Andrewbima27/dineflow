@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto px-4 md:px-6 py-8 md:py-16">

    {{-- Header --}}
    <div class="mb-10">

        <h1 class="text-3xl md:text-4xl font-bold text-slate-900">

            Notifications

        </h1>

        <p class="text-slate-500 mt-2">

            Stay updated with your orders

        </p>

    </div>

    {{-- Notifications --}}
    <div class="space-y-5">

        @forelse($notifications as $notification)

            <div @class([
                'rounded-3xl p-4 md:p-6 shadow-sm border transition-all duration-300',

                'bg-blue-50 border-blue-200' =>
                    !$notification->is_read,

                'bg-white border-slate-100' =>
                    $notification->is_read,
            ])>
                <div class="w-10 h-10 md:w-12 md:h-12 rounded-2xl mb-2 bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">

                    <i data-lucide="bell" class="w-5 h-5"></i>

                </div>

                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3 md:gap-4">

                    <div>

                        <h2 class="text-base md:text-lg font-bold text-slate-900 leading-tight">

                            {{ $notification->title }}

                        </h2>

                        <p class="text-sm md:text-base text-slate-600 mt-2 leading-relaxed break-words">

                            {{ $notification->message }}

                        </p>

                    </div>

                    <span class="text-xs md:text-sm text-slate-400 order-first sm:order-none">

                        {{ $notification->created_at->diffForHumans() }}

                    </span>

                </div>

            </div>

        @empty

            <div class="bg-white rounded-3xl p-6 md:p-10 shadow-sm border border-slate-100 text-center">

                <h2 class="text-xl md:text-2xl font-bold text-slate-900">

                    No Notifications

                </h2>

                <p class="text-slate-500 mt-3">

                    You're all caught up  <i data-lucide="bell-off" class="w-5 h-5 mb-1 inline-block align-middle ml-1"></i>

                </p>

            </div>

        @endforelse

    </div>

    <div class="mt-10">

        {{ $notifications->links() }}

    </div>

</div>

@endsection
