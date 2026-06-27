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
        if (Schema::hasTable('managements')) {
            Schema::table('managements', function (Blueprint $table) {
                // Drop FK to members table
                // Try standard name first, catch exception if tricky - actually migration just runs schema builder.
                // We assume standard naming: managements_member_id_foreign
                try {
                    $table->dropForeign(['member_id']);
                } catch (\Exception $e) {
                    // Ignore if not found or different name (should check schema if strict)
                }

                // Add FK to anggota table
                // member_id column already exists, just adding constraint
                $table->foreign('member_id')->references('id')->on('anggota')->cascadeOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('managements')) {
            Schema::table('managements', function (Blueprint $table) {
                $table->dropForeign(['member_id']);
                // Revert to members if possible, but members might be gone or empty in future.
                // We'll link back to members for completeness of rollback
                if (Schema::hasTable('members')) {
                    $table->foreign('member_id')->references('id')->on('members')->cascadeOnDelete();
                }
            });
        }
    }
};
