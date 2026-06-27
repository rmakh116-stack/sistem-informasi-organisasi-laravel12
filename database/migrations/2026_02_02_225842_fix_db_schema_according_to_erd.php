<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Create Lookup Tables
        if (!Schema::hasTable('roles')) {
            Schema::create('roles', function (Blueprint $table) {
                $table->id();
                $table->string('nama_role');
            });
            // Seed default roles
            DB::table('roles')->insert([
                ['nama_role' => 'Admin'],
                ['nama_role' => 'User'],
            ]);
        }

        if (!Schema::hasTable('jenis_kelamin')) {
            Schema::create('jenis_kelamin', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
            });
            DB::table('jenis_kelamin')->insert([
                ['nama' => 'Laki-laki'],
                ['nama' => 'Perempuan'],
            ]);
        }

        if (!Schema::hasTable('tingkat')) {
            Schema::create('tingkat', function (Blueprint $table) {
                $table->id();
                $table->string('nama_tingkat');
            });
        }

        if (!Schema::hasTable('jabatan')) {
            Schema::create('jabatan', function (Blueprint $table) {
                $table->id();
                $table->string('nama_jabatan');
            });
        }

        if (!Schema::hasTable('sub_ranting')) {
            Schema::create('sub_ranting', function (Blueprint $table) {
                $table->id();
                $table->string('nama_sub_ranting');
            });
        }

        if (!Schema::hasTable('kategori_kas')) {
            Schema::create('kategori_kas', function (Blueprint $table) {
                $table->id();
                $table->string('nama_kategori');
            });
        }

        if (!Schema::hasTable('tipe_kas')) {
            Schema::create('tipe_kas', function (Blueprint $table) {
                $table->id();
                $table->string('nama_tipe');
            });
            DB::table('tipe_kas')->insert([
                ['nama_tipe' => 'Masuk'],
                ['nama_tipe' => 'Keluar'],
            ]);
        }

        // 2. Modify Users
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role_id')) {
                $table->foreignId('role_id')->nullable()->constrained('roles');
            }
        });

        // 3. Create Anggota
        if (!Schema::hasTable('anggota')) {
            Schema::create('anggota', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->foreignId('sub_ranting_id')->constrained('sub_ranting');
                $table->foreignId('jabatan_id')->constrained('jabatan');
                $table->foreignId('tingkat_id')->constrained('tingkat');
                $table->integer('umur');
                $table->foreignId('jenis_kelamin_id')->constrained('jenis_kelamin');
            });
        }

        // 4. Data Migration for Anggota (from members)
        if (Schema::hasTable('members')) {
            $members = DB::table('members')->get();
            foreach ($members as $m) {
                // Sub Ranting
                $subVal = $m->sub_ranting ?? ($m->rayon ?? 'Default');
                $subId = DB::table('sub_ranting')->where('nama_sub_ranting', $subVal)->value('id');
                if (!$subId) {
                    $subId = DB::table('sub_ranting')->insertGetId(['nama_sub_ranting' => $subVal]);
                }

                // Jabatan
                $jabVal = $m->jabatan ?? 'Anggota';
                $jabId = DB::table('jabatan')->where('nama_jabatan', $jabVal)->value('id');
                if (!$jabId) {
                    $jabId = DB::table('jabatan')->insertGetId(['nama_jabatan' => $jabVal]);
                }

                // Tingkat
                $tingkatVal = $m->tingkat ?? '1';
                $tingkatId = DB::table('tingkat')->where('nama_tingkat', $tingkatVal)->value('id');
                if (!$tingkatId) {
                    $tingkatId = DB::table('tingkat')->insertGetId(['nama_tingkat' => $tingkatVal]);
                }

                // Jenis Kelamin
                $jkVal = $m->jenis_kelamin ?? 'Laki-laki';
                $jkId = DB::table('jenis_kelamin')->where('nama', $jkVal)->value('id');
                if (!$jkId)
                    $jkId = 1;

                // Check if ID already exists in anggota to avoid duplicates if re-running
                if (!DB::table('anggota')->where('id', $m->id)->exists()) {
                    DB::table('anggota')->insert([
                        'id' => $m->id,
                        'nama' => $m->nama ?? $m->name ?? 'No Name',
                        'sub_ranting_id' => $subId,
                        'jabatan_id' => $jabId,
                        'tingkat_id' => $tingkatId,
                        'umur' => $m->umur ?? 0,
                        'jenis_kelamin_id' => $jkId,
                    ]);
                }
            }
        }

        // 5. Create Uang Kas
        if (!Schema::hasTable('uang_kas')) {
            Schema::create('uang_kas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('kategori_id')->constrained('kategori_kas');
                $table->integer('jumlah');
                $table->foreignId('tipe_id')->constrained('tipe_kas');
                $table->date('tanggal');
                $table->string('keterangan');
                $table->foreignId('anggota_id')->constrained('anggota');
            });
        }

        // 6. Data Migration for Cash Transactions (from cash_transactions)
        if (Schema::hasTable('cash_transactions') && Schema::hasTable('anggota')) {
            $txs = DB::table('cash_transactions')->get();
            foreach ($txs as $tx) {
                $catVal = $tx->kategori ?? ($tx->category ?? 'General');
                $catId = DB::table('kategori_kas')->where('nama_kategori', $catVal)->value('id');
                if (!$catId)
                    $catId = DB::table('kategori_kas')->insertGetId(['nama_kategori' => $catVal]);

                $typeVal = $tx->tipe ?? ($tx->type ?? 'Masuk');
                $typeId = DB::table('tipe_kas')->where('nama_tipe', $typeVal)->value('id');
                if (!$typeId)
                    $typeId = DB::table('tipe_kas')->insertGetId(['nama_tipe' => $typeVal]);

                $anggotaId = $tx->anggota_id ?? ($tx->member_id ?? null);

                if ($anggotaId && DB::table('anggota')->where('id', $anggotaId)->exists()) {
                    if (!DB::table('uang_kas')->where('id', $tx->id)->exists()) {
                        DB::table('uang_kas')->insert([
                            'id' => $tx->id,
                            'kategori_id' => $catId,
                            'jumlah' => $tx->jumlah ?? ($tx->amount ?? 0),
                            'tipe_id' => $typeId,
                            'tanggal' => $tx->tanggal ?? ($tx->date ?? now()),
                            'keterangan' => $tx->keterangan ?? ($tx->description ?? '-'),
                            'anggota_id' => $anggotaId,
                        ]);
                    }
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('uang_kas');
        Schema::dropIfExists('anggota');
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'role_id')) {
                $table->dropForeign(['role_id']);
                $table->dropColumn('role_id');
            }
        });
        Schema::dropIfExists('tipe_kas');
        Schema::dropIfExists('kategori_kas');
        Schema::dropIfExists('sub_ranting');
        Schema::dropIfExists('jabatan');
        Schema::dropIfExists('tingkat');
        Schema::dropIfExists('jenis_kelamin');
        Schema::dropIfExists('roles');
    }
};
