<form method="POST"
      action="{{ route('profile.update') }}"
      enctype="multipart/form-data"
      class="space-y-6 auto-animate">

    @csrf
    @method('PATCH')

    {{-- Avatar --}}
    <div>

        <label class="block text-sm font-semibold text-slate-700 mb-3">

            Profile Picture

        </label>

        <input type="file"
               name="avatar"
               class="block w-full rounded-2xl border-slate-200
                      focus:border-blue-500 focus:ring-blue-500
                      file:mr-4 file:py-2 file:px-4
                          file:rounded-md file:border-0
                          file:text-sm file:font-semibold
                          file:bg-blue-600 file:text-white
                          hover:file:bg-blue-700
                          cursor-pointer">

        @error('avatar')

            <p class="text-red-500 text-sm mt-2">

                {{ $message }}

            </p>

        @enderror

    </div>

    {{-- Name --}}
    <div>

        <label class="block text-sm font-semibold text-slate-700 mb-3">

            Full Name

        </label>

        <input type="text"
               name="name"
               value="{{ old('name', $user->name) }}"
               required
               class="w-full rounded-2xl border-slate-200
                      focus:border-blue-500 focus:ring-blue-500">

        @error('name')

            <p class="text-red-500 text-sm mt-2">

                {{ $message }}

            </p>

        @enderror

    </div>

    {{-- Email --}}
    <div>

        <label class="block text-sm font-semibold text-slate-700 mb-3">

            Email Address

        </label>

        <input type="email"
               name="email"
               value="{{ old('email', $user->email) }}"
               required
               class="w-full rounded-2xl border-slate-200
                      focus:border-blue-500 focus:ring-blue-500
                      transition-all duration-300
                      focus:scale-[1.01]">

        @error('email')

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

            Save Changes

        </button>

        @if (session('status') === 'profile-updated')

            <p class="text-green-600 font-medium">

                Profile updated successfully.

            </p>

        @endif

    </div>

</form>
