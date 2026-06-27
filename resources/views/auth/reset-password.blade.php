<x-guest-layout>
    @php
        $candidates = [
            'logo-IKSPI.png',
            'logo.png',
            'images/logo-IKSPI.png',
            'images/logo.png',
            'img/logo-IKSPI.png',
            'img/logo.png',
            'assets/logo-IKSPI.png',
            'assets/logo.png',
            'images/ikspi-logo.png',
            'images/ikspi-logo.svg',
            'images/ikspi-logo.jpg',
        ];
        $logoPath = 'images/ikspi-logo.png';
        foreach ($candidates as $rel) {
            if (file_exists(public_path($rel))) {
                $logoPath = $rel;
                break;
            }
        }
    @endphp

    <div
        class="w-full max-w-md mx-auto px-8 py-7 bg-white dark:bg-gray-900 dark:text-gray-100 border border-transparent dark:border-gray-800 shadow-xl rounded-2xl">
        <div class="flex items-center justify-center gap-3 mb-5">
            <img src="{{ asset($logoPath) }}" alt="IKS.PI"
                class="h-10 w-10 sm:h-11 sm:w-11 object-contain bg-transparent logo-animate">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white">
                Reset Password
            </h1>
        </div>

        <p class="mb-4 text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
            Atur password baru untuk akun Anda.
        </p>

        <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div>
                <x-input-label for="email" :value="'Email'" />
                <x-text-input id="email"
                    class="block mt-1 w-full !border-white/10 !bg-slate-900/90 !text-white placeholder:!text-gray-400"
                    type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div x-data="{ show: false }">
                <x-input-label for="password" :value="'Password Baru'" />
                <div class="relative mt-1">
                    <x-text-input id="password"
                        class="block w-full pr-10 !border-white/10 !bg-slate-900/90 !text-white placeholder:!text-gray-400"
                        x-bind:type="show ? 'text' : 'password'" name="password" required autocomplete="new-password" />
                    <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-200" tabindex="-1" aria-label="Tampilkan password">
                        <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.98 8.223A10.477 10.477 0 001.934 12c1.292 4.338 5.31 7.5 10.066 7.5.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div x-data="{ show: false }">
                <x-input-label for="password_confirmation" :value="'Konfirmasi Password'" />
                <div class="relative mt-1">
                    <x-text-input id="password_confirmation"
                        class="block w-full pr-10 !border-white/10 !bg-slate-900/90 !text-white placeholder:!text-gray-400"
                        x-bind:type="show ? 'text' : 'password'" name="password_confirmation" required autocomplete="new-password" />
                    <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-200" tabindex="-1" aria-label="Tampilkan password">
                        <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.98 8.223A10.477 10.477 0 001.934 12c1.292 4.338 5.31 7.5 10.066 7.5.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="pt-2 flex items-center justify-end">
                <x-primary-button
                    class="w-full sm:w-auto px-5 py-2 bg-gradient-to-r from-indigo-600 to-emerald-500 text-white rounded-lg shadow hover:opacity-90 transition">
                    Simpan Password Baru
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
