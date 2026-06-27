<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('anggota')) {
            Schema::table('anggota', function (Blueprint $table) {
                if (!Schema::hasColumn('anggota', 'no_induk')) {
                    $table->string('no_induk')->nullable()->unique()->after('id');
                }
            });

            // Jika kolom sudah ada (dari migrasi sebelumnya) tapi belum punya unique index,
            // tambahkan unique index secara manual.
            if (Schema::hasColumn('anggota', 'no_induk')
                && !Schema::hasIndex('anggota', ['no_induk'], 'unique')) {
                Schema::table('anggota', function (Blueprint $table) {
                    $table->unique('no_induk');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('anggota')) {
            Schema::table('anggota', function (Blueprint $table) {
                if (Schema::hasColumn('anggota', 'no_induk')) {
                    $table->dropUnique(['no_induk']);
                    $table->dropColumn('no_induk');
                }
            });
        }
    }
};
