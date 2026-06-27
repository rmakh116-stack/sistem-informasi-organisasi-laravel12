<?php

namespace App\Http\Controllers;

use App\Models\CashTransaction;
use App\Models\Jabatan;
use App\Models\KategoriKas;
use App\Models\JenisKelamin;
use App\Models\Member;
use App\Models\SubRanting;
use App\Models\Tingkat;
use App\Models\TipeKas;
use Illuminate\Http\Request;
use App\Services\CashBalanceService;
use App\Services\FonnteService;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\URL;

class KasController extends Controller
{
    private const DEFAULT_CATEGORY_OPTIONS = [
        'income' => [
            'Iuran',
            'Donasi',
            'Uang Kolektif',
            'Pengesahan',
            'Pemberangkatan Atlit',
            'Lainnya',
        ],
        'expense' => [
            'Operasional',
            'Sekretariat & Administrasi',
            'Kegiatan & Event',
            'Pembinaan & Pelatih',
            'Pemberangkatan Atlit',
            'Sosial & Santunan',
            'Perlengkapan & Inventaris',
            'Konsumsi',
            'Akomodasi & Transportasi',
            'Lainnya',
        ],
    ];

    public function __construct(private CashBalanceService $cashBalance)
    {
    }

    public function index()
    {
        $totals = $this->cashBalance->totals();
        $incomeTotal = $totals['incomeTotal'];
        $expenseTotal = $totals['expenseTotal'];
        $rawSaldo = $totals['rawBalance'];
        $saldo = $totals['balance'];

        $transactions = CashTransaction::with(['kategoriKas', 'tipeKas', 'member', 'user'])
            ->orderByDesc('id')
            ->paginate(min((int) request('per_page', 20), 100))
            ->withQueryString();
        $categoryOptions = $this->categoryOptions();

        $categorySummary = CashTransaction::join('kategori_kas', 'uang_kas.kategori_id', '=', 'kategori_kas.id')
            ->join('tipe_kas', 'uang_kas.tipe_id', '=', 'tipe_kas.id')
            ->select('kategori_kas.nama_kategori', 'tipe_kas.nama_tipe', \Illuminate\Support\Facades\DB::raw('SUM(jumlah) as total'))
            ->groupBy('kategori_kas.nama_kategori', 'tipe_kas.nama_tipe')
            ->orderByDesc('total')
            ->get();

        $categories = \App\Models\KategoriKas::orderBy('nama_kategori')
            ->pluck('nama_kategori')
            ->toArray();

        return view('kas.index', compact(
            'transactions',
            'saldo',
            'rawSaldo',
            'incomeTotal',
            'expenseTotal',
            'categoryOptions',
            'categorySummary',
            'categories'
        ));
    }

