<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('managements') && !Schema::hasColumn('managements', 'photo_path')) {
            Schema::table('managements', function (Blueprint $table) {
                $table->string('photo_path')->nullable()->after('rayon');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('managements') && Schema::hasColumn('managements', 'photo_path')) {
            Schema::table('managements', function (Blueprint $table) {
                $table->dropColumn('photo_path');
            });
        }
    }
};

