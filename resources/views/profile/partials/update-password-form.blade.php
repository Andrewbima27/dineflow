<form method="POST"
      action="{{ route('password.update') }}"
      class="space-y-6 auto-animate">

    @csrf
    @method('PUT')

    {{-- Current Password --}}
    <div>

        <label class="block text-sm font-semibold text-slate-700 mb-3">

            Current Password

        </label>

        <input type="password"
               name="current_password"
               autocomplete="current-password"
               class="w-full rounded-2xl border-slate-200
                      focus:border-blue-500 focus:ring-blue-500">

        @error('current_password', 'updatePassword')

            <p class="text-red-500 text-sm mt-2">

                {{ $message }}

            </p>

        @enderror

    </div>

    {{-- New Password --}}
    <div>

        <label class="block text-sm font-semibold text-slate-700 mb-3">

            New Password

        </label>

        <input type="password"
               name="password"
               autocomplete="new-password"
               class="w-full rounded-2xl border-slate-200
                      focus:border-blue-500 focus:ring-blue-500">

        @error('password', 'updatePassword')

            <p class="text-red-500 text-sm mt-2">

                {{ $message }}

            </p>

        @enderror

    </div>

    {{-- Confirm Password --}}
    <div>

        <label class="block text-sm font-semibold text-slate-700 mb-3">

            Confirm Password

        </label>

        <input type="password"
               name="password_confirmation"
               autocomplete="new-password"
               class="w-full rounded-2xl border-slate-200
                      focus:border-blue-500 focus:ring-blue-500
                      transition-all duration-300
                      focus:scale-[1.01]">

        @error('password_confirmation', 'updatePassword')

            <p class="text-red-500 text-sm mt-2">

                {{ $message }}

            </p>

        @enderror

    </div>

    {{-- Save --}}
    <div class="flex items-center gap-4 pt-4">

        <button type="submit"
                class="px-6 py-3 rounded-2xl
                       bg-blue-600 text-white font-bold
                       hover:bg-blue-700
                       hover:-translate-y-1
                       active:scale-95
                       transition-all duration-300">

            Update Password

        </button>

        @if (session('status') === 'password-updated')

            <p class="text-green-600 font-medium">

                Password updated successfully.

            </p>

        @endif

    </div>

</form>
