<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnggotaDukunSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subs = DB::table('sub_ranting')->pluck('id', 'nama_sub_ranting');
        if ($subs->isEmpty()) {
            // fallback: ensure at least one sub_ranting exists
            $id = DB::table('sub_ranting')->insertGetId(['nama_sub_ranting' => 'Dukun']);
            $subs = collect(['Dukun' => $id]);
        }

        // Ensure lookup records exist
        $jabatanId = DB::table('jabatan')->where('nama_jabatan', 'Anggota')->value('id')
            ?? DB::table('jabatan')->insertGetId(['nama_jabatan' => 'Anggota']);
        $tingkatId = DB::table('tingkat')->where('nama_tingkat', '1')->value('id')
            ?? DB::table('tingkat')->insertGetId(['nama_tingkat' => '1']);
        $jkL = DB::table('jenis_kelamin')->where('nama', 'Laki-laki')->value('id')
            ?? DB::table('jenis_kelamin')->insertGetId(['nama' => 'Laki-laki']);
        $jkP = DB::table('jenis_kelamin')->where('nama', 'Perempuan')->value('id')
            ?? DB::table('jenis_kelamin')->insertGetId(['nama' => 'Perempuan']);

        $counter = 1;
        foreach ($subs as $subName => $subId) {
            // Create 8 anggota per desa
            for ($i = 1; $i <= 8; $i++) {
                $nama = sprintf('%s - Warga %02d', $subName, $i);
                $noInduk = sprintf('%04d', $counter);
                $umur = rand(18, 60);
                $jk = ($i % 2 === 0) ? $jkP : $jkL;

                DB::table('anggota')->insert([
                    'nama' => $nama,
                    'no_induk' => $noInduk,
                    'sub_ranting_id' => $subId,
                    'jabatan_id' => $jabatanId,
                    'tingkat_id' => $tingkatId,
                    'umur' => $umur,
                    'jenis_kelamin_id' => $jk,
                ]);

                $counter++;
            }
        }
    }
}
