<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubRantingDukun extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Data Desa/Sub-Ranting di Kecamatan Dukun, Gresik, Jawa Timur
     */
    public function run(): void
    {
        $desa = config('org.villages');

        foreach ($desa as $nama) {
            DB::table('sub_ranting')->updateOrInsert(
                ['nama_sub_ranting' => $nama],
                ['nama_sub_ranting' => $nama]
            );
        }

        // Entri lama hanya dihapus jika tidak lagi direferensikan anggota.
        DB::table('sub_ranting')
            ->whereNotIn('nama_sub_ranting', $desa)
            ->whereNotExists(function ($query) {
                $query->selectRaw('1')
                    ->from('anggota')
                    ->whereColumn('anggota.sub_ranting_id', 'sub_ranting.id');
            })
            ->delete();
    }
}
