<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>{{ config('app.name', 'Ranting Dukun') }}</title>

  {{-- Favicon: gunakan logo IKSPI bila tersedia --}}
  @php
    // ... (existing favicon logic) ...
    $fav = null;
    foreach ([
      'images/logo-IKSPI.png',
      'logo-IKSPI.png',
      'images/logo.png',
      'logo.png',
      'favicon.ico',
    ] as $rel) {
      if (file_exists(public_path($rel))) {
        $fav = $rel;
        break;
      }
    }

    // --- DEFINISI MENU UTAMA (Satu Sumber Kebenaran) --- 
    $menus = [
      [
        'route' => 'dashboard',
        'label' => 'Dashboard',
        'icon' => '🏠',
        'permission' => null, // null = semua user
      ],
      [
        'route' => 'members.create',
        'label' => 'Tambah Anggota',
        'icon' => '➕',
        'permission' => 'manage members',
      ],
      [
        'route' => 'kas.index',
        'label' => 'Uang Kas',
        'icon' => '💰',
        'permission' => null,
      ],
      [
        'route' => 'management.index',
        'label' => 'Kepengurusan',
        'icon' => '👥',
        'permission' => null,
      ],

    ];
  @endphp
  @if($fav)
    <link rel="icon" href="{{ asset($fav) }}">
    <link rel="shortcut icon" href="{{ asset($fav) }}">
    <link rel="apple-touch-icon" href="{{ asset($fav) }}">
  @endif

  <!-- Anti-Flash Script & Style -->
  <style>
    :root { background-color: #f9fafb; color-scheme: light; transition: background-color 0s; }
    @media (prefers-color-scheme: dark) { :root { background-color: #0b0f19; color-scheme: dark; } }
    html.dark { background-color: #0b0f19 !important; color-scheme: dark !important; }
  </style>
  <script>
    (function () {
      try {
        var mode = localStorage.getItem('theme-mode') || localStorage.getItem('alpine-persist:theme-mode');
        if (!mode) mode = 'system'; else mode = mode.replace(/['"]+/g, '');
        var isDark = mode === 'dark' || (mode === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
        if (isDark) document.documentElement.classList.add('dark');
      } catch (e) {}
    })();
  </script>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

  <!-- Assets (Tailwind + Alpine + App JS) -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body x-data="{ sidebarOpen: false }"
  class="font-sans antialiased bg-gray-50 text-gray-800 dark:bg-gray-950 dark:text-gray-100 min-h-screen">
  <!-- ================= NAVBAR ================= -->
  <nav
    class="sticky top-0 z-40 bg-white/80 dark:bg-gray-950/70 backdrop-blur border-b border-gray-200/70 dark:border-gray-800/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 sm:h-16 flex items-center justify-between">
      <!-- Left: Brand + Menu -->
      <div class="flex items-center gap-6 sm:gap-8">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-semibold">
          @php
            $candidates = [
              // Prioritaskan nama baru
              'logo-IKSPI.png',
              'logo.png',
              'images/logo-IKSPI.png',
              'images/logo.png',
              'img/logo-IKSPI.png',
              'img/logo.png',
              'assets/logo-IKSPI.png',
              'assets/logo.png',
              // Fallback lama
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
          <span class="relative inline-flex items-center justify-center logo-aura">
            <img src="{{ asset($logoPath) }}" alt="IKS.PI"
              class="h-7 w-7 sm:h-8 sm:w-8 object-contain relative z-10 bg-transparent logo-animate">
          </span>
          <div class="flex flex-col justify-center">
            <span
              class="font-bold uppercase text-gradient-animate text-[10px] sm:text-xs leading-tight max-w-[160px] sm:max-w-[280px] text-wrap text-left hidden sm:block">
              SISTEM INFORMASI MANAJEMEN KEANGGOTAAN DAN KEUANGAN
            </span>
            <span class="font-extrabold uppercase text-gradient-animate text-xs tracking-wide sm:hidden">
              SIM K&K
            </span>
          </div>
        </a>

        <!-- Main menu (horizontal) -->
        <ul class="hidden md:flex items-center nav-menu">
          @php $isActive = fn($url) => request()->fullUrlIs($url . '*'); @endphp

          @foreach($menus as $menu)
            @if($menu['permission'] && !auth()->user()->can($menu['permission'])) @continue @endif
            <li>
              <a href="{{ route($menu['route']) }}"
                class="nav-btn {{ $isActive(route($menu['route'])) ? 'is-active' : '' }}">
                {{ $menu['label'] }}
              </a>
            </li>
          @endforeach
        </ul>
      </div>

      <!-- Right: Actions -->
      <div class="flex items-center gap-0 sm:gap-1">
        <!-- Legacy theme switch (hidden) -->
        <div x-data class="hidden">
          <button
            class="inline-flex items-center justify-center h-9 w-9 rounded-lg bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700"
            @click="$store.theme.set('light')" title="Light">☀️</button>
          <button
            class="inline-flex items-center justify-center h-9 w-9 rounded-lg bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700"
            @click="$store.theme.set('dark')" title="Dark">🌙</button>
          <button
            class="inline-flex items-center justify-center h-9 w-9 rounded-lg bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700"
            @click="$store.theme.set('system')" title="System">🖥️</button>
        </div>

        <!-- Theme switch (new) -->
        <div x-data x-init="$store.theme.init()" class="hidden sm:flex items-center gap-1 ms-2 ps-2 border-l border-gray-200 dark:border-gray-700">
          <button type="button"
            class="inline-flex items-center justify-center h-8 w-8 rounded-md text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
            :class="{ 'text-indigo-600 dark:text-indigo-400 bg-indigo-50/50 dark:bg-indigo-900/20': $store.theme.mode==='light' }"
            @click="$store.theme.set('light')" title="Mode Terang" :aria-pressed="$store.theme.mode==='light'">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="12" cy="12" r="4" />
              <path
                d="M12 2v2M12 20v2M2 12h2M20 12h2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41" />
            </svg>
          </button>
          <button type="button"
            class="inline-flex items-center justify-center h-8 w-8 rounded-md text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
            :class="{ 'text-indigo-600 dark:text-indigo-400 bg-indigo-50/50 dark:bg-indigo-900/20': $store.theme.mode==='dark' }"
            @click="$store.theme.set('dark')" title="Mode Gelap" :aria-pressed="$store.theme.mode==='dark'">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z" />
            </svg>
          </button>
        </div>

        @auth
          <!-- User dropdown (Alpine) -->
          <div x-data="{open:false}" class="relative ms-1 sm:ms-2 ps-1 sm:ps-2 border-l border-gray-200 dark:border-gray-700">
            <button @click="open=!open"
            class="inline-flex items-center gap-1 h-8 rounded px-1.5 sm:px-2.5 text-xs sm:text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
              <span class="max-w-[80px] sm:max-w-[120px] truncate">{{ auth()->user()->nama }}</span>
              <svg class="w-3.5 h-3.5 opacity-60" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
              </svg>
            </button>
            <div x-cloak x-show="open" @click.outside="open=false" x-transition
              class="absolute right-0 mt-2 w-56 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-xl shadow-lg overflow-hidden z-50">
              <a href="{{ route('profile.edit') }}"
                class="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 border-b border-gray-100 dark:border-gray-800">Profil</a>
              @can('manage users')
                <a href="{{ route('admin.rbac.index') }}"
                  class="block px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 border-b border-gray-100 dark:border-gray-800">Kelola Role & Izin</a>
              @endcan
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                  class="w-full text-left px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800">Keluar</button>
              </form>
            </div>
          </div>
        @endauth

        <!-- Mobile menu button -->
        <button type="button"
          class="md:hidden inline-flex items-center justify-center h-8 w-8 rounded text-gray-500 hover:text-gray-900 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-800 transition-colors"
          @click="sidebarOpen = !sidebarOpen">
          <span class="sr-only">Buka menu</span>
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
            aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
          </svg>
        </button>
      </div>
    </div>

  </nav>

  <!-- ================= MOBILE SIDEBAR OVERLAY ================= -->
  <div x-cloak x-show="sidebarOpen" class="fixed inset-0 z-50 flex md:hidden" role="dialog" aria-modal="true">
    <!-- Overlay backdrop -->
    <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300"
      x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
      x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100"
      x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm"
      @click="sidebarOpen = false"></div>

    <!-- Sidebar panel -->
    <div x-show="sidebarOpen" x-transition:enter="transition ease-in-out duration-300 transform"
      x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
      x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0"
      x-transition:leave-end="-translate-x-full"
      class="relative flex w-full max-w-xs flex-1 flex-col bg-white dark:bg-gray-950 shadow-2xl" @click.stop>
      <!-- Sidebar Header & Close Button -->
      <div
        class="flex items-center justify-between px-6 py-5 border-b border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-900/10">
        <!-- Brand -->
        <div class="flex items-center gap-3">
          @php
            $logoPath = 'images/ikspi-logo.png';
            foreach (['logo-IKSPI.png', 'logo.png', 'images/logo-IKSPI.png', 'images/logo.png'] as $rel) {
              if (file_exists(public_path($rel))) {
                $logoPath = $rel;
                break;
              }
            }
          @endphp
          <img src="{{ asset($logoPath) }}" alt="Logo" class="h-8 w-8 object-contain">
          <span class="font-bold text-xs uppercase tracking-wide text-gray-900 dark:text-white leading-tight text-wrap">
            SISTEM INFORMASI MANAJEMEN KEANGGOTAAN DAN KEUANGAN
          </span>
        </div>

        <!-- Close Button (Inside Header) -->
        <button type="button"
          class="rounded-lg p-1.5 text-gray-400 hover:text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-500"
          @click="sidebarOpen = false">
          <span class="sr-only">Tutup menu</span>
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Mobile Navigation Links -->
      <div class="flex-1 overflow-y-auto px-4 py-5 space-y-1.5 scrollbar">
        @php $isActive = fn($url) => request()->fullUrlIs($url . '*'); @endphp

        @foreach($menus as $menu)
          @if($menu['permission'] && !auth()->user()->can($menu['permission'])) @continue @endif
          <a href="{{ route($menu['route']) }}"
            class="nav-btn-mobile {{ $isActive(route($menu['route'])) ? 'is-active' : '' }}">
            {{ $menu['label'] }}
          </a>
        @endforeach
      </div>

      <!-- Mobile Footer -->
      <div class="border-t border-gray-100 dark:border-gray-800 p-3.5 bg-gray-50 dark:bg-gray-900/50">
        <div class="space-y-3">
          <!-- Theme Toggle Mobile -->
          <div
            class="flex items-center justify-between p-3 rounded-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-sm">
            <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Tema Tampilan</span>
            <div class="flex items-center gap-1">
              <button @click="$store.theme.set('light')"
                :class="$store.theme.mode==='light' ? 'bg-gray-100 dark:bg-gray-700 text-amber-500 ring-1 ring-gray-200 dark:ring-gray-600' : 'text-gray-400 hover:text-gray-600'"
                class="p-1.5 rounded-md transition-all" title="Terang">☀️</button>
              <button @click="$store.theme.set('dark')"
                :class="$store.theme.mode==='dark' ? 'bg-gray-100 dark:bg-gray-700 text-indigo-400 ring-1 ring-gray-200 dark:ring-gray-600' : 'text-gray-400 hover:text-gray-600'"
                class="p-1.5 rounded-md transition-all" title="Gelap">🌙</button>
            </div>
          </div>

          @auth
            <div class="pt-1">
              <button @click="$refs.mobileLogoutForm.submit()"
                class="w-full flex items-center justify-center gap-2 px-4 py-2 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-lg shadow-sm transition-all active:scale-95">
                <span>🚪</span> Keluar
              </button>
              <form x-ref="mobileLogoutForm" method="POST" action="{{ route('logout') }}" class="hidden">
                @csrf
              </form>
            </div>
          @endauth
        </div>
      </div>
    </div>
  </div>

  <!-- ================= HEADER SLOT ================= -->
  @isset($header)
    <header class="bg-white dark:bg-gray-950">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        {{ $header }}
      </div>
    </header>
  @endisset

  <!-- ================= MAIN ================= -->
  <main class="py-3 sm:py-4 min-h-[calc(100dvh-3.5rem)] md:h-[calc(100vh-4rem)]">
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 min-h-full md:h-full">
      {{ $slot }}
    </div>
  </main>

  {{-- Global Flash Popup Notification --}}
  @include('partials.flash-popup')

  <!-- ================= TOAST CONTAINER (opsional) ================= -->
  <div x-data x-cloak class="fixed bottom-4 right-4 space-y-2 z-50">
    <template x-for="t in $store.ui?.toasts ?? []" :key="t.id">
      <div x-transition
        class="px-4 py-3 rounded-xl shadow border text-sm bg-white dark:bg-gray-900 border-gray-200 dark:border-gray-800"
        :class="{
               'text-emerald-700 bg-emerald-50 border-emerald-200 dark:bg-emerald-900/20 dark:text-emerald-300': t.type==='success',
               'text-amber-800 bg-amber-50 border-amber-200 dark:bg-amber-900/20 dark:text-amber-300': t.type==='warning',
               'text-rose-700 bg-rose-50 border-rose-200 dark:bg-rose-900/20 dark:text-rose-300': t.type==='danger',
             }">
        <span x-text="t.msg"></span>
      </div>
    </template>
  </div>
</body>

</html>
