<x-app-layout>
  @php
    $categoryOptions = $categoryOptions ?? ['income' => [], 'expense' => []];
    $selectedType = old('tipe', $type ?? 'income');
    $selectedCategoryType = $selectedType === 'expense' ? 'expense' : 'income';
    $selectedCategory = old('kategori', $categoryOptions[$selectedCategoryType][0] ?? '');

    $isIncome = $selectedType === 'income';
    $pageTitle = $isIncome ? 'Tambah Uang Masuk' : 'Tambah Uang Keluar';
    $pageSubtitle = $isIncome ? 'Catat pemasukan organisasi' : 'Catat pengeluaran organisasi';
  @endphp

  <div class="container-page pb-2 max-w-5xl mx-auto h-[calc(100vh-4rem)] flex flex-col justify-center min-h-[500px]">
    <!-- Header -->
    <div class="flex items-center justify-between mb-4 animate-fade-up">
      <div>
        <h1 class="text-xl font-bold tracking-tight">{{ $pageTitle }}</h1>
        <p class="text-xs text-gray-500">{{ $pageSubtitle }}</p>
      </div>
      <a href="{{ route('kas.index') }}" class="btn btn-sm btn-outline gap-2 px-3">
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali
      </a>
    </div>

    <!-- Form Card -->
    <div class="card animate-fade-up animate-delay-1 bg-base-100 shadow-xl border border-base-200">
      <div class="card-body p-6">
        @if(session('error'))
          <div
            class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700 dark:border-rose-800 dark:bg-rose-900/20 dark:text-rose-300">
            {{ session('error') }}
          </div>
        @endif

        <form action="{{ route('kas.store') }}" method="post" class="js-kas-form space-y-4"
          data-current-balance="{{ (int) ($rawSaldo ?? $saldo ?? 0) }}">
          @csrf

          <div class="grid grid-cols-1 md:grid-cols-12 gap-4">

            <!-- Kiri: Input Utama (8 cols) -->
            <div class="md:col-span-12 grid grid-cols-1 md:grid-cols-2 gap-4">
              <!-- Kategori -->
              <div class="space-y-1">
                <label class="block text-[10px] font-bold uppercase text-gray-400">Kategori <span
                    class="text-rose-500">*</span></label>
                <x-custom-select name="kategori" :options="$categoryOptions[$selectedCategoryType] ?? []" :selected="$selectedCategory" placeholder="Pilih Kategori" required="true" class="h-7 text-[10px]" />
                <x-input-error :messages="$errors->get('kategori')" />
              </div>

              <!-- Tipe (Hidden) -->
              <input type="hidden" id="tipe" name="tipe" value="{{ $selectedType }}">

              <!-- Jumlah -->
              <div class="space-y-1">
                <label class="block text-[10px] font-bold uppercase text-gray-400">Nominal <span
                    class="text-rose-500">*</span></label>
                <div class="relative">
                  <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-gray-400 text-[10px] font-bold leading-none">Rp</span>
                  <input id="jumlah" name="jumlah" type="text" inputmode="numeric" autocomplete="off"
                    class="input input-xs pl-7 w-full font-bold h-7 text-[10px] leading-none" value="{{ old('jumlah') }}" placeholder="0" required />
                </div>
                <p id="preview-jumlah" class="text-[9px] text-gray-500 px-1"></p>
                <p id="terbilang-jumlah" class="text-[9px] text-gray-400 italic px-1 truncate"></p>
                <x-input-error :messages="$errors->get('jumlah')" />
              </div>

              <!-- Tanggal -->
              <div class="space-y-1">
                <label class="block text-[10px] font-bold uppercase text-gray-400">Tanggal <span
                    class="text-rose-500">*</span></label>
                <input id="tanggal" name="tanggal" type="date" class="input input-xs w-full h-7 text-[10px]"
                  value="{{ old('tanggal', now()->toDateString()) }}" required />
                <x-input-error :messages="$errors->get('tanggal')" />
              </div>

              <!-- Anggota -->
              <div class="space-y-1">
                <label class="block text-[10px] font-bold uppercase text-gray-400">
                  {{ $isIncome ? 'Penyetor' : 'Pengambil' }}
                </label>
                @php 
                  $membersRaw = \App\Models\Member::with('subRanting')->orderBy('nama')->get(); 
                  $memberOptions = [];
                  foreach($membersRaw as $m) {
                      $suffix = $m->subRanting ? " ({$m->subRanting->nama_sub_ranting})" : "";
                      $sign = $isIncome ? '(+)' : '(-)';
                      $memberOptions[$m->id] = "{$m->nama}{$suffix} {$sign}";
                  }
                @endphp
                <x-custom-select name="anggota_id" :options="$memberOptions" :selected="old('anggota_id')" placeholder="- Pilih Anggota -" searchable="true" class="h-7 text-[10px]" />
                <x-input-error :messages="$errors->get('anggota_id')" />
              </div>

              <!-- Keterangan -->
              <div class="space-y-1">
                <label class="block text-[10px] font-bold uppercase text-gray-400">Keterangan</label>
                <input id="keterangan" name="keterangan" class="input input-xs w-full h-7 text-[10px]" placeholder="Catatan..."
                  value="{{ old('keterangan') }}" />
                <x-input-error :messages="$errors->get('keterangan')" />
              </div>

            </div>
          </div>

          <div class="pt-2 border-t border-base-200 flex items-center justify-end gap-3">
            <a href="{{ route('kas.index') }}" class="btn btn-sm btn-ghost">Batal</a>
            <button type="submit" class="btn btn-sm btn-accent btn-shine px-6">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const serverWarning = @json(session('warning_popup'));
      if (serverWarning) {
        window.addEventListener('load', () => window.alert(serverWarning));
      }

      // TERBILANG LOGIC
      function toWords(n) {
        n = Math.floor(Math.abs(n));
        const s = ['Nol', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];
        function inner(x) {
          if (x < 12) return s[x];
          if (x < 20) return inner(x - 10) + ' Belas';
          if (x < 100) return inner(Math.floor(x / 10)) + ' Puluh' + (x % 10 ? ' ' + inner(x % 10) : '');
          if (x < 200) return 'Seratus' + (x - 100 ? ' ' + inner(x - 100) : '');
          if (x < 1000) return inner(Math.floor(x / 100)) + ' Ratus' + (x % 100 ? ' ' + inner(x % 100) : '');
          if (x < 2000) return 'Seribu' + (x - 1000 ? ' ' + inner(x - 1000) : '');
          if (x < 1000000) return inner(Math.floor(x / 1000)) + ' Ribu' + (x % 1000 ? ' ' + inner(x % 1000) : '');
          if (x < 1000000000) return inner(Math.floor(x / 1000000)) + ' Juta' + (x % 1000000 ? ' ' + inner(x % 1000000) : '');
          if (x < 1000000000000) return inner(Math.floor(x / 1000000000)) + ' Miliar' + (x % 1000000000 ? ' ' + inner(x % 1000000000) : '');
          return inner(Math.floor(x / 1000000000000)) + ' Triliun' + (x % 1000000000000 ? ' ' + inner(x % 1000000000000) : '');
        }
        return inner(n);
      }
      function rupiahWords(value) {
        if (value === '' || value == null) return '';
        const intPart = parseInt(String(value).replace(/\D/g, ''), 10);
        if (isNaN(intPart)) return '';
        return (intPart === 0 ? 'Nol' : toWords(intPart)) + ' Rupiah';
      }

      function formatRupiahInput(value) {
        const digits = String(value || '').replace(/\D/g, '');
        if (!digits) return '';
        return new Intl.NumberFormat('id-ID').format(Number(digits));
      }

      function parseRupiah(value) {
        const digits = String(value || '').replace(/\D/g, '');
        return digits ? Number(digits) : 0;
      }

      function formatCurrency(value) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(value || 0));
      }

      function balanceWarning(balance, amount) {
        if (balance < 0) {
          return `Saldo kas saat ini sedang minus (${formatCurrency(balance)}). Silakan isi saldo terlebih dahulu sebelum mencatat pengeluaran.`;
        }
        if (balance === 0) {
          return 'Saldo kas kosong. Isi saldo kas terlebih dahulu sebelum mencatat pengeluaran.';
        }

        return `Saldo kas tidak cukup. Saldo tersedia ${formatCurrency(balance)}, sedangkan pengeluaran ${formatCurrency(amount)}.`;
      }

      document.addEventListener('DOMContentLoaded', () => {
        const $jumlah = document.getElementById('jumlah');
        const $terbilang = document.getElementById('terbilang-jumlah');
        const $preview = document.getElementById('preview-jumlah');

        if ($jumlah && $terbilang) {
          const update = () => {
            const formatted = formatRupiahInput($jumlah.value);
            $jumlah.value = formatted;
            $preview.textContent = formatted ? 'Nominal terbaca: Rp ' + formatted : '';
            $terbilang.textContent = rupiahWords(formatted);
          };
          $jumlah.addEventListener('input', update);
          update();
        }

        document.querySelectorAll('.js-kas-form').forEach((form) => {
          form.addEventListener('submit', (event) => {
            const type = form.querySelector('[name="tipe"]')?.value || '';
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
    })();
  </script>
</x-app-layout>
