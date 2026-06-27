<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('rayon', 100);
            $table->string('warga', 100);
            $table->string('tingkat', 50);
            $table->unsignedTinyInteger('umur');
            $table->string('jenis_kelamin', 20); // Laki-laki / Perempuan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};

