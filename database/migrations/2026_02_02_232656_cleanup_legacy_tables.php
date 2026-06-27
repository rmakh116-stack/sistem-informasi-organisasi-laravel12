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
        // Disable FK checks to allow dropping tables referenced by others (if any leftovers exist)
        Schema::disableForeignKeyConstraints();

        // Drop legacy tables that have been replaced by 'anggota' and 'uang_kas'
        Schema::dropIfExists('members');
        Schema::dropIfExists('cash_transactions');
        Schema::dropIfExists('cash_accounts'); // Concept removed in new ERD

        // Re-enable FK checks
        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // We cannot easily recreate the lost data.
    }
};