    public function create(Request $request)
    {
        $rawSaldo = $this->currentBalance();
        $type = $request->query('type', 'income');

        return view('kas.create', [
            'saldo' => max(0, $rawSaldo),
            'rawSaldo' => $rawSaldo,
            'categoryOptions' => $this->categoryOptions(),
            'type' => $type,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori' => ['required', 'string', 'max:100'],
            'tipe' => ['required', 'in:income,expense,Masuk,Keluar'],
            'jumlah' => ['required', 'string', 'max:50'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['nullable', 'string'],
            'anggota_id' => ['nullable', 'exists:anggota,id'],
        ], [
            'kategori.required' => 'Kategori harus diisi.',
            'tipe.required' => 'Tipe transaksi harus dipilih.',
            'jumlah.required' => 'Nominal harus diisi.',
            'tanggal.required' => 'Tanggal harus diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'anggota_id.exists' => 'Anggota tidak ditemukan.',
        ]);

        $jumlah = $this->normalizeAmount($data['jumlah']);
        if ($jumlah <= 0) {
            return back()
                ->withInput()
                ->with('error', 'Nominal transaksi harus lebih dari Rp 0.')
                ->with('warning_popup', 'Nominal transaksi harus lebih dari Rp 0.')
                ->withErrors(['jumlah' => 'Nominal transaksi harus lebih dari Rp 0.']);
        }

        // Map Tipe
        $tipeStr = ($data['tipe'] === 'income' || $data['tipe'] === 'Masuk') ? 'Masuk' : 'Keluar';
        $tipeId = TipeKas::firstOrCreate(['nama_tipe' => $tipeStr])->id;

        if ($tipeStr === 'Keluar') {
            $saldo = $this->currentBalance();
            if ($saldo <= 0 || $jumlah > $saldo) {
                $message = $this->insufficientBalanceMessage($saldo, $jumlah);

                return back()
                    ->withInput()
                    ->with('error', $message)
                    ->with('warning_popup', $message)
                    ->withErrors(['jumlah' => $message]);
            }
        }

        // Map Kategori
        $kategoriId = KategoriKas::firstOrCreate(['nama_kategori' => $data['kategori']])->id;
        $anggotaId = $data['anggota_id'] ?? $this->resolveFallbackMemberId();

        CashTransaction::create([
            'kategori_id' => $kategoriId,
            'tipe_id' => $tipeId,
            'jumlah' => $jumlah,
            'tanggal' => $data['tanggal'],
            'keterangan' => $data['keterangan'] ?? '-',
            'anggota_id' => $anggotaId,
            'user_id' => auth()->id(),
        ]);

        $redirect = redirect()->route('kas.index')
            ->with('success', 'Transaksi kas berhasil disimpan.');

        if ($warning = $this->sendAutomaticWaReport()) {
            $redirect->with('warning', $warning);
        }

        return $redirect;
    }

    public function update(Request $request, CashTransaction $transaction)
    {
        $data = $request->validate([
            'kategori' => ['required', 'string', 'max:100'],
            'tipe' => ['required', 'in:income,expense,Masuk,Keluar'],
            'jumlah' => ['required', 'string', 'max:50'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['nullable', 'string'],
            'anggota_id' => ['nullable', 'exists:anggota,id'],
        ], [
            'kategori.required' => 'Kategori harus diisi.',
            'tipe.required' => 'Tipe transaksi harus dipilih.',
            'jumlah.required' => 'Nominal harus diisi.',
            'tanggal.required' => 'Tanggal harus diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'anggota_id.exists' => 'Anggota tidak ditemukan.',
        ]);

        $jumlah = $this->normalizeAmount($data['jumlah']);
        if ($jumlah <= 0) {
            return back()
                ->withInput()
                ->with('error', 'Nominal transaksi harus lebih dari Rp 0.')
                ->with('warning_popup', 'Nominal transaksi harus lebih dari Rp 0.')
                ->withErrors(['jumlah' => 'Nominal transaksi harus lebih dari Rp 0.']);
        }

        $tipeStr = ($data['tipe'] === 'income' || $data['tipe'] === 'Masuk') ? 'Masuk' : 'Keluar';
        $tipeId = TipeKas::firstOrCreate(['nama_tipe' => $tipeStr])->id;
        $kategoriId = KategoriKas::firstOrCreate(['nama_kategori' => $data['kategori']])->id;

        $saldoTanpaTransaksiIni = $this->currentBalance($transaction->id);
        $saldoSetelahUpdate = $saldoTanpaTransaksiIni + ($tipeStr === 'Masuk' ? $jumlah : -$jumlah);
        if ($saldoSetelahUpdate < 0) {
            $message = $tipeStr === 'Keluar'
                ? $this->insufficientBalanceMessage($saldoTanpaTransaksiIni, $jumlah)
                : 'Transaksi ini tidak bisa diubah karena akan membuat saldo kas menjadi minus (Rp ' . number_format(abs($saldoSetelahUpdate), 0, ',', '.') . ').';

            return back()
                ->withInput()
                ->with('error', $message)
                ->with('warning_popup', $message)
                ->withErrors(['jumlah' => $message]);
        }

        $transaction->update([
            'kategori_id' => $kategoriId,
            'tipe_id' => $tipeId,
            'jumlah' => $jumlah,
            'tanggal' => $data['tanggal'],
            'keterangan' => $data['keterangan'] ?? '-',
            'anggota_id' => $data['anggota_id'] ?? $transaction->anggota_id,
        ]);

        return back()->with('success', 'Transaksi diperbarui.');
    }

    public function destroy(CashTransaction $transaction)
    {
        $saldoTanpaTransaksiIni = $this->currentBalance($transaction->id);
        if ($saldoTanpaTransaksiIni < 0) {
            $message = 'Transaksi ini tidak bisa dihapus karena akan membuat saldo kas menjadi minus.';

            return back()
                ->with('error', $message)
                ->with('warning_popup', $message);
        }

        $transaction->delete();
        return back()->with('success', 'Transaksi dihapus.');
    }

    public function exportPdf(Request $request)
    {
        $query = CashTransaction::with(['kategoriKas', 'tipeKas', 'member']);

        if ($request->filled('start_date')) {
            $query->whereDate('tanggal', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('tanggal', '<=', $request->end_date);
        }
        if ($request->filled('type') && $request->type !== 'all') {
            $tipeStr = $request->type === 'income' ? 'Masuk' : 'Keluar';
            $query->whereHas('tipeKas', function ($q) use ($tipeStr) {
                $q->where('nama_tipe', $tipeStr);
            });
        }
        if ($request->filled('kategori')) {
            $query->whereHas('kategoriKas', function ($q) use ($request) {
                $q->where('nama_kategori', $request->kategori);
            });
        }

        $transactions = $query->orderByDesc('tanggal')->orderByDesc('id')->get();

        $incomeTotal = $transactions->filter(fn($t) => optional($t->tipeKas)->nama_tipe === 'Masuk')->sum('jumlah');
        $expenseTotal = $transactions->filter(fn($t) => optional($t->tipeKas)->nama_tipe === 'Keluar')->sum('jumlah');
        $saldo = $incomeTotal - $expenseTotal;

        $pdf = Pdf::loadView('kas.pdf', compact('transactions', 'incomeTotal', 'expenseTotal', 'saldo'));
        return $pdf->download('laporan-kas-' . now()->format('Y-m-d') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $filters = $request->only(['start_date', 'end_date', 'type', 'kategori']);
        return Excel::download(new \App\Exports\KasExport($filters), 'laporan-kas-' . now()->format('Y-m-d') . '.xlsx');
    }

    public function sendWaReport(Request $request)
    {
        try {
            $target = config('services.fonnte.target');

            if (empty($target)) {
                return back()->with('error', 'Target nomor WA belum dikonfigurasi. Set FONNTE_TARGET_PHONE di .env.');
            }

            $filters = $request->only(['start_date', 'end_date', 'type', 'kategori']);
            $message = $this->buildWhatsAppReportMessage($filters);

            $res = FonnteService::send($target, $message);

            if (isset($res['status']) && $res['status'] == true) {
                return back()->with('success', 'Laporan WA berhasil dikirim!');
            } else {
                return back()->with('error', 'Gagal kirim WA: ' . ($res['reason'] ?? 'Kesalahan tidak diketahui'));
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function shareWaReport(Request $request)
    {
        $filters = $request->only(['start_date', 'end_date', 'type', 'kategori']);
        $message = $this->buildWhatsAppReportMessage($filters);
        $waUrl = 'https://wa.me/?text=' . rawurlencode($message);
        return redirect()->away($waUrl);
    }

    public function getWaGroups()
    {
        return response()->json(FonnteService::fetchGroups());
    }

    public function suggestCategory(Request $request)
    {
        return response()->json(['suggestion' => null, 'alternatives' => []]);
    }

    private function buildWhatsAppReportMessage(array $filters = []): string
    {
        $query = CashTransaction::with(['kategoriKas', 'tipeKas']);
        $startDate = $filters['start_date'] ?? null;
        $endDate = $filters['end_date'] ?? null;
        $type = $filters['type'] ?? null;
        $kategori = $filters['kategori'] ?? null;

        if ($startDate) {
            $query->whereDate('tanggal', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('tanggal', '<=', $endDate);
        }
        if ($type && $type !== 'all') {
            $typeName = $type === 'income' ? 'Masuk' : 'Keluar';
            $query->whereHas('tipeKas', fn ($item) => $item->where('nama_tipe', $typeName));
        }
        if ($kategori) {
            $query->whereHas('kategoriKas', fn ($item) => $item->where('nama_kategori', $kategori));
        }

        $transactions = $query->get();
        $income = $transactions
            ->filter(fn ($item) => optional($item->tipeKas)->nama_tipe === 'Masuk')
            ->sum('jumlah');
        $expense = $transactions
            ->filter(fn ($item) => optional($item->tipeKas)->nama_tipe === 'Keluar')
            ->sum('jumlah');

        $period = match (true) {
            (bool) ($startDate && $endDate) => "$startDate s.d. $endDate",
            (bool) $startDate => "Sejak $startDate",
            (bool) $endDate => "Sampai $endDate",
            default => 'Semua periode',
        };

        $pdfUrl = URL::temporarySignedRoute(
            'kas.report.pdf',
            now()->addDays(7),
            array_filter([
                'start_date' => $startDate,
                'end_date' => $endDate,
                'type' => $type,
                'kategori' => $kategori,
            ])
        );
        $balance = $this->cashBalance->totals()['balance'];

        return "*LAPORAN KEUANGAN KAS*\n"
            . "_IKS.PI Ranting Dukun_\n\n"
            . "Periode: $period\n"
            . "Dicetak: " . now()->format('d-m-Y H:i') . " WIB\n\n"
            . "Pemasukan: Rp " . number_format($income, 0, ',', '.') . "\n"
            . "Pengeluaran: Rp " . number_format($expense, 0, ',', '.') . "\n"
            . "*Total Kas Saat Ini: Rp " . number_format($balance, 0, ',', '.') . "*\n"
            . "Jumlah Transaksi: " . $transactions->count() . "\n\n"
            . "Unduh PDF (berlaku 7 hari): $pdfUrl\n\n"
            . "Laporan ini dibuat otomatis oleh sistem.";
    }

    private function sendAutomaticWaReport(): ?string
    {
        $target = trim((string) config('services.fonnte.target'));
        $token = trim((string) config('services.fonnte.token'));

        if ($target === '' || $token === '') {
            return 'Transaksi tersimpan, tetapi notifikasi WA belum dikirim karena konfigurasi Fonnte belum lengkap.';
        }

        $response = FonnteService::send($target, $this->buildWhatsAppReportMessage());
        if (($response['status'] ?? false) === true) {
            return null;
        }

        return 'Transaksi tersimpan, tetapi notifikasi WA gagal dikirim: '
            . ($response['reason'] ?? 'respons Fonnte tidak valid') . '.';
    }

    private function buildWaReportMessage(array $filters = []): string
    {
        $startDate = $filters['start_date'] ?? null;
        $endDate = $filters['end_date'] ?? null;
        $type = $filters['type'] ?? null;
        $kategori = $filters['kategori'] ?? null;

        // Build query berdasarkan filter
        $query = CashTransaction::with(['kategoriKas', 'tipeKas']);

        if ($startDate) {
            $query->whereDate('tanggal', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('tanggal', '<=', $endDate);
        }
        if ($type && $type !== 'all') {
            $tipeStr = $type === 'income' ? 'Masuk' : 'Keluar';
            $query->whereHas('tipeKas', fn($q) => $q->where('nama_tipe', $tipeStr));
        }
        if ($kategori) {
            $query->whereHas('kategoriKas', fn($q) => $q->where('nama_kategori', $kategori));
        }

        $transactions = $query->get();
        $totalTransaksi = $transactions->count();

        // Hitung pemasukan & pengeluaran dari hasil filter
        $incomeTotal = $transactions->filter(fn($t) => optional($t->tipeKas)->nama_tipe === 'Masuk')->sum('jumlah');
        $expenseTotal = $transactions->filter(fn($t) => optional($t->tipeKas)->nama_tipe === 'Keluar')->sum('jumlah');
        $saldo = $incomeTotal - $expenseTotal;

        // Format tanggal dalam Bahasa Indonesia
        $hariMap = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
        $bulanMap = ['January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret', 'April' => 'April', 'May' => 'Mei', 'June' => 'Juni', 'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September', 'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'];

        $formatTanggalIndo = function ($dateStr) use ($hariMap, $bulanMap) {
            $dt = \Carbon\Carbon::parse($dateStr);
            $hari = $hariMap[$dt->format('l')] ?? $dt->format('l');
            $bulan = $bulanMap[$dt->format('F')] ?? $dt->format('F');
            return "$hari, {$dt->format('d')} $bulan {$dt->format('Y')}";
        };

        $now = now();
        $jam = $now->format('H:i');

        // Tentukan label periode
        if ($startDate && $endDate) {
            $periodeLabel = $formatTanggalIndo($startDate) . "\n📅 Sampai : " . $formatTanggalIndo($endDate);
        } elseif ($startDate) {
            $periodeLabel = "Sejak " . $formatTanggalIndo($startDate);
        } elseif ($endDate) {
            $periodeLabel = "Sampai " . $formatTanggalIndo($endDate);
        } else {
            $periodeLabel = "Semua Periode";
        }

        // Label filter tambahan
        $filterInfo = '';
        if ($type && $type !== 'all') {
            $filterInfo .= "\n🏷️ Tipe: " . ($type === 'income' ? 'Pemasukan' : 'Pengeluaran');
        }
        if ($kategori) {
            $filterInfo .= "\n🏷️ Kategori: $kategori";
        }

        // Saldo kas keseluruhan (bukan hanya dari filter)
        $kasTotal = $this->cashBalance->totals();
        $saldoKas = $kasTotal['balance'];

        return "📊 *LAPORAN KEUANGAN KAS*\n"
            . "━━━━━━━━━━━━━━━━━━━━\n"
            . "_IKS.PI Ranting Dukun_\n\n"
            . "📅 Periode: $periodeLabel\n"
            . "🕐 Dicetak: $jam WIB"
            . $filterInfo . "\n\n"
            . "💰 *Ringkasan Keuangan:*\n"
            . "   • Pemasukan  : Rp " . number_format($incomeTotal, 0, ',', '.') . "\n"
            . "   • Pengeluaran: Rp " . number_format($expenseTotal, 0, ',', '.') . "\n"
            . "   ─────────────────\n"
            . "   *Total Kas Saat Ini: Rp " . number_format($saldoKas, 0, ',', '.') . "*\n\n"
            . "📋 Jumlah Transaksi: $totalTransaksi\n\n"
            . "━━━━━━━━━━━━━━━━━━━━\n"
            . "📎 Unduh PDF: " . route('kas.export.pdf', array_filter([
                'start_date' => $startDate,
                'end_date' => $endDate,
                'type' => $type,
                'kategori' => $kategori,
            ]), true) . "\n\n"
            . "✅ Laporan ini digenerate otomatis.";
    }

    private function resolveFallbackMemberId(): int
    {
        $subRantingId = SubRanting::firstOrCreate([
            'nama_sub_ranting' => 'Dukunanyar',
        ])->id;

        $jabatanId = Jabatan::firstOrCreate([
            'nama_jabatan' => 'Umum',
        ])->id;

        $tingkatId = Tingkat::firstOrCreate([
            'nama_tingkat' => '-',
        ])->id;

        $jenisKelaminId = JenisKelamin::firstOrCreate([
            'nama' => 'Laki-laki',
        ])->id;

        return Member::firstOrCreate(
            ['nama' => 'Transaksi Umum'],
            [
                'sub_ranting_id' => $subRantingId,
                'jabatan_id' => $jabatanId,
                'tingkat_id' => $tingkatId,
                'umur' => 0,
                'jenis_kelamin_id' => $jenisKelaminId,
            ]
        )->id;
    }

    private function categoryOptions(): array
    {
        $options = self::DEFAULT_CATEGORY_OPTIONS;

        $usedCategories = CashTransaction::query()
            ->join('kategori_kas', 'uang_kas.kategori_id', '=', 'kategori_kas.id')
            ->join('tipe_kas', 'uang_kas.tipe_id', '=', 'tipe_kas.id')
            ->select('kategori_kas.nama_kategori', 'tipe_kas.nama_tipe')
            ->distinct()
            ->get();

        foreach ($usedCategories as $category) {
            $key = $category->nama_tipe === 'Keluar' ? 'expense' : 'income';
            $name = trim((string) $category->nama_kategori);

            if ($name !== '') {
                // 1. Hapus semua angka (termasuk tahun)
                $name = preg_replace('/\d+/', '', $name);
                
                // Samakan istilah lama dan pertahankan nama wilayah organisasi.
                $name = preg_replace('/\bRayon\b/i', 'Sub Ranting', $name);

                // Hapus hanya nama lokasi spesifik dari kategori.
                $locs = ['Dukun', 'Gresik'];
                foreach ($locs as $loc) {
                    $name = preg_replace('/\b' . preg_quote($loc, '/') . '\b/i', '', $name);
                }

                // 3. Sederhanakan Jenguk dan Polres
                if (stripos($name, 'Jenguk') !== false) $name = 'Bantuan Ke Anggota';
                if (stripos($name, 'Polres') !== false) $name = 'Polres';

                // 4. Bersihkan spasi ganda dan ubah ke Title Case
                $name = trim(preg_replace('/\s+/', ' ', $name));
                $name = ucwords(strtolower($name));

                // Jangan masukkan jika itu Kas Awal, Penyesuaian Saldo, atau Pengesahan (Income)
                if ($name !== '' && !in_array($name, ['Kas Awal', 'Penyesuaian Saldo', 'Pengesahan'])) {
                    $options[$key][] = $name;
                }
            }
        }

        $result = [];
        foreach (['income', 'expense'] as $key) {
            // Hilangkan duplikat dan bersihkan whitespace
            $uniqueOptions = array_values(array_unique(array_map('trim', $options[$key])));
            
            // Pindahkan 'Lainnya' ke paling bawah
            $lainnyaKey = 'Lainnya';
            $filtered = array_filter($uniqueOptions, fn($opt) => $opt !== $lainnyaKey);
            sort($filtered); // Sort yang lain agar rapi
            
            $filtered[] = $lainnyaKey;
            $result[$key] = array_values($filtered);
        }

        return $result;
    }

    private function normalizeAmount(string|int|float|null $value): int
    {
        if ($value === null) {
            return -1;
        }

        $value = trim((string) $value);
        if ($value === '') {
            return -1;
        }

        $value = preg_replace('/\s+/', '', $value);
        $value = preg_replace('/^rp\.?/i', '', $value);

        $lastDot = strrpos($value, '.');
        $lastComma = strrpos($value, ',');

        if ($lastDot !== false && $lastComma !== false) {
            $decimalSeparator = $lastDot > $lastComma ? '.' : ',';
            $thousandSeparator = $decimalSeparator === '.' ? ',' : '.';
            $value = str_replace($thousandSeparator, '', $value);
            $value = str_replace($decimalSeparator, '.', $value);
        } elseif ($lastComma !== false) {
            $value = preg_match('/,\d{1,2}$/', $value)
                ? str_replace(',', '.', $value)
                : str_replace(',', '', $value);
        } elseif ($lastDot !== false) {
            $value = preg_match('/\.\d{1,2}$/', $value) && substr_count($value, '.') === 1
                ? $value
                : str_replace('.', '', $value);
        }

        $value = preg_replace('/[^0-9.\-]/', '', $value);

        if ($value === '' || !is_numeric($value)) {
            return -1;
        }

        return (int) round((float) $value);
    }

    private function currentBalance(?int $exceptTransactionId = null): int
    {
        return $this->cashBalance->rawBalance($exceptTransactionId);
    }

    private function insufficientBalanceMessage(int $saldo, int $jumlah): string
    {
        if ($saldo < 0) {
            return 'Saldo kas saat ini sedang minus (' . $this->formatRupiah($saldo) . '). Silakan isi saldo terlebih dahulu sebelum mencatat pengeluaran.';
        }

        if ($saldo === 0) {
            return 'Saldo kas kosong. Isi saldo kas terlebih dahulu sebelum mencatat pengeluaran.';
        }

        return 'Saldo kas tidak cukup. Saldo tersedia '
            . $this->formatRupiah($saldo)
            . ', sedangkan pengeluaran '
            . $this->formatRupiah($jumlah)
            . '.';
    }

    private function formatRupiah(int|float $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}
