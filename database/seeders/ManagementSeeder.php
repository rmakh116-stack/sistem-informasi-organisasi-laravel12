<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Member;
use App\Models\Management;
use App\Models\Jabatan;
use App\Models\SubRanting;
use App\Models\Tingkat;
use App\Models\JenisKelamin;
use Illuminate\Support\Facades\DB;

class ManagementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Truncate managements first to avoid duplicates
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Management::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $data = [
            ['jabatan' => 'Penasehat', 'nama' => 'Ali Shodiqin', 'gender' => 'Laki-laki', 'tingkat' => '3', 'umur' => 52],
            ['jabatan' => 'Ketua Ranting', 'nama' => 'Aguk Iswahyudi', 'gender' => 'Laki-laki', 'tingkat' => '3', 'umur' => 45],
            ['jabatan' => 'Wakil Ketua', 'nama' => 'Ahmad Dhani S', 'gender' => 'Laki-laki', 'tingkat' => '2', 'umur' => 38],
            ['jabatan' => 'Bendahara', 'nama' => 'Eko Andhi Nugroho', 'gender' => 'Laki-laki', 'tingkat' => '2', 'umur' => 34],
            ['jabatan' => 'Sekretaris I', 'nama' => 'Nur Rohma Widiya Ningsih', 'gender' => 'Perempuan', 'tingkat' => '2', 'umur' => 28],
            ['jabatan' => 'Sekretaris II', 'nama' => 'Riski Rahmadhani', 'gender' => 'Perempuan', 'tingkat' => '2', 'umur' => 26],
            ['jabatan' => 'Ketua Bidang Humas', 'nama' => 'Rm. Arif Kurnia Hidayah', 'gender' => 'Laki-laki', 'tingkat' => '2', 'umur' => 35],
            ['jabatan' => 'Anggota Humas I', 'nama' => 'Moh. Irfan Aditiya', 'gender' => 'Laki-laki', 'tingkat' => '1', 'umur' => 24],
            ['jabatan' => 'Anggota Humas II', 'nama' => 'Moh. Ilham Fajri', 'gender' => 'Laki-laki', 'tingkat' => '1', 'umur' => 23],
            ['jabatan' => 'Anggota Humas III', 'nama' => 'Moh. Indra Arid Fauzan', 'gender' => 'Laki-laki', 'tingkat' => '1', 'umur' => 22],
            ['jabatan' => 'Ketua Dewan Teknik', 'nama' => 'Moh. Isnaini', 'gender' => 'Laki-laki', 'tingkat' => '3', 'umur' => 42],
            ['jabatan' => 'Anggota Dewan Teknik I', 'nama' => 'Dias Ahmad F', 'gender' => 'Laki-laki', 'tingkat' => '2', 'umur' => 25],
            ['jabatan' => 'Anggota Dewan Teknik II', 'nama' => 'Ibrahim Rifqi', 'gender' => 'Laki-laki', 'tingkat' => '2', 'umur' => 26],
            ['jabatan' => 'Ketua Bidang Keagamaan', 'nama' => 'Moh. Rois', 'gender' => 'Laki-laki', 'tingkat' => '2', 'umur' => 39],
            ['jabatan' => 'Anggota Keagamaan I', 'nama' => 'M. Ainur Ridho', 'gender' => 'Laki-laki', 'tingkat' => '1', 'umur' => 23],
            ['jabatan' => 'Anggota Keagamaan II', 'nama' => 'Ahmad Hamizul F', 'gender' => 'Laki-laki', 'tingkat' => '1', 'umur' => 24],
            ['jabatan' => 'Anggota Keagamaan III', 'nama' => 'M. Nizam Khoiruddin', 'gender' => 'Laki-laki', 'tingkat' => '1', 'umur' => 22],
            ['jabatan' => 'Ketua Bidang Keamanan', 'nama' => 'Fauzan', 'gender' => 'Laki-laki', 'tingkat' => '2', 'umur' => 36],
            ['jabatan' => 'Anggota Keamanan I', 'nama' => 'Andre', 'gender' => 'Laki-laki', 'tingkat' => '1', 'umur' => 24],
            ['jabatan' => 'Anggota Keamanan II', 'nama' => 'Saipul Anwar', 'gender' => 'Laki-laki', 'tingkat' => '1', 'umur' => 25],
            ['jabatan' => 'Anggota Keamanan III', 'nama' => 'Apirut', 'gender' => 'Laki-laki', 'tingkat' => '1', 'umur' => 23],
            ['jabatan' => 'Anggota Keamanan IV', 'nama' => 'Azizul', 'gender' => 'Laki-laki', 'tingkat' => '1', 'umur' => 22],
            ['jabatan' => 'Ketua Bidang Kewirausahaan', 'nama' => 'Wahyu Fajar Adi S', 'gender' => 'Laki-laki', 'tingkat' => '2', 'umur' => 31],
            ['jabatan' => 'Anggota Kewirausahaan I', 'nama' => 'Ulul Arham', 'gender' => 'Laki-laki', 'tingkat' => '1', 'umur' => 24],
            ['jabatan' => 'Anggota Kewirausahaan II', 'nama' => 'M. Abdul Faqih', 'gender' => 'Laki-laki', 'tingkat' => '1', 'umur' => 25],
        ];

        // Fetch villages to distribute management members randomly across actual villages
        $villages = SubRanting::all();
        if ($villages->isEmpty()) {
            $defaultSubRantingId = SubRanting::firstOrCreate(['nama_sub_ranting' => 'Dukunanyar'])->id;
        }

        foreach ($data as $index => $item) {
            $nama = trim($item['nama']);
            $jabatanName = trim($item['jabatan']);
            $genderName = trim($item['gender']);
            $tingkatName = trim($item['tingkat']);
            $umur = $item['umur'];

            // Find or create Jabatan
            $jabatan = Jabatan::firstOrCreate(['nama_jabatan' => $jabatanName]);

            // Find or create Tingkat
            $tingkat = Tingkat::firstOrCreate(['nama_tingkat' => $tingkatName]);

            // Find or create Jenis Kelamin
            $gender = JenisKelamin::firstOrCreate(['nama' => $genderName]);

            // Pick a village
            $village = $villages->isEmpty() ? SubRanting::find($defaultSubRantingId) : $villages->random();
            $subRantingId = $village->id;

            // Generate realistic No Induk, Angkatan, and Tahun Pengesahan
            $paddedIndex = sprintf('%04d', $index + 1);
            $noInduk = $paddedIndex;

            if (in_array($jabatanName, ['Penasehat', 'Ketua Ranting'])) {
                $angkatan = rand(45, 65);
                $tahunPengesahan = rand(1995, 2005);
            } elseif (str_contains($jabatanName, 'Ketua') || str_contains($jabatanName, 'Wakil') || in_array($jabatanName, ['Bendahara', 'Sekretaris I', 'Sekretaris II'])) {
                $angkatan = rand(70, 95);
                $tahunPengesahan = rand(2006, 2018);
            } else {
                $angkatan = rand(100, 130);
                $tahunPengesahan = rand(2019, 2025);
            }

            // Find existing member by name or create a new one
            $member = Member::where('nama', $nama)->first();

            if ($member) {
                // Update existing member
                $member->update([
                    'no_induk' => $noInduk,
                    'angkatan' => $angkatan,
                    'tahun_pengesahan' => $tahunPengesahan,
                    'sub_ranting_id' => $subRantingId,
                    'jabatan_id' => $jabatan->id,
                    'tingkat_id' => $tingkat->id,
                    'umur' => $umur,
                    'jenis_kelamin_id' => $gender->id,
                ]);
            } else {
                // Create new member
                $member = Member::create([
                    'nama' => $nama,
                    'no_induk' => $noInduk,
                    'angkatan' => $angkatan,
                    'tahun_pengesahan' => $tahunPengesahan,
                    'sub_ranting_id' => $subRantingId,
                    'jabatan_id' => $jabatan->id,
                    'tingkat_id' => $tingkat->id,
                    'umur' => $umur,
                    'jenis_kelamin_id' => $gender->id,
                ]);
            }

            // Create Management record
            $payload = [
                'member_id' => $member->id,
                'jabatan' => $jabatanName,
                'rayon' => $village->nama_sub_ranting,
            ];

            Management::create($payload);
        }
    }
}
