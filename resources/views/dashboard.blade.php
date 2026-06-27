<x-app-layout>@section('title', 'Dashboard - Ranting Dukun')

    <!-- Background Decoration -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden" aria-hidden="true">
        <div
            class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] rounded-full bg-indigo-500/10 blur-[120px] animate-blob">
        </div>
        <div class="absolute top-[20%] -right-[5%] w-[35%] h-[35%] rounded-full bg-emerald-500/10 blur-[100px] animate-blob"
            style="animation-delay: 2s"></div>
        <div class="absolute -bottom-[10%] left-[20%] w-[30%] h-[30%] rounded-full bg-blue-500/10 blur-[80px] animate-blob"
            style="animation-delay: 4s"></div>
    </div>

    <div class="relative min-h-full md:h-full flex flex-col gap-3 md:gap-2 md:min-h-0 pb-3 md:pb-1">
        <!-- Header / Welcome -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-2 animate-fade-up">
            <div class="min-w-0">
                @php
                    $user = auth()->user();
                    $roleLabel = 'User';
                    if ($user?->hasRole('Super Admin')) {
                        $roleLabel = 'Super Admin';
                    } elseif ($user?->hasRole('Admin')) {
                        $roleLabel = 'Admin';
                    } elseif ($user && method_exists($user, 'getRoleNames')) {
                        $roleLabel = $user->getRoleNames()->first() ?? 'User';
                    }
                    $displayName = $user->nama ?? $user->name ?? 'User';
                    $normalizedRole = strtolower(trim(preg_replace('/\s+/', ' ', (string) $roleLabel)));
                    $normalizedName = strtolower(trim(preg_replace('/\s+/', ' ', (string) $displayName)));
                    $showBoth = $normalizedRole !== $normalizedName;
                @endphp
                <h1 class="text-base sm:text-2xl font-bold tracking-tight leading-tight break-words">
                    <span>Halo,</span>
                    @if($showBoth)
                        <span class="text-gradient-animate">{{ $roleLabel }}</span>
                        <span class="text-gray-500 dark:text-gray-400">-</span>
                        <span class="text-gradient-animate">{{ $displayName }}</span>!
                    @else
                        <span class="text-gradient-animate">{{ $displayName }}</span>!
                    @endif
                </h1>
                <span id="realtime-clock" class="mt-1 block text-xs sm:text-sm font-normal tabular-nums text-gray-500 dark:text-gray-400"></span>
            </div>
            <div class="flex w-full md:w-auto items-center gap-2">
                <a href="{{ route('dashboard.export.pdf') }}"
                    class="btn w-auto bg-gradient-to-r from-indigo-600 to-violet-600 text-white gap-1 shadow-sm hover:translate-y-0 text-[10px] px-2.5 sm:px-3 py-1 rounded-lg">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Ekspor PDF
                </a>
            </div>
        </div>

        <!-- KPI Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2 animate-fade-up animate-delay-1">
            <!-- Total Saldo -->
            <div class="glass rounded-xl p-2.5 sm:p-3 relative overflow-hidden group hover-lift">
                <div class="absolute -right-3 -bottom-3 w-16 h-16 text-indigo-500/10">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a1 1 0 100-2 1 1 0 000 2z" />
                    </svg>
                </div>
                <p class="text-[10px] sm:text-xs uppercase font-bold tracking-wider text-indigo-600 dark:text-indigo-400 mb-1">Total
                    Saldo Kas</p>
                <h3 class="text-base sm:text-xl font-bold leading-tight break-words">@rupiah($totalSaldo)</h3>
                <div class="mt-1 flex items-center gap-1.5">
                    <span class="badge badge-success px-1.5 py-0 text-[9px]">Aman</span>
                </div>
            </div>

            <!-- Total Anggota -->
            <div class="glass rounded-xl p-2.5 sm:p-3 relative overflow-hidden group hover-lift">
                <div class="absolute -right-3 -bottom-3 w-16 h-16 text-emerald-500/10">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3.005 3.005 0 013.75-2.906z" />
                    </svg>
                </div>
                <p class="text-[10px] sm:text-xs uppercase font-bold tracking-wider text-emerald-600 dark:text-emerald-400 mb-1">Total
                    Anggota</p>
                <h3 class="text-base sm:text-xl font-bold leading-tight">{{ number_format($totalMembers) }}</h3>
                <div class="mt-1 flex items-center gap-1">
                    <span class="text-[9px] text-gray-500">{{ $memberMale }} Lk · {{ $memberFemale }} Pr</span>
                </div>
            </div>

            <!-- Kas Masuk (Bulan Ini) -->
            <div class="glass rounded-xl p-2.5 sm:p-3 relative overflow-hidden group hover-lift">
                <div class="absolute -right-3 -bottom-3 w-16 h-16 text-blue-500/10">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <p class="text-[10px] sm:text-xs uppercase font-bold tracking-wider text-blue-600 dark:text-blue-400 mb-1">Kas Masuk
                </p>
                <h3 class="text-base sm:text-xl font-bold text-blue-600 leading-tight break-words">@rupiah($totalIncome)</h3>
                <p class="text-[9px] text-gray-500 mt-1">Total Keseluruhan</p>
            </div>

            <!-- Kas Keluar (Bulan Ini) -->
            <div class="glass rounded-xl p-2.5 sm:p-3 relative overflow-hidden group hover-lift">
                <div class="absolute -right-3 -bottom-3 w-16 h-16 text-rose-500/10">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M12 13a1 1 0 110 2H7a1 1 0 01-1-1V9a1 1 0 112 0v2.586l4.293-4.293a1 1 0 011.414 0L16 9.586l4.293-4.293a1 1 0 011.414 1.414l-5 5a1 1 0 01-1.414 0L13 9.414 9.414 13H12z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <p class="text-[10px] sm:text-xs uppercase font-bold tracking-wider text-rose-600 dark:text-rose-400 mb-1">Kas Keluar
                </p>
                <h3 class="text-base sm:text-xl font-bold text-rose-600 leading-tight break-words">@rupiah($totalExpense)</h3>
                <p class="text-[9px] text-gray-500 mt-1">Total Keseluruhan</p>
            </div>
        </div>

        <!-- Charts & Insights Row -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-2 animate-fade-up animate-delay-2 min-h-0 lg:h-[35%] lg:min-h-[200px] lg:shrink-0">
            <!-- Main Chart -->
            <div class="lg:col-span-8 card overflow-hidden flex flex-col min-h-[260px] lg:min-h-0">
                <div class="px-4 py-2 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold">Statistik Tahunan</h3>
                    </div>
                </div>
                <div class="px-3 py-1 relative w-full flex-1 min-h-[120px]">
                    <canvas id="trxChart"></canvas>
                </div>
            </div>

            <!-- Gender & Level Info -->
            <div class="lg:col-span-4 space-y-2 flex flex-col">


                <!-- Gender Chart (Mini Card) -->
                <div class="card flex-1 p-2.5 flex flex-col justify-center gap-2">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold">Gender</h3>
                        <div class="flex gap-2">
                            <div class="flex items-center gap-1"><span
                                    class="w-2 h-2 rounded-full bg-blue-500"></span><span class="text-[10px]">L</span>
                            </div>
                            <div class="flex items-center gap-1"><span
                                    class="w-2 h-2 rounded-full bg-pink-500"></span><span class="text-[10px]">P</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="relative h-14 w-14 shrink-0">
                            <canvas id="genderChart"></canvas>
                        </div>
                        <div class="flex-1 space-y-4">
                            <div>
                                <div class="flex justify-between items-end mb-1">
                                    <span class="text-xs text-gray-500">Pria</span>
                                    <span class="text-sm font-bold">{{ $memberMale }}</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar bg-blue-500"
                                        style="width: {{ $totalMembers ? ($memberMale / $totalMembers * 100) : 0 }}%">
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between items-end mb-1">
                                    <span class="text-xs text-gray-500">Wanita</span>
                                    <span class="text-sm font-bold">{{ $memberFemale }}</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar bg-pink-500"
                                        style="width:{{ $totalMembers ? ($memberFemale / $totalMembers * 100) : 0 }}%">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tables Row -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-2 animate-fade-up animate-delay-3 md:flex-1 md:min-h-0">
            <!-- Leading Wilayah -->
            <div class="lg:col-span-4 card overflow-hidden flex flex-col">
                <div class="px-4 py-2 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                    <h3 class="text-sm font-bold">Top Sub Ranting</h3>
                </div>
                <div class="flex-1 overflow-y-auto custom-scrollbar px-3 py-1.5 space-y-2 min-h-0">
                    @forelse($subrayonStats as $row)
                        @php $pct = $totalMembers > 0 ? (int) ($row->total / $totalMembers * 100) : 0; @endphp
                        <div class="group">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 rounded-xl bg-gray-50 dark:bg-gray-800 flex items-center justify-center font-bold text-gray-500 border border-gray-100 dark:border-gray-700 transition-colors group-hover:bg-indigo-50 group-hover:text-indigo-600">
                                        {{ $loop->iteration }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold">{{ $row->sub_ranting }}</div>
                                        <div
                                            class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-tighter">
                                            {{ $row->total }} Anggota
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-sm font-extrabold">{{ $row->total }}</div>
                                    <div class="text-[10px] text-gray-500 dark:text-gray-400">Total Data</div>
                                </div>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @empty
                        <div class="empty border-none shadow-none py-10">
                            <div
                                class="w-16 h-16 mx-auto mb-4 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center text-gray-300">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <h4 class="empty-title">Data Wilayah Kosong</h4>
                            <p class="empty-desc">Belum ada anggota yang terdaftar di wilayah manapun.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Recent Cash Transactions -->
            <div class="lg:col-span-4 card overflow-hidden flex flex-col">
                <div class="px-4 py-2 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                    <h3 class="text-sm font-bold">Kas Terbaru</h3>
                    <a href="{{ route('kas.index') }}" class="btn btn-ghost btn-xs text-emerald-600">Lihat Semua</a>
                </div>
                <div class="overflow-y-auto custom-scrollbar flex-1 min-h-0">
                    <table class="table-modern w-full text-left">
                        <thead>
                            <tr class="text-[10px] uppercase tracking-wider text-gray-500 dark:text-gray-400 border-b border-gray-100 dark:border-gray-800">
                                <th class="px-3 py-1 font-normal">Tanggal</th>
                                <th class="px-3 py-1 font-normal">Jumlah</th>
                                <th class="px-3 py-1 font-normal text-center">Tipe</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 dark:divide-gray-800/50">
                            @foreach($recentTransactions as $trx)
                                <tr>
                                    <td class="px-3 py-1">
                                        <div class="text-xs font-bold">{{ \Carbon\Carbon::parse($trx->tanggal)->format('d/m/y') }}</div>
                                        <div class="text-[9px] text-gray-400 truncate max-w-[100px]">{{ $trx->keterangan ?? 'No desc' }}</div>
                                    </td>
                                    <td class="px-3 py-1">
                                        <div class="text-xs font-bold @if($trx->tipe_id == 1) text-emerald-600 @else text-rose-600 @endif">
                                            {{ $trx->tipe_id == 1 ? '+' : '-' }}@rupiah($trx->jumlah)
                                        </div>
                                    </td>
                                    <td class="px-3 py-1 text-center">
                                        <span class="badge @if($trx->tipe_id == 1) badge-success @else badge-error @endif text-[8px] px-1 py-0 uppercase">
                                            {{ $trx->tipeKas->nama_tipe ?? '-' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                            @if($recentTransactions->isEmpty())
                                <tr>
                                    <td colspan="3" class="px-6 py-10 text-center text-gray-400 italic">Belum ada transaksi.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Newest Members -->
            <div class="lg:col-span-4 card overflow-hidden flex flex-col">
                <div class="px-3 sm:px-4 py-1.5 sm:py-2 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                    <h3 class="text-xs sm:text-sm font-bold">Anggota Terbaru</h3>
                    <a href="{{ route('members.index') }}" class="btn btn-ghost btn-xs text-[9px] sm:text-xs text-indigo-600">Lihat Semua</a>
                </div>
                <div class="overflow-y-auto custom-scrollbar flex-1 min-h-0">
                    <table class="table-modern w-full text-left">
                        <thead>
                            <tr
                                class="text-[8px] sm:text-[10px] uppercase tracking-wider text-gray-500 dark:text-gray-400 border-b border-gray-100 dark:border-gray-800">
                                <th class="px-2 sm:px-3 py-1 font-normal">Identitas</th>
                                <th class="px-2 sm:px-3 py-1 font-normal">Sub</th>
                                <th class="px-2 sm:px-3 py-1 font-normal text-center">Tingkat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 dark:divide-gray-800/50">
                            @foreach($members as $m)
                                <tr>
                                    <td class="px-2 sm:px-3 py-1">
                                        <div class="flex items-center gap-1.5 sm:gap-2">
                                            @php
                                                $parts = explode(' ', $m->nama);
                                                $abbr = strtoupper(substr($parts[0] ?? '', 0, 1) . substr($parts[1] ?? ($parts[0] ?? ''), 0, 1));
                                            @endphp
                                            <div class="avatar-fallback !size-6 sm:!size-7 text-[8px] sm:text-[9px] shrink-0">{{ $abbr }}</div>
                                            <div class="min-w-0">
                                                <div class="text-[10px] sm:text-xs leading-tight font-semibold sm:font-bold">{{ $m->nama }}</div>
                                                <div class="text-[8px] sm:text-[9px] leading-tight text-gray-500 dark:text-gray-400 capitalize">
                                                    {{ $m->jenisKelamin->nama ?? '-' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-2 sm:px-3 py-1 text-[10px] sm:text-xs leading-tight">{{ $m->subRanting->nama_sub_ranting ?? '-' }}</td>
                                    <td class="px-2 sm:px-3 py-1 text-center">
                                        <span class="badge badge-info text-[8px] sm:text-[9px] px-1 py-0">
                                            {{ $m->tingkat->nama_tingkat ?? '-' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                            @if($members->isEmpty())
                                <tr>
                                    <td colspan="4" class="px-6 py-20 text-center text-gray-400 italic">Belum ada anggota
                                        baru.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const isDark = document.documentElement.classList.contains('dark');
            const gridColor = isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)';
            const labelColor = isDark ? '#94a3b8' : '#64748b';

            // Global Chart Defaults
            Chart.defaults.font.family = "'Figtree', sans-serif";
            Chart.defaults.color = labelColor;
            // Formatting function
            const formatRupiah = (val) => {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
            };

            // 1. STATISTIK TAHUNAN (Area Chart)
            const trxCtx = document.getElementById('trxChart').getContext('2d');

            new Chart(trxCtx, {
                type: 'line',
                data: {
                    labels: @json($bulan),
                    datasets: [
                        {
                            label: 'Masuk',
                            data: @json($monthlyIncome),
                            borderColor: '#10b981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            borderWidth: 2,
                            tension: 0.4,
                            fill: true,
                            pointRadius: 2,
                        },
                        {
                            label: 'Keluar',
                            data: @json($monthlyExpense),
                            borderColor: '#ef4444',
                            backgroundColor: 'rgba(239, 68, 68, 0.1)',
                            borderWidth: 2,
                            tension: 0.4,
                            fill: true,
                            pointRadius: 2,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        intersect: false,
                        mode: 'index',
                    },
                    plugins: {
                        legend: { 
                            display: true, 
                            position: 'top', 
                            align: 'end',
                            labels: {
                                boxWidth: 8,
                                usePointStyle: true,
                                font: { size: 10 }
                            }
                        },
                        tooltip: {
                            backgroundColor: isDark ? '#1e293b' : '#fff',
                            titleColor: isDark ? '#fff' : '#1e293b',
                            bodyColor: isDark ? '#cbd5e1' : '#475569',
                            borderColor: gridColor,
                            borderWidth: 1,
                            padding: 12,
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': ' + formatRupiah(context.raw);
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { font: { size: 10 } }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: gridColor },
                            ticks: {
                                font: { size: 9 },
                                callback: value => value >= 1000000 ? (value/1000000).toFixed(1) + 'jt' : (value >= 1000 ? (value/1000).toFixed(0) + 'rb' : value)
                            }
                        }
                    }
                }
            });

            // 2. GENDER DONUT
            const genCtx = document.getElementById('genderChart').getContext('2d');
            new Chart(genCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Pria', 'Wanita'],
                    datasets: [{
                        data: [{{ $memberMale }}, {{ $memberFemale }}],
                        backgroundColor: ['#3b82f6', '#ec4899'],
                        hoverOffset: 4,
                        borderWidth: 0,
                        weight: 0.5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '75%',
                    plugins: { legend: { display: false } }
                }
            });

            // 3. REALTIME CLOCK
            function updateClock() {
                const now = new Date();
                const clock = document.getElementById('realtime-clock');
                if (clock) {
                    clock.innerText = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                }
            }
            setInterval(updateClock, 1000);
            updateClock();
        });
    </script>

    <style>
        .animate-blob {
            animation: blob 10s infinite;
        }

        @keyframes blob {
            0% {
                transform: scale(1);
            }

            33% {
                transform: scale(1.1) translate(20px, -20px);
            }

            66% {
                transform: scale(0.9) translate(-20px, 20px);
            }

            100% {
                transform: scale(1);
            }
        }
    </style>
</x-app-layout>
