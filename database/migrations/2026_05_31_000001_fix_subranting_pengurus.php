<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Data pengurus dari laporan: nama => rayon (desa) = sub_ranting
        $pengurusData = [
            'Dias Ahmad F'                  => 'Sekargadung',
            'Ibrahim Rifqi'                 => 'Sekargadung',
            'Moh. Irfan Aditiya'            => 'Dukunanyar',
            'Moh. Ilham Fajri'              => 'Babakbawo',
            'Moh. Indra Arid Fauzan'        => 'Bulangan',
            'M. Ainur Ridho'                => 'Sambogunung',
            'Ahmad Hamizul F'               => 'Madumulyorejo',
            'M. Nizam Khoiruddin'           => 'Padangbandung',
            'Andre'                         => 'Dukunanyar',
            'Saipul Anwar'                  => 'Baron',
            'Apirut'                        => 'Gedongkedoan',
            'Azizul'                        => 'Tebuwung',
            'Ulul Arham'                    => 'Sendangagung',
            'M. Abdul Faqih'                => 'Sawo',
            'Eko Andhi Nugroho'             => 'Madumulyorejo',
            'Rm. Arif Kurnia Hidayah'       => 'Mojopetung',
            'Moh. Rois'                     => 'Dukunanyar',
            'Fauzan'                        => 'Bulangan',
            'Wahyu Fajar Adi S'             => 'Dukunanyar',
            'Moh. Isnaini'                  => 'Babaksari',
            'Aguk Iswahyudi'                => 'Dukunanyar',
            'Ali Shodiqin'                  => 'Babaksari',
            'Nur Rohma Widiya Ningsih'      => 'Bangeran',
            'Riski Rahmadhani'              => 'Sendangagung',
            'Ahmad Dhani S'                 => 'Dukunanyar',
        ];

        foreach ($pengurusData as $nama => $subRantingNama) {
            // Cari atau buat sub_ranting
            $subRanting = DB::table('sub_ranting')
                ->where('nama_sub_ranting', $subRantingNama)
                ->first();

            if (!$subRanting) {
                $subRantingId = DB::table('sub_ranting')->insertGetId([
                    'nama_sub_ranting' => $subRantingNama,
                ]);
            } else {
                $subRantingId = $subRanting->id;
            }

            // Update anggota yang namanya cocok
            DB::table('anggota')
                ->where('nama', $nama)
                ->update(['sub_ranting_id' => $subRantingId]);
        }
    }

    public function down(): void
    {
        // Tidak bisa di-revert karena data lama tidak disimpan
    }
};
