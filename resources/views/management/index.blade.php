<x-app-layout>
    <div class="container-page h-[calc(100vh-4rem)] flex flex-col overflow-hidden pb-2">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-2 animate-fade-up flex-shrink-0 mb-2">
            <div>
                <h1 class="text-base md:text-lg font-extrabold tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500">
                    Struktur Kepengurusan
                </h1>
                <p class="text-[9px] text-gray-500">IKS.PI Kera Sakti Ranting Dukun • Periode {{ date('Y') }}-{{ date('Y') + 4 }}</p>
            </div>
            <div class="flex items-center gap-2" x-data="{ showReportModal: false }">
                <span class="badge badge-info px-3 py-1 text-[10px] shadow-sm">Total: {{ $totalMembers }}</span>
                <button @click="showReportModal = true" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-[10px] font-bold uppercase tracking-wide bg-indigo-600 text-white hover:bg-indigo-700 transition-all shadow-sm active:scale-95">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                    <span>Laporan</span>
                </button>

                <template x-teleport="body">
                    <div x-cloak x-show="showReportModal" class="modal z-[60]">
                        <div class="modal-backdrop bg-gray-900/60 backdrop-blur-md" @click="showReportModal = false"></div>
                        <div class="modal-card w-full max-w-lg animate-fade-up">
                            <div class="card-body p-8">
                                <div class="flex items-center justify-between mb-8">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg></div>
                                        <div>
                                            <h3 class="text-xl font-extrabold tracking-tight">Export Laporan Pengurus</h3>
                                            <p class="text-[10px] text-gray-500 font-medium uppercase tracking-widest mt-0.5">Filter sebelum mencetak</p>
                                        </div>
                                    </div>
                                    <button class="btn btn-ghost btn-sm btn-circle" @click="showReportModal = false">✕</button>
                                </div>
                                <form x-data="{ format: 'pdf' }" :action="format === 'pdf' ? '{{ route('management.export.pdf') }}' : '{{ route('management.export.excel') }}'" method="GET" class="space-y-4">
                                    <div class="form-control">
                                        <label class="label py-1"><span class="label-text text-[10px] font-bold uppercase text-gray-400 tracking-wider">Filter Jabatan</span></label>
                                        @php $roleOptions = $membersByRole->keys()->mapWithKeys(fn($role) => [$role => $role])->toArray(); @endphp
                                        <x-custom-select name="jabatan" :options="$roleOptions" placeholder="Semua Jabatan" searchable="true" class="h-9" />
                                    </div>
                                    <div class="form-control">
                                        <label class="label py-1"><span class="label-text text-[10px] font-bold uppercase text-gray-400 tracking-wider">Pilih Format Laporan</span></label>
                                        <div class="grid grid-cols-2 gap-4">
                                            <label class="relative cursor-pointer group">
                                                <input type="radio" x-model="format" value="pdf" class="peer sr-only">
                                                <div class="p-4 rounded-2xl border-2 border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-900 group-hover:border-rose-500/30 peer-checked:border-rose-500 peer-checked:bg-rose-50/10 transition-all flex flex-col items-center gap-2"><svg class="w-8 h-8 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg><span class="text-xs font-bold">Dokumen PDF</span></div>
                                            </label>
                                            <label class="relative cursor-pointer group">
                                                <input type="radio" x-model="format" value="excel" class="peer sr-only">
                                                <div class="p-4 rounded-2xl border-2 border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-900 group-hover:border-emerald-500/30 peer-checked:border-emerald-500 peer-checked:bg-emerald-50/10 transition-all flex flex-col items-center gap-2"><svg class="w-8 h-8 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg><span class="text-xs font-bold">Sheet Excel</span></div>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="pt-4">
                                        <button type="submit" class="btn btn-indigo w-full h-12 gap-3 group"><svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg><span class="font-bold">Download Laporan Pengurus</span></button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </template>

                @can('manage members')
                    <a href="{{ route('management.create') }}" class="btn btn-accent btn-shine px-3 py-1.5 shadow-sm text-xs gap-1"><svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>Kelola</a>
                @endcan
            </div>
        </div>

        {{-- ============================================ --}}
        {{-- BAGAN STRUKTUR ORGANISASI                    --}}
        {{-- ============================================ --}}
        <div class="rounded-2xl shadow-2xl shadow-indigo-950/50 overflow-hidden animate-fade-up animate-delay-1 flex-1 min-h-0 flex flex-col border border-indigo-500/20"
             style="background: linear-gradient(135deg, #0a0824 0%, #14114a 50%, #0a0824 100%);">

            <!-- Decorative Header Banner -->
            <div class="relative px-4 py-3 text-center overflow-hidden">
                <!-- Decorative pattern -->
                <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 50%, rgba(139,92,246,0.4) 0%, transparent 50%), radial-gradient(circle at 80% 50%, rgba(99,102,241,0.4) 0%, transparent 50%);"></div>
                <div class="absolute inset-0 bg-gradient-to-b from-transparent to-black/20"></div>

                <div class="relative">
                    <div class="inline-flex items-center gap-2 mb-1">
                        <div class="h-px w-8 bg-gradient-to-r from-transparent to-indigo-400"></div>
                        <h2 class="text-sm md:text-base font-black tracking-[0.2em] uppercase bg-clip-text text-transparent bg-gradient-to-r from-indigo-200 via-purple-200 to-pink-200">Struktur Organisasi</h2>
                        <div class="h-px w-8 bg-gradient-to-l from-transparent to-indigo-400"></div>
                    </div>
                    <p class="text-xs md:text-sm font-bold tracking-wide text-white">IKS.PI KERA SAKTI · RANTING DUKUN</p>
                    <p class="text-[10px] font-semibold tracking-[0.3em] uppercase text-indigo-300/80 mt-0.5">Periode {{ date('Y') }}-{{ date('Y') + 4 }}</p>
                </div>
            </div>

            <!-- Org Chart Body -->
            <div class="relative px-4 py-5 overflow-x-auto overflow-y-auto flex-1 min-h-0"
                 style="background:
                    radial-gradient(circle at 20% 30%, rgba(99,102,241,0.08) 0%, transparent 40%),
                    radial-gradient(circle at 80% 70%, rgba(139,92,246,0.08) 0%, transparent 40%),
                    #050414;">
                <!-- Subtle grid pattern -->
                <div class="absolute inset-0 opacity-[0.03] pointer-events-none"
                     style="background-image: linear-gradient(rgba(255,255,255,0.5) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.5) 1px, transparent 1px); background-size: 30px 30px;"></div>

                <div class="relative min-w-[1100px] mx-auto">
                    @php
                        $advisor = $orgAdvisor;
                        $top = $orgTop;
                        $deputy = $orgDeputy;
                        $sek1 = optional($membersByRole->get('Sekretaris I'))->first();
                        $sek2 = optional($membersByRole->get('Sekretaris II'))->first();
                        $bend = optional($membersByRole->get('Bendahara'))->first();
                        $bidangColumns = collect($orgColumns)->filter(fn($c) => $c['title'] !== 'Sekretariat')->values();
                        $hasSekretariat = $deputy || $sek1 || $sek2 || $bend;

                        $activeBidang = $bidangColumns->filter(function($col) use ($membersByRole){
                            foreach($col['roles'] as $r){
                                if(($membersByRole->get($r) ?? collect())->isNotEmpty()){
                                    return true;
                                }
                            }
                            return false;
                        })->values();
                        $activeBidangCount = $activeBidang->count();

                        $sekActive = [];
                        if($deputy) $sekActive[] = 0;
                        if($sek1 || $sek2) $sekActive[] = 1;
                        if($bend) $sekActive[] = 2;

                        // Line color for clean look
                        $lineClass = 'bg-gradient-to-b from-indigo-400 to-purple-500';
                        $lineHClass = 'bg-gradient-to-r from-indigo-400 via-purple-400 to-indigo-400';
                    @endphp

                    {{-- LEVEL 1: Penasehat (top center) --}}
                    @if($advisor)
                        <div class="flex justify-center">
                            @include('management.partials.org-card', [
                                'role' => 'PENASEHAT',
                                'name' => $advisor->nama ?? '—',
                                'noInduk' => $advisor->no_induk ?? null,
                                'rayon' => $advisor->rayon ?? null,
                                'photo' => $advisor->photo ?? null,
                                'variant' => 'header'
                            ])
                        </div>
                        @if($top)
                            <div class="flex justify-center"><div class="w-0.5 h-5 {{ $lineClass }} shadow-sm shadow-indigo-500/50"></div></div>
                        @endif
                    @endif

                    {{-- LEVEL 2: Ketua Ranting --}}
                    @if($top)
                        <div class="flex justify-center">
                            @include('management.partials.org-card', [
                                'role' => 'KETUA RANTING',
                                'name' => $top->nama ?? '—',
                                'noInduk' => $top->no_induk ?? null,
                                'rayon' => $top->rayon ?? null,
                                'photo' => $top->photo ?? null,
                                'variant' => 'top'
                            ])
                        </div>
                    @endif

                    {{-- LEVEL 3: Sekretariat --}}
                    @if($hasSekretariat && $top)
                        <div class="flex justify-center"><div class="w-0.5 h-5 {{ $lineClass }} shadow-sm shadow-indigo-500/50"></div></div>

                        @if(count($sekActive) > 1)
                            @php
                                $positions = [16.67, 50, 83.33];
                                $leftPct = $positions[$sekActive[0]];
                                $rightPct = $positions[end($sekActive)];
                            @endphp
                            <div class="relative h-0.5">
                                <div class="absolute top-0 h-0.5 {{ $lineHClass }}" style="left: {{ $leftPct }}%; width: {{ $rightPct - $leftPct }}%;"></div>
                            </div>
                        @endif

                        <div class="grid grid-cols-3 gap-4">
                            <div class="flex justify-center">@if($deputy)<div class="w-0.5 h-4 {{ $lineClass }}"></div>@endif</div>
                            <div class="flex justify-center">@if($sek1 || $sek2)<div class="w-0.5 h-4 {{ $lineClass }}"></div>@endif</div>
                            <div class="flex justify-center">@if($bend)<div class="w-0.5 h-4 {{ $lineClass }}"></div>@endif</div>
                        </div>

                        <div class="grid grid-cols-3 gap-4 mt-1">
                            <div class="flex justify-center">
                                @if($deputy)
                                    @include('management.partials.org-card', [
                                        'role' => 'WAKIL KETUA RANTING',
                                        'name' => $deputy->nama,
                                        'noInduk' => $deputy->no_induk ?? null,
                                        'rayon' => $deputy->rayon ?? null,
                                        'photo' => $deputy->photo ?? null,
                                        'variant' => 'sub'
                                    ])
                                @endif
                            </div>
                            <div class="flex flex-col items-center gap-2">
                                @if($sek1)
                                    @include('management.partials.org-card', [
                                        'role' => 'SEKRETARIS I',
                                        'name' => $sek1->nama,
                                        'noInduk' => $sek1->no_induk ?? null,
                                        'rayon' => $sek1->rayon ?? null,
                                        'photo' => $sek1->photo ?? null,
                                        'variant' => 'sub'
                                    ])
                                @endif
                                @if($sek2)
                                    @include('management.partials.org-card', [
                                        'role' => 'SEKRETARIS II',
                                        'name' => $sek2->nama,
                                        'noInduk' => $sek2->no_induk ?? null,
                                        'rayon' => $sek2->rayon ?? null,
                                        'photo' => $sek2->photo ?? null,
                                        'variant' => 'sub'
                                    ])
                                @endif
                            </div>
                            <div class="flex justify-center">
                                @if($bend)
                                    @include('management.partials.org-card', [
                                        'role' => 'BENDAHARA',
                                        'name' => $bend->nama,
                                        'noInduk' => $bend->no_induk ?? null,
                                        'rayon' => $bend->rayon ?? null,
                                        'photo' => $bend->photo ?? null,
                                        'variant' => 'sub'
                                    ])
                                @endif
                            </div>
                        </div>
                    @endif

                    {{-- LEVEL 4: Bidang-bidang --}}
                    @if($activeBidangCount > 0 && $top)
                        <!-- Section divider for Bidang -->
                        <div class="flex justify-center mt-4 mb-2">
                            <div class="flex items-center gap-2">
                                <div class="h-px w-12 bg-gradient-to-r from-transparent to-indigo-400"></div>
                                <span class="text-[9px] font-bold uppercase tracking-[0.3em] text-indigo-300/70">Bidang</span>
                                <div class="h-px w-12 bg-gradient-to-l from-transparent to-indigo-400"></div>
                            </div>
                        </div>

                        <div class="flex justify-center"><div class="w-0.5 h-4 {{ $lineClass }} shadow-sm shadow-indigo-500/50"></div></div>

                        @if($activeBidangCount > 1)
                            <div class="relative h-0.5">
                                <div class="absolute top-0 h-0.5 {{ $lineHClass }}" style="left: {{ 100 / ($activeBidangCount * 2) }}%; right: {{ 100 / ($activeBidangCount * 2) }}%;"></div>
                            </div>
                        @endif

                        <div class="grid gap-3" style="grid-template-columns: repeat({{ $activeBidangCount }}, minmax(0, 1fr));">
                            @foreach($activeBidang as $col)
                                <div class="flex justify-center"><div class="w-0.5 h-4 {{ $lineClass }}"></div></div>
                            @endforeach
                        </div>

                        <div class="grid gap-3 mt-1" style="grid-template-columns: repeat({{ $activeBidangCount }}, minmax(0, 1fr));">
                            @foreach($activeBidang as $col)
                                @php
                                    $ketuaBidang = null;
                                    foreach($col['roles'] as $r){
                                        if(str_starts_with($r, 'Ketua')){
                                            $ketuaBidang = optional($membersByRole->get($r))->first();
                                            break;
                                        }
                                    }
                                    $anggotaList = collect($col['roles'])
                                        ->filter(fn($r) => !str_starts_with($r, 'Ketua'))
                                        ->flatMap(fn($r) => $membersByRole->get($r) ?? collect())
                                        ->filter()
                                        ->values();
                                @endphp
                                <div class="flex flex-col items-center gap-1.5">
                                    @if($ketuaBidang)
                                        @include('management.partials.org-card', [
                                            'role' => 'KETUA BIDANG ' . strtoupper($col['title']),
                                            'name' => $ketuaBidang->nama,
                                            'noInduk' => $ketuaBidang->no_induk ?? null,
                                            'rayon' => $ketuaBidang->rayon ?? null,
                                            'photo' => $ketuaBidang->photo ?? null,
                                            'variant' => 'bidang',
                                            'wide' => true,
                                        ])

                                        @if($anggotaList->isNotEmpty())
                                            <div class="w-0.5 h-3 {{ $lineClass }}"></div>
                                        @endif
                                    @endif

                                    @if($anggotaList->isNotEmpty())
                                        <div class="w-full space-y-1.5">
                                            @foreach($anggotaList as $a)
                                                @include('management.partials.org-card', [
                                                    'role' => 'ANGGOTA',
                                                    'name' => $a->nama ?? '—',
                                                    'noInduk' => $a->no_induk ?? null,
                                                    'rayon' => $a->rayon ?? null,
                                                    'photo' => $a->photo ?? null,
                                                    'variant' => 'member',
                                                    'wide' => true,
                                                ])
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
