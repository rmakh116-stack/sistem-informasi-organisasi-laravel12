<x-app-layout>
    @php
        $rawSaldoForValidation = (int) ($rawSaldo ?? $saldo ?? 0);
        $categoryOptions = $categoryOptions ?? ['income' => [], 'expense' => []];
    @endphp

    <div class="h-full flex flex-col gap-4 pb-2">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 animate-fade-up">
            <div>
                <h1
                    class="text-3xl md:text-4xl font-extrabold tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-emerald-500">
                    Manajemen Kas
                </h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Kelola arus kas masuk dan keluar organisasi dengan
                    transparan.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2" x-data="{ showReportModal: false }">
                <!-- Report Filter Button -->
                <button @click="showReportModal = true"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wide bg-indigo-600 text-white hover:bg-indigo-700 transition-all shadow-md hover:shadow-lg active:scale-95 group">
                    <svg class="w-4 h-4 transition-transform group-hover:rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <span>Laporan & Filter</span>
                </button>

                <!-- Report Modal -->
                <template x-teleport="body">
                    <div x-cloak x-show="showReportModal" class="modal z-[60]">
                        <div class="modal-backdrop bg-gray-900/60 backdrop-blur-md" @click="showReportModal = false"></div>
                        <div class="modal-card w-full max-w-lg animate-fade-up">
                            <div class="card-body p-8">
                                <div class="flex items-center justify-between mb-8">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-500">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                        </div>
                                        <div>
                                            <h3 class="text-xl font-extrabold tracking-tight">Export Laporan</h3>
                                            <p class="text-[10px] text-gray-500 font-medium uppercase tracking-widest mt-0.5">Filter sebelum mencetak</p>
                                        </div>
                                    </div>
                                    <button class="btn btn-ghost btn-sm btn-circle" @click="showReportModal = false">✕</button>
                                </div>

                                <form x-data="{ format: 'pdf' }" :action="format === 'pdf' ? '{{ route('kas.export.pdf') }}' : (format === 'excel' ? '{{ route('kas.export.excel') }}' : '{{ route('kas.send.wa') }}')" :method="format === 'wa' ? 'POST' : 'GET'" class="space-y-4">
                                    @csrf
                                    <div class="grid grid-cols-2 gap-x-4 gap-y-2">
                                        <div class="form-control">
                                            <label class="label py-1"><span class="label-text text-[10px] font-bold uppercase text-gray-400 tracking-wider">Mulai Tanggal</span></label>
                                            <input type="date" name="start_date" class="input input-bordered h-9 text-xs" value="{{ now()->startOfMonth()->format('Y-m-d') }}">
                                        </div>
                                        <div class="form-control">
                                            <label class="label py-1"><span class="label-text text-[10px] font-bold uppercase text-gray-400 tracking-wider">Sampai Tanggal</span></label>
                                            <input type="date" name="end_date" class="input input-bordered h-9 text-xs" value="{{ now()->format('Y-m-d') }}">
                                        </div>
                                        <div class="form-control">
                                            <label class="label py-1"><span class="label-text text-[10px] font-bold uppercase text-gray-400 tracking-wider">Tipe Transaksi</span></label>
                                            <x-custom-select name="type" :options="['all' => 'Semua Tipe', 'income' => 'Hanya Uang Masuk', 'expense' => 'Hanya Uang Keluar']" placeholder="Semua Tipe" class="h-9" />
                                        </div>
                                        <div class="form-control">
                                            <label class="label py-1"><span class="label-text text-[10px] font-bold uppercase text-gray-400 tracking-wider">Kategori</span></label>
                                            <x-custom-select name="kategori" :options="$categories" placeholder="Semua Kategori" searchable="true" class="h-9" />
                                        </div>
                                    </div>

                                    <div class="form-control pt-2">
                                        <label class="label"><span class="label-text text-[10px] font-bold uppercase text-gray-400 tracking-wider">Pilih Format Laporan</span></label>
                                        <div class="grid grid-cols-3 gap-3">
                                            <label class="relative cursor-pointer group">
                                                <input type="radio" x-model="format" value="pdf" class="peer sr-only">
                                                <div class="p-3 rounded-xl border-2 border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-900 group-hover:border-rose-500/30 peer-checked:border-rose-500 peer-checked:bg-rose-50/10 transition-all flex flex-col items-center gap-2">
                                                    <svg class="w-6 h-6 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                                                    <span class="text-[10px] font-bold">PDF</span>
                                                </div>
                                            </label>
                                            <label class="relative cursor-pointer group">
                                                <input type="radio" x-model="format" value="excel" class="peer sr-only">
                                                <div class="p-3 rounded-xl border-2 border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-900 group-hover:border-emerald-500/30 peer-checked:border-emerald-500 peer-checked:bg-emerald-50/10 transition-all flex flex-col items-center gap-2">
                                                    <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                                    <span class="text-[10px] font-bold">Excel</span>
                                                </div>
                                            </label>
                                            <label class="relative cursor-pointer group">
                                                <input type="radio" x-model="format" value="wa" class="peer sr-only">
                                                <div class="p-3 rounded-xl border-2 border-gray-100 dark:border-gray-800 bg-gray-50/50 dark:bg-gray-900 group-hover:border-emerald-500/30 peer-checked:border-emerald-500 peer-checked:bg-emerald-50/10 transition-all flex flex-col items-center gap-2">
                                                    <svg class="w-6 h-6 text-emerald-600" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" /></svg>
                                                    <span class="text-[10px] font-bold">WhatsApp</span>
                                                </div>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="pt-4">
                                        <button type="submit" class="btn btn-indigo w-full h-12 gap-3 group">
                                            <svg x-show="format !== 'wa'" class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                            <svg x-show="format === 'wa'" class="w-5 h-5 transition-transform group-hover:scale-110" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" /></svg>
                                            <span x-text="format === 'wa' ? 'Kirim Laporan via WhatsApp' : 'Download Laporan'" class="font-bold"></span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </template>

                <div class="h-6 w-px bg-gray-200 dark:bg-gray-700 mx-1"></div>

                <a href="{{ route('kas.create', ['type' => 'income']) }}"
                    class="btn btn-sm bg-emerald-500 hover:bg-emerald-600 text-white border-none gap-2 shadow-md">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Uang Masuk
                </a>
                <a href="{{ route('kas.create', ['type' => 'expense']) }}"
                    class="btn btn-sm bg-rose-500 hover:bg-rose-600 text-white border-none gap-2 shadow-md">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                    </svg>
                    Uang Keluar
                </a>
            </div>
        </div>

        @if(session('success'))
            <div
                class="animate-fade-up bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 text-emerald-700 dark:text-emerald-400 px-4 py-3 rounded-xl flex items-center gap-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div
                class="animate-fade-up bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-400 px-4 py-3 rounded-xl flex items-center gap-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm font-medium">{{ session('error') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 animate-fade-up animate-delay-1 shrink-0">
            <div class="glass rounded-2xl p-6 relative overflow-hidden group">
                <div
                    class="absolute -right-4 -bottom-4 w-24 h-24 text-gray-400/10 transition-transform group-hover:scale-110">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a1 1 0 100-2 1 1 0 000 2z" />
                    </svg>
                </div>
                <p class="text-xs uppercase font-bold tracking-wider text-gray-500 mb-1">Total Saldo</p>
                <h3 class="text-3xl font-extrabold">@rupiah($saldo)</h3>
            </div>

            <div class="glass rounded-2xl p-6 relative overflow-hidden group">
                <div
                    class="absolute -right-4 -bottom-4 w-24 h-24 text-emerald-500/10 transition-transform group-hover:scale-110">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <p class="text-xs uppercase font-bold tracking-wider text-emerald-600 dark:text-emerald-400 mb-1">Total
                    Pemasukan</p>
                <h3 class="text-3xl font-extrabold text-emerald-600">@rupiah($incomeTotal)</h3>
            </div>

            <div class="glass rounded-2xl p-6 relative overflow-hidden group">
                <div
                    class="absolute -right-4 -bottom-4 w-24 h-24 text-rose-500/10 transition-transform group-hover:scale-110">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M12 13a1 1 0 110 2H7a1 1 0 01-1-1V9a1 1 0 112 0v2.586l4.293-4.293a1 1 0 011.414 0L16 9.586l4.293-4.293a1 1 0 011.414 1.414l-5 5a1 1 0 01-1.414 0L13 9.414 9.414 13H12z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <p class="text-xs uppercase font-bold tracking-wider text-rose-600 dark:text-rose-400 mb-1">Total
                    Pengeluaran</p>
                <h3 class="text-3xl font-extrabold text-rose-600">@rupiah($expenseTotal)</h3>
            </div>
        </div>

        <div class="flex-1 min-h-0 grid grid-cols-1 lg:grid-cols-12 gap-4 animate-fade-up">
            <!-- Table Section (Main CRUD) -->
            <div class="lg:col-span-7 card overflow-hidden flex flex-col min-h-0">
                <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between shrink-0 bg-gray-50/50 dark:bg-gray-800/50">
                    <h3 class="text-sm font-bold flex items-center gap-2">
                        <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        Riwayat Transaksi
                    </h3>
                    @if($transactions->hasPages())
                        <div class="flex items-center gap-2">
                            <select onchange="window.location.href=this.value" class="text-[10px] border border-gray-200 dark:border-gray-600 rounded px-1 py-0.5 bg-white dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                                @foreach([10, 20, 50, 100] as $size)
                                    <option value="{{ request()->fullUrlWithQuery(['per_page' => $size, 'page' => 1]) }}" {{ request('per_page', 20) == $size ? 'selected' : '' }}>{{ $size }}/hal</option>
                                @endforeach
                            </select>
                            <div class="flex items-center gap-1">
                                <a href="{{ $transactions->previousPageUrl() }}" class="p-1 rounded bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 hover:bg-gray-50 {{ $transactions->onFirstPage() ? 'opacity-50 pointer-events-none' : '' }}">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7"/></svg>
                                </a>
                                <span class="text-[10px] font-medium px-2">{{ $transactions->currentPage() }} / {{ $transactions->lastPage() }}</span>
                                <a href="{{ $transactions->nextPageUrl() }}" class="p-1 rounded bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 hover:bg-gray-50 {{ !$transactions->hasMorePages() ? 'opacity-50 pointer-events-none' : '' }}">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="overflow-y-auto custom-scrollbar flex-1 min-h-0">
                    <table class="table-modern w-full">
                        <thead class="sticky top-0 z-10">
                            <tr class="text-[10px] uppercase tracking-[0.15em] text-gray-400 border-b border-gray-100 dark:border-gray-800 bg-white dark:bg-slate-900">
                                <th class="pl-6 pr-4 py-6 font-medium text-left bg-inherit">Tanggal</th>
                                <th class="px-4 py-6 font-medium text-left bg-inherit">Kategori</th>
                                <th class="px-4 py-6 font-medium text-center bg-inherit">Tipe</th>
                                <th class="px-4 py-6 font-medium text-center bg-inherit">Jumlah</th>
                                <th class="pl-4 pr-6 py-6 font-medium text-right bg-inherit">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 dark:divide-gray-800/50">
                            @forelse($transactions as $trx)
                                @php $tipe = $trx->tipeKas->nama_tipe ?? ''; @endphp
                                <tr class="group" x-data="{ open: false }">
                                    <td class="pl-6 pr-4 py-6 text-[11px] text-gray-500">
                                        {{ $trx->tanggal ? \Carbon\Carbon::parse($trx->tanggal)->translatedFormat('d M Y') : '-' }}
                                    </td>
                                    <td class="px-4 py-6 text-left">
                                        <div class="flex flex-col">
                                            <div class="text-sm font-bold text-gray-900 dark:text-white mb-0.5">
                                                {{ $trx->kategoriKas->nama_kategori ?? '-' }}
                                            </div>
                                            <div class="text-[10px] text-gray-400 mb-0.5">
                                                {{ $trx->keterangan ?: 'Uang ' . $tipe }}
                                            </div>
                                            @if($trx->member)
                                                <div class="text-[10px] font-medium text-indigo-500">
                                                    Anggota: {{ $trx->member->nama }}
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-6 text-center">
                                        <span class="badge {{ $tipe === 'Masuk' ? 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20' : 'bg-rose-500/10 text-rose-500 border-rose-500/20' }} text-[10px] px-3 font-bold h-6 border uppercase tracking-wider">
                                            {{ $tipe }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-6 text-center font-bold text-sm whitespace-nowrap {{ $tipe === 'Masuk' ? 'text-emerald-500' : 'text-rose-500' }}">
                                        <span class="inline-flex items-baseline gap-1">
                                            <span class="text-xs font-semibold">Rp</span>
                                            <span>{{ number_format((float)$trx->jumlah, 2, ',', '.') }}</span>
                                        </span>
                                    </td>
                                    <td class="pl-4 pr-6 py-6 text-right">
                                        <div class="flex items-center justify-end gap-3">
                                            <button @click="open = true" class="text-gray-400 hover:text-indigo-500 transition-colors" title="Edit">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                            </button>
                                            <form action="{{ route('kas.destroy', $trx->id) }}" method="post" onsubmit="return confirm('Hapus transaksi ini?')">
                                                @csrf @method('delete')
                                                <button class="text-gray-400 hover:text-rose-500 transition-colors" title="Hapus">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        </div>

                                        {{-- Edit Modal --}}
                                        <template x-teleport="body">
                                            <div x-cloak x-show="open" class="modal" @keydown.escape.window="open = false">
                                                <div class="modal-backdrop bg-gray-900/40 backdrop-blur-sm" @click="open = false"></div>
                                                <div class="modal-card w-full max-w-xl animate-fade-up">
                                                    <div class="card-body">
                                                        <div class="flex items-center justify-between mb-6">
                                                            <h3 class="text-lg font-bold">Edit Transaksi</h3>
                                                            <button class="btn-icon" @click="open = false">✕</button>
                                                        </div>
                                                        <form method="post" action="{{ route('kas.update', $trx->id) }}" class="js-kas-form space-y-4" data-current-balance="{{ (int) ($rawSaldoForValidation - ($tipe === 'Masuk' ? $trx->jumlah : -$trx->jumlah)) }}">
                                                            @csrf @method('put')
                                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                                <div>
                                                                    <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Kategori</label>
                                                                    @php
                                                                        $selectedCategory = $trx->kategoriKas->nama_kategori ?? '';
                                                                        $selectedCategoryType = ($trx->tipeKas->nama_tipe ?? '') === 'Keluar' ? 'expense' : 'income';
                                                                        $editCategoryOptions = $categoryOptions[$selectedCategoryType] ?? [];
                                                                        if ($selectedCategory !== '' && !in_array($selectedCategory, $editCategoryOptions, true)) {
                                                                            $editCategoryOptions[] = $selectedCategory;
                                                                        }
                                                                    @endphp
                                                                    <x-custom-select name="kategori" :options="$editCategoryOptions" :selected="$selectedCategory" required="true" class="h-7 text-[10px]" />
                                                                </div>
                                                                <div>
                                                                    <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Nominal</label>
                                                                    <input name="jumlah" type="text" class="input js-rupiah-input" value="{{ number_format($trx->jumlah, 0, ',', '.') }}" required />
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Keterangan</label>
                                                                <textarea name="keterangan" rows="3" class="textarea">{{ $trx->keterangan }}</textarea>
                                                            </div>
                                                            <div class="form-actions mt-6">
                                                                <button type="button" class="btn btn-ghost" @click="open = false">Batal</button>
                                                                <button type="submit" class="btn btn-accent px-8">Simpan Perubahan</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="py-20 text-center text-gray-400 italic">Belum ada transaksi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Summary Column (lg:col-span-5) -->
            <div class="lg:col-span-5 flex flex-col gap-4 min-h-0">
                <!-- Income Summary -->
                <div class="card flex-1 flex flex-col min-h-0">
                    <div class="px-4 py-2 border-b border-gray-100 dark:border-gray-800 bg-emerald-50/30 dark:bg-emerald-900/10 shrink-0">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-emerald-600">Total Pemasukan per Kategori</h3>
                    </div>
                    <div class="flex-1 overflow-y-auto custom-scrollbar p-3 space-y-2">
                        @php $incomeCategories = $categorySummary->where('nama_tipe', 'Masuk'); @endphp
                        @forelse($incomeCategories as $item)
                            <div class="flex items-center justify-between p-2 rounded-xl bg-gray-50/50 dark:bg-gray-800/30 border border-gray-100/50 dark:border-gray-700/30">
                                <span class="text-xs font-medium text-gray-700 dark:text-gray-300">{{ $item->nama_kategori }}</span>
                                <span class="text-xs font-bold text-emerald-600">@rupiah($item->total)</span>
                            </div>
                        @empty
                            <div class="py-4 text-center text-gray-400 italic text-[10px]">Data kosong.</div>
                        @endforelse
                    </div>
                </div>

                <!-- Expense Summary -->
                <div class="card flex-1 flex flex-col min-h-0">
                    <div class="px-4 py-2 border-b border-gray-100 dark:border-gray-800 bg-rose-50/30 dark:bg-rose-900/10 shrink-0">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-rose-600">Total Pengeluaran per Kategori</h3>
                    </div>
                    <div class="flex-1 overflow-y-auto custom-scrollbar p-3 space-y-2">
                        @php $expenseCategories = $categorySummary->where('nama_tipe', 'Keluar'); @endphp
                        @forelse($expenseCategories as $item)
                            <div class="flex items-center justify-between p-2 rounded-xl bg-gray-50/50 dark:bg-gray-800/30 border border-gray-100/50 dark:border-gray-700/30">
                                <span class="text-xs font-medium text-gray-700 dark:text-gray-300">{{ $item->nama_kategori }}</span>
                                <span class="text-xs font-bold text-rose-600">@rupiah($item->total)</span>
                            </div>
                        @empty
                            <div class="py-4 text-center text-gray-400 italic text-[10px]">Data kosong.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const serverWarning = @json(session('warning_popup'));
            if (serverWarning) {
                window.alert(serverWarning);
            }

            const formatRupiahInput = (value) => {
                const digits = String(value || '').replace(/\D/g, '');
                if (!digits) return '';
                return new Intl.NumberFormat('id-ID').format(Number(digits));
            };

            const parseRupiah = (value) => {
                const digits = String(value || '').replace(/\D/g, '');
                return digits ? Number(digits) : 0;
            };

            const formatCurrency = (value) => {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(value || 0));
            };

            const balanceWarning = (balance, amount) => {
                if (balance < 0) {
                    return `Saldo kas saat ini sedang minus (${formatCurrency(balance)}). Silakan isi saldo terlebih dahulu sebelum mencatat pengeluaran.`;
                }
                if (balance === 0) {
                    return 'Saldo kas kosong. Isi saldo kas terlebih dahulu sebelum mencatat pengeluaran.';
                }

                return `Saldo kas tidak cukup. Saldo tersedia ${formatCurrency(balance)}, sedangkan pengeluaran ${formatCurrency(amount)}.`;
            };

            document.querySelectorAll('.js-rupiah-input').forEach((input) => {
                input.addEventListener('input', () => {
                    input.value = formatRupiahInput(input.value);
                });

                input.value = formatRupiahInput(input.value);
            });

            document.querySelectorAll('.js-kas-form').forEach((form) => {
                const typeField = form.querySelector('[name="tipe"]');

                form.addEventListener('submit', (event) => {
                    const type = typeField?.value || '';
                    if (type !== 'expense' && type !== 'Keluar') return;

                    const balance = Number(form.dataset.currentBalance || 0);
                    const amount = parseRupiah(form.querySelector('[name="jumlah"]')?.value);
                    if (balance <= 0 || amount > balance) {
                        event.preventDefault();
                        window.alert(balanceWarning(balance, amount));
                    }
                });
            });
        });
    </script>
</x-app-layout>
