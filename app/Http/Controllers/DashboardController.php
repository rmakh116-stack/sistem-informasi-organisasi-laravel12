<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\CashTransaction;
use App\Models\Member;
use App\Models\Management;
use App\Services\CashBalanceService;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function __construct(private CashBalanceService $cashBalance)
    {
    }

    public function index()
    {
        $data = $this->gatherData();
        return view('dashboard', $data);
    }

    public function exportPdf()
    {
        @set_time_limit(300);
        @ini_set('memory_limit', '512M');

        $data = $this->gatherData();

        $allUsers = User::with('roles')
            ->orderBy('nama')
            ->limit(500)
            ->get();

        $allMembers = Member::with(['subRanting', 'jabatan', 'tingkat', 'jenisKelamin'])
            ->orderByDesc('id')
            ->limit(1000)
            ->get();

        $allTransactions = CashTransaction::with(['kategoriKas', 'tipeKas', 'member'])
            ->orderByDesc('id')
            ->limit(1000)
            ->get();

        $managements = Schema::hasTable('managements')
            ? Management::with('member.subRanting')->orderBy('jabatan')->get()
            : collect();

        $pdf = Pdf::loadView('dashboard-pdf', array_merge($data, [
            'allUsers' => $allUsers,
            'allMembers' => $allMembers,
            'allTransactions' => $allTransactions,
            'managements' => $managements,
            'printedAt' => now(),
        ]))->setPaper('a4', 'portrait');

        return $pdf->download('dashboard-semua-data-' . now()->format('Y-m-d-His') . '.pdf');
    }

    /**
     * Collect all data used by dashboard so views and PDF share the same values.
     */
    private function gatherData(): array
    {
        // ---------- Statistik Utama ----------
        $totalUsers = (int) User::count();

        // Saldo total dihitung dari kas. Nilai tampilan tidak boleh minus.
        $cashTotals = $this->cashBalance->totals();
        $totalSaldo = $cashTotals['balance'];
        $totalTransaksi = (int) CashTransaction::count();

        $totalIncome = $cashTotals['incomeTotal'];
        $totalExpense = $cashTotals['expenseTotal'];

        // ---------- Transaksi per Bulan ----------
        $bulan = [];
        for ($i = 1; $i <= 12; $i++) {
            $bulan[] = date("F", mktime(0, 0, 0, $i, 1)); // January, February, ...
        }
        $monthlyIncome = array_fill(0, 12, 0);
        $monthlyExpense = array_fill(0, 12, 0);

        // Group transaksi per-bulan
        $driver = DB::getDriverName();
        $monthExpr = match ($driver) {
            'sqlite' => "CAST(strftime('%m', tanggal) AS INTEGER)",
            'pgsql' => 'EXTRACT(MONTH FROM tanggal)',
            default => 'MONTH(tanggal)', // mysql, sqlsrv
        };

        // Resolve tipe IDs dynamically instead of hardcoding
        $masukId = \App\Models\TipeKas::where('nama_tipe', 'Masuk')->value('id');
        $keluarId = \App\Models\TipeKas::where('nama_tipe', 'Keluar')->value('id');

        $incomeData = CashTransaction::where('tipe_id', $masukId)
            ->selectRaw($monthExpr . ' as bulan, SUM(jumlah) as total')
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $expenseData = CashTransaction::where('tipe_id', $keluarId)
            ->selectRaw($monthExpr . ' as bulan, SUM(jumlah) as total')
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        for ($i = 1; $i <= 12; $i++) {
            $monthlyIncome[$i - 1] = (int) ($incomeData[$i] ?? 0);
            $monthlyExpense[$i - 1] = (int) ($expenseData[$i] ?? 0);
        }

        // ---------- Users ----------
        $users = User::latest()->take(10)->get();

        // ---------- Anggota (Members) ----------
        $totalMembers = (int) Member::count();

        // Combine gender & tingkat counts into single aggregate queries
        $genderCounts = DB::table('anggota')
            ->join('jenis_kelamin', 'anggota.jenis_kelamin_id', '=', 'jenis_kelamin.id')
            ->select('jenis_kelamin.nama', DB::raw('COUNT(*) as total'))
            ->groupBy('jenis_kelamin.nama')
            ->pluck('total', 'nama');

        $memberMale = (int) ($genderCounts['Laki-laki'] ?? 0);
        $memberFemale = (int) ($genderCounts['Perempuan'] ?? 0);

        $tingkatCounts = DB::table('anggota')
            ->join('tingkat', 'anggota.tingkat_id', '=', 'tingkat.id')
            ->select('tingkat.nama_tingkat', DB::raw('COUNT(*) as total'))
            ->groupBy('tingkat.nama_tingkat')
            ->pluck('total', 'nama_tingkat');

        $memberT1 = (int) ($tingkatCounts['1'] ?? 0);
        $memberT2 = (int) ($tingkatCounts['2'] ?? 0);
        $memberT3 = (int) ($tingkatCounts['3'] ?? 0);

        $members = Member::with(['subRanting', 'tingkat', 'jenisKelamin'])
            ->orderByDesc('id')
            ->take(20)
            ->get();

        $recentTransactions = CashTransaction::with(['member', 'kategoriKas', 'tipeKas'])
            ->orderByDesc('id')
            ->take(10)
            ->get();

        // Anggota per Sub Ranting
        $membersByRayon = Member::join('sub_ranting', 'anggota.sub_ranting_id', '=', 'sub_ranting.id')
            ->select('sub_ranting.nama_sub_ranting as sub_ranting', DB::raw('COUNT(*) as total'))
            ->groupBy('sub_ranting.nama_sub_ranting')
            ->orderByDesc('total')
            ->get();

        // ---------- Statistik Sub Ranting ----------
        // Semua statistik sub ranting diambil dari tabel anggota.
        // Pelatih adalah subset dari data anggota berdasarkan jabatan yang diinput saat tambah/edit anggota.
        $stats = DB::table('anggota')
            ->join('sub_ranting', 'anggota.sub_ranting_id', '=', 'sub_ranting.id')
            ->join('tingkat', 'anggota.tingkat_id', '=', 'tingkat.id')
            ->join('jabatan', 'anggota.jabatan_id', '=', 'jabatan.id')
            ->select(
                'sub_ranting.nama_sub_ranting',
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN LOWER(jabatan.nama_jabatan) LIKE '%pelatih%' THEN 1 ELSE 0 END) as pelatih"),
                DB::raw("SUM(CASE WHEN tingkat.nama_tingkat = '1' THEN 1 ELSE 0 END) as t1"),
                DB::raw("SUM(CASE WHEN tingkat.nama_tingkat = '2' THEN 1 ELSE 0 END) as t2"),
                DB::raw("SUM(CASE WHEN tingkat.nama_tingkat = '3' THEN 1 ELSE 0 END) as t3")
            )
            ->groupBy('sub_ranting.nama_sub_ranting')
            ->orderByDesc('total')
            ->get();

        $subrayonStats = $stats->map(function ($row) {
            $row->pelatih = (int) $row->pelatih;
            $row->anggota_non_pelatih = max(0, (int) $row->total - (int) $row->pelatih);
            $row->sub_ranting = $row->nama_sub_ranting; // alias for blade
            return $row;
        });

        return [
            'totalUsers' => $totalUsers,
            'totalSaldo' => $totalSaldo,
            'totalTransaksi' => $totalTransaksi,
            'bulan' => $bulan,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'users' => $users,
            'members' => $members,
            'totalMembers' => $totalMembers,
            'memberMale' => $memberMale,
            'memberFemale' => $memberFemale,
            'memberT1' => $memberT1,
            'memberT2' => $memberT2,
            'memberT3' => $memberT3,
            'membersByRayon' => $membersByRayon,
            'subrayonStats' => $subrayonStats,
            'recentTransactions' => $recentTransactions,
            'monthlyIncome' => $monthlyIncome,
            'monthlyExpense' => $monthlyExpense,
            'insights' => [], // Add logic if needed
        ];
    }
}
