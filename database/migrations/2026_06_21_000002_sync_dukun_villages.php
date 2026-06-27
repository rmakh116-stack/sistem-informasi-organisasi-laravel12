<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('sub_ranting')) {
            return;
        }

        $aliases = [
            'Babak Sari' => 'Babaksari',
            'Bire' => 'Bangeran',
            'Gedongmulyo' => 'Gedongkedoan',
            'Petiyintung' => 'Petiyintunggal',
            'Sendangagung' => 'Sembunganyar',
            'Sidomulyo' => 'Dukuhkembar',
            'Tanubayan' => 'Imaan',
            'Tirto' => 'Tiremenggal',
        ];

        DB::transaction(function () use ($aliases) {
            foreach (config('org.villages') as $village) {
                DB::table('sub_ranting')->updateOrInsert(
                    ['nama_sub_ranting' => $village],
                    ['nama_sub_ranting' => $village]
                );
            }

            foreach ($aliases as $oldName => $newName) {
                $oldIds = DB::table('sub_ranting')
                    ->where('nama_sub_ranting', $oldName)
                    ->pluck('id');

                if ($oldIds->isEmpty()) {
                    continue;
                }

                $newId = DB::table('sub_ranting')
                    ->where('nama_sub_ranting', $newName)
                    ->value('id');

                if (Schema::hasTable('anggota')) {
                    DB::table('anggota')
                        ->whereIn('sub_ranting_id', $oldIds)
                        ->update(['sub_ranting_id' => $newId]);
                }

                if (Schema::hasTable('managements')) {
                    foreach (['sub_ranting', 'rayon'] as $column) {
                        if (Schema::hasColumn('managements', $column)) {
                            DB::table('managements')
                                ->where($column, $oldName)
                                ->update([$column => $newName]);
                        }
                    }
                }

                DB::table('sub_ranting')->whereIn('id', $oldIds)->delete();
            }

            DB::table('sub_ranting')
                ->whereNotIn('nama_sub_ranting', config('org.villages'))
                ->whereNotExists(function ($query) {
                    $query->selectRaw('1')
                        ->from('anggota')
                        ->whereColumn('anggota.sub_ranting_id', 'sub_ranting.id');
                })
                ->delete();
        });
    }

    public function down(): void
    {
        // Normalisasi data master tidak dikembalikan ke nama desa yang salah.
    }
};
