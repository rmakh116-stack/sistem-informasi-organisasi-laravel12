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

        DB::transaction(function () {
            DB::table('sub_ranting')->updateOrInsert(
                ['nama_sub_ranting' => 'Sembunganyar'],
                ['nama_sub_ranting' => 'Sembunganyar']
            );
            $targetId = DB::table('sub_ranting')
                ->where('nama_sub_ranting', 'Sembunganyar')
                ->value('id');
            $legacyIds = DB::table('sub_ranting')
                ->where('nama_sub_ranting', 'Sendangagung')
                ->pluck('id');

            if ($legacyIds->isEmpty()) {
                return;
            }

            if (Schema::hasTable('anggota')) {
                DB::table('anggota')
                    ->whereIn('sub_ranting_id', $legacyIds)
                    ->update(['sub_ranting_id' => $targetId]);
            }

            if (Schema::hasTable('managements')) {
                foreach (['sub_ranting', 'rayon'] as $column) {
                    if (Schema::hasColumn('managements', $column)) {
                        DB::table('managements')
                            ->where($column, 'Sendangagung')
                            ->update([$column => 'Sembunganyar']);
                    }
                }
            }

            DB::table('sub_ranting')->whereIn('id', $legacyIds)->delete();
        });
    }

    public function down(): void
    {
        // Data tidak dikembalikan ke desa di luar Kecamatan Dukun.
    }
};
