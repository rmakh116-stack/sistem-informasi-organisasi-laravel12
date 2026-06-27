<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('anggota') || ! Schema::hasColumn('anggota', 'no_induk')) {
            return;
        }

        DB::transaction(function () {
            $members = DB::table('anggota')->orderBy('id')->get(['id', 'no_induk']);

            // Hindari benturan unique index selama nilai lama dinormalisasi.
            foreach ($members as $member) {
                DB::table('anggota')->where('id', $member->id)->update([
                    'no_induk' => 'TMP'.str_pad((string) $member->id, 8, '0', STR_PAD_LEFT),
                ]);
            }

            $used = [];
            foreach ($members as $member) {
                $digits = preg_replace('/\D/', '', (string) $member->no_induk);
                $candidate = strlen($digits) >= 4
                    ? substr($digits, 0, 4)
                    : str_pad($digits, 4, '0', STR_PAD_LEFT);

                if ($candidate === '' || isset($used[$candidate])) {
                    $candidate = $this->nextAvailableNumber($used);
                }

                $used[$candidate] = true;
                DB::table('anggota')->where('id', $member->id)->update([
                    'no_induk' => $candidate,
                ]);
            }
        });
    }

    private function nextAvailableNumber(array $used): string
    {
        for ($number = 1; $number <= 9999; $number++) {
            $candidate = str_pad((string) $number, 4, '0', STR_PAD_LEFT);
            if (! isset($used[$candidate])) {
                return $candidate;
            }
        }

        throw new RuntimeException('Nomor induk empat digit sudah habis.');
    }

    public function down(): void
    {
        // Format lama tidak dipulihkan karena mengandung data tambahan yang tidak valid.
    }
};
