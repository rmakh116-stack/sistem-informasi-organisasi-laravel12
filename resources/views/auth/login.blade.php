<x-guest-layout>
    <div class="relative min-h-screen w-full overflow-hidden bg-[#071426]">
        @include('partials.flash-popup')

        <main class="relative mx-auto min-h-screen w-full max-w-[1440px]">
            <section class="hidden lg:block">
                <div class="absolute left-[3.65%] top-[10.8%] flex items-start gap-6">
                    <div class="flex h-[60px] w-[60px] shrink-0 items-center justify-center rounded-[20px] border border-blue-500/30 bg-[#0d2850]">
                        <svg class="h-9 w-9 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="12" width="4" height="9" rx="1" />
                            <rect x="10" y="7" width="4" height="14" rx="1" />
                            <rect x="17" y="3" width="4" height="18" rx="1" />
                        </svg>
                    </div>

                    <div>
                        <h1 class="text-[32px] font-extrabold leading-[1.35] tracking-[-0.025em] text-white">
                            Sistem Informasi Manajemen<br>
                            Keanggotaan &amp; Keuangan
                        </h1>
                        <p class="mt-4 max-w-[470px] text-[13px] leading-[1.65] text-[#7fa9dd]">
                            Sistem berbasis web untuk mengelola data anggota, transaksi kas<br class="hidden xl:block">
                            masuk dan kas keluar, serta pelaporan organisasi secara terintegrasi,<br class="hidden xl:block">
                            transparan, dan akuntabel.
                        </p>
                    </div>
                </div>

                <img src="{{ asset('images/login-illustration.png.png') }}" alt="Ilustrasi pengelolaan organisasi"
                    class="absolute bottom-0 left-[6.4%] h-[72.7%] w-[42%] object-contain object-bottom">
            </section>

            <section class="flex min-h-screen items-center justify-center px-4 py-6 lg:absolute lg:inset-y-0 lg:right-[5.75%] lg:w-[38.35%] lg:px-0 lg:py-0">
                <div class="w-full max-w-[524px] rounded-[20px] border border-[#173b69] bg-[#091a32]/80 px-6 py-7 shadow-[0_18px_55px_rgba(0,0,0,0.12)] sm:min-h-[483px] sm:px-[60px] sm:py-[30px]">
                    <div class="mb-6 flex flex-col items-center">
                        <img src="{{ asset('images/logo-IKSPI.png') }}" alt="Logo IKS.PI Kera Sakti" class="mb-3 h-[43px] w-[43px] object-contain">
                        <h2 class="text-[22px] font-bold leading-none text-white">Login</h2>
                    </div>

                    <x-auth-session-status class="mb-3 text-xs text-emerald-300" :status="session('status')" />

                    <form method="POST" action="{{ route('login') }}" class="space-y-[15px]">
                        @csrf

                        <div>
                            <label for="email" class="mb-[6px] block text-[12px] font-medium text-white">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                class="block h-[40px] w-full rounded-[10px] border border-[#7e9abd] !bg-[#dce8f9] px-5 text-[13px] !text-slate-950 placeholder:!text-slate-500 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400/25"
                                placeholder="nama@email.com">
                            <x-input-error :messages="$errors->get('email')" class="mt-1 text-[10px]" />
                        </div>

                        <div x-data="{ show: false }">
                            <label for="password" class="mb-[6px] block text-[12px] font-medium text-white">Password</label>
                            <div class="relative">
                                <input id="password" name="password" :type="show ? 'text' : 'password'" required autocomplete="current-password"
                                    class="block h-[40px] w-full rounded-[10px] border border-[#7e9abd] !bg-[#dce8f9] px-5 pr-12 text-[13px] !text-slate-950 placeholder:!text-slate-500 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-400/25"
                                    placeholder="Masukkan password">
                                <button type="button" @click="show = !show" :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'"
                                    class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-[#8da4c1] transition hover:text-slate-700">
                                    <svg x-show="!show" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zm6.54 0c-1.27 4.06-5.06 7-9.54 7s-8.27-2.94-9.54-7C3.73 7.94 7.52 5 12 5s8.27 2.94 9.54 7z" />
                                    </svg>
                                    <svg x-cloak x-show="show" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M3 3l18 18M10.6 10.6a2 2 0 002.8 2.8M9.9 4.24A9.8 9.8 0 0112 4c4.48 0 8.27 2.94 9.54 7a10.3 10.3 0 01-2.07 3.7M6.23 6.23A10.7 10.7 0 002.46 11c1.27 4.06 5.06 7 9.54 7 1.37 0 2.67-.28 3.84-.78" />
                                    </svg>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-1 text-[10px]" />
                        </div>

                        <label for="remember_me" class="flex w-fit cursor-pointer items-center gap-[10px]">
                            <input id="remember_me" name="remember" type="checkbox"
                                class="h-5 w-5 rounded-[5px] border border-[#7991ad] bg-transparent text-blue-600 focus:ring-1 focus:ring-blue-500 focus:ring-offset-0">
                            <span class="text-[12px] text-white">Remember me</span>
                        </label>

                        <div>
                            <label for="login_as" class="mb-[6px] block text-[12px] font-medium text-white">Masuk sebagai (opsional)</label>
                            <div class="relative">
                                <select id="login_as" name="login_as"
                                    class="auth-select block h-[44px] w-full appearance-none truncate rounded-[10px] border border-[#31547d] bg-[#0b1d36] py-0 pl-5 pr-16 text-[12px] font-medium leading-normal text-white focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500/30 sm:text-[13px]">
                                    <option value="">Otomatis (berdasarkan role akun)</option>
                                    <option value="Super Admin" @selected(old('login_as') === 'Super Admin')>Super Admin</option>
                                    <option value="Admin" @selected(old('login_as') === 'Admin')>Admin</option>
                                </select>
                                <span class="pointer-events-none absolute inset-y-px right-px flex w-12 items-center justify-center rounded-r-[9px] bg-[#0b1d36]">
                                    <svg class="h-5 w-5 text-[#8da4c1]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </span>
                            </div>
                            <x-input-error :messages="$errors->get('login_as')" class="mt-1 text-[10px]" />
                        </div>

                        <div class="flex items-center justify-between pt-[10px]">
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-[12px] text-[#6e86ff] underline underline-offset-2 hover:text-[#91a1ff]">
                                    Forgot your password?
                                </a>
                            @else
                                <span></span>
                            @endif

                            <button type="submit"
                                class="inline-flex h-[38px] min-w-[114px] items-center justify-center rounded-[10px] bg-gradient-to-r from-[#5546ed] to-[#0cc48e] px-6 text-[12px] font-extrabold text-white shadow-lg shadow-blue-950/20 transition hover:brightness-110 active:scale-[0.98]">
                                LOG IN
                            </button>
                        </div>
                    </form>
                </div>
            </section>

            <footer class="absolute bottom-[2.3%] left-1/2 hidden -translate-x-1/2 text-center text-[11px] text-[#42658e] lg:block">
                &copy; {{ date('Y') }} IKS.PI Kera Sakti Ranting Dukun. All rights reserved.
            </footer>
        </main>
    </div>
</x-guest-layout>
