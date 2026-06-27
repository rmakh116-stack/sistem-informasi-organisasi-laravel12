<x-guest-layout>
    @php
        $candidates = [
            'images/logo-IKSPI.png',
            'logo-IKSPI.png',
            'images/logo.png',
            'logo.png',
            'img/logo-IKSPI.png',
            'img/logo.png',
            'assets/logo-IKSPI.png',
            'assets/logo.png',
            'images/ikspi-logo.png',
            'images/ikspi-logo.svg',
            'images/ikspi-logo.jpg',
        ];
        $logoPath = 'images/logo-IKSPI.png';
        foreach ($candidates as $rel) {
            if (file_exists(public_path($rel))) {
                $logoPath = $rel;
                break;
            }
        }
    @endphp

    <div class="min-h-screen w-full flex items-center justify-center px-4 py-6">

        {{-- Global Flash Popup Notification --}}
        @include('partials.flash-popup')

        <div class="w-full max-w-[300px]">
            <div class="bg-gradient-to-br from-[#0e2240]/90 via-[#091a34]/95 to-[#060e20] border border-[#1e4070]/50 rounded-xl px-5 py-4 shadow-[0_0_50px_-20px_rgba(20,60,120,0.4),inset_0_1px_0_0_rgba(255,255,255,0.03)]">

                <!-- Logo + Title -->
                <div class="flex flex-col items-center text-center mb-3">
                    <img src="{{ asset($logoPath) }}" alt="IKS.PI" class="h-[28px] w-[28px] object-contain mb-1.5">
                    <h1 class="text-[13px] font-bold text-white">Lupa Password</h1>
                    <p class="mt-1 text-[10px] text-slate-400 leading-snug max-w-[220px]">
                        Masukkan email Anda. Kami akan mengirim link untuk reset password.
                    </p>
                </div>

                <x-auth-session-status class="mb-2 text-[10px] text-emerald-300 text-center" :status="session('status')" />

                <form method="POST" action="{{ route('password.email') }}" class="space-y-2.5">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-[10px] text-slate-300 mb-1">Email</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-2 text-slate-500">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </span>
                            <input id="email"
                                class="block w-full h-[30px] rounded-md border border-[#2a4a6a] bg-[#0c1f38] pl-7 pr-2.5 text-[11px] text-white placeholder:text-slate-500 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500/40 transition"
                                type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                placeholder="nama@email.com">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-1 text-[9.5px]" />
                    </div>

                    <!-- Submit -->
                    <button type="submit"
                        class="w-full inline-flex h-[30px] items-center justify-center rounded-md bg-gradient-to-r from-indigo-600 to-emerald-500 px-3 text-[10px] font-bold uppercase tracking-wider text-white shadow-md transition hover:brightness-110 active:scale-[0.98]">
                        Kirim Link Reset
                    </button>

                    <!-- Back to login -->
                    <div class="text-center">
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center gap-1 text-[10px] text-slate-400 hover:text-white transition">
                            <svg class="h-2.5 w-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                            Kembali ke Login
                        </a>
                    </div>
                </form>
            </div>

            <p class="mt-2 text-center text-[9px] text-slate-500">
                &copy; {{ date('Y') }} IKS.PI Kera Sakti Ranting Dukun.
            </p>
        </div>
    </div>
</x-guest-layout>
