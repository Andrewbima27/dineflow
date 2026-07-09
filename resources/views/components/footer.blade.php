@php
    use App\Models\Setting;

    $setting = Setting::first();
@endphp

<footer class="bg-white border-t mt-20">

    <div class="max-w-7xl mx-auto px-6 py-10">

        <div class="flex flex-col md:flex-row
                    items-center justify-between gap-4
                    text-gray-500 text-sm">

            <p>

                © {{ date('Y') }}

                {{ $setting?->marketplace_name ?? 'DineFlow' }}.

                All rights reserved.

            </p>

            <div class="flex items-center gap-2">

                <i data-lucide="mail"
                   class="w-4 h-4">

                </i>

                <span>

                    {{ $setting?->support_email ?? 'support@dineflow.test' }}

                </span>

            </div>

        </div>

    </div>

</footer>
