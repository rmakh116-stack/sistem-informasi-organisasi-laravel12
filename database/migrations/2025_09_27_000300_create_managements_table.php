<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('managements')) {
            Schema::create('managements', function (Blueprint $table) {
                $table->id();
                $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
                $table->string('jabatan', 100); // posisi/jabatan pengurus
                $table->string('rayon', 100);   // redundan utk filter cepat
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('managements');
    }
};

