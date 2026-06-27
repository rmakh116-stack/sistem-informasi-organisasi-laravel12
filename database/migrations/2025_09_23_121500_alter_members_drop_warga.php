<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasColumn('members', 'warga')) {
            Schema::table('members', function (Blueprint $table) {
                $table->dropColumn('warga');
            });
        }
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            if (!Schema::hasColumn('members', 'warga')) {
                $table->string('warga', 100)->nullable();
            }
        });
    }
};

