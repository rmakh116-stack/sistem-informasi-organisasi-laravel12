<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $requiredTables = [
            'uang_kas',
            'tipe_kas',
            'kategori_kas',
            'anggota',
            'sub_ranting',
            'jabatan',
            'tingkat',
            'jenis_kelamin',
        ];

        foreach ($requiredTables as $table) {
            if (!Schema::hasTable($table)) {
                return;
            }
        }

        DB::table('uang_kas')
            ->where('jumlah', '<', 0)
            ->update(['jumlah' => DB::raw('ABS(jumlah)')]);

        $masukId = $this->firstOrCreateId('tipe_kas', 'nama_tipe', 'Masuk');
        $keluarId = $this->firstOrCreateId('tipe_kas', 'nama_tipe', 'Keluar');

        $incomeTotal = (int) DB::table('uang_kas')->where('tipe_id', $masukId)->sum('jumlah');
        $expenseTotal = (int) DB::table('uang_kas')->where('tipe_id', $keluarId)->sum('jumlah');
        $balance = $incomeTotal - $expenseTotal;

        if ($balance >= 0) {
            return;
        }

        DB::table('uang_kas')->insert([
            'kategori_id' => $this->firstOrCreateId('kategori_kas', 'nama_kategori', 'Penyesuaian Saldo'),
            'jumlah' => abs($balance),
            'tipe_id' => $masukId,
            'tanggal' => now()->toDateString(),
            'keterangan' => 'Penyesuaian otomatis agar saldo kas tidak minus.',
            'anggota_id' => $this->fallbackMemberId(),
        ]);
    }

    public function down(): void
    {
        if (!Schema::hasTable('uang_kas')) {
            return;
        }

        DB::table('uang_kas')
            ->where('keterangan', 'Penyesuaian otomatis agar saldo kas tidak minus.')
            ->delete();
    }

    private function fallbackMemberId(): int
    {
        $memberId = DB::table('anggota')->where('nama', 'Transaksi Umum')->value('id');
        if ($memberId) {
            return (int) $memberId;
        }

        return (int) DB::table('anggota')->insertGetId([
            'nama' => 'Transaksi Umum',
            'sub_ranting_id' => $this->firstOrCreateId('sub_ranting', 'nama_sub_ranting', 'UMUM'),
            'jabatan_id' => $this->firstOrCreateId('jabatan', 'nama_jabatan', 'Umum'),
            'tingkat_id' => $this->firstOrCreateId('tingkat', 'nama_tingkat', '-'),
            'umur' => 0,
            'jenis_kelamin_id' => $this->firstOrCreateId('jenis_kelamin', 'nama', 'Laki-laki'),
        ]);
    }

    private function firstOrCreateId(string $table, string $column, string $value): int
    {
        $id = DB::table($table)->where($column, $value)->value('id');
        if ($id) {
            return (int) $id;
        }

        return (int) DB::table($table)->insertGetId([$column => $value]);
    }
};
