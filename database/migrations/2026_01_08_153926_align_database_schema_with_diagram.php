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
        // 1. Modify Users Table
        Schema::table('users', function (Blueprint $table) {
            // Rename 'name' to 'nama' if not already
            if (Schema::hasColumn('users', 'name') && !Schema::hasColumn('users', 'nama')) {
                $table->renameColumn('name', 'nama');
            }
            // Add 'username'
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username')->unique()->nullable()->after('email');
            }
            // Diagram shows 'role' column. We will add it for compatibility with the diagram,
            // even if Spatie is used. Spatie uses model_has_roles table.
            // We can treat this as a "display role" or simple string role.
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->nullable()->after('password');
            }
        });

        // 2. Modify Members (Anggota) Table
        Schema::table('members', function (Blueprint $table) {
            // Rename 'rayon' to 'sub_ranting'
            if (Schema::hasColumn('members', 'rayon') && !Schema::hasColumn('members', 'sub_ranting')) {
                $table->renameColumn('rayon', 'sub_ranting');
            }
            // Ensure 'jabatan' exists (already added by previous migration, but good to be safe)
            if (!Schema::hasColumn('members', 'jabatan')) {
                $table->string('jabatan')->nullable();
            }
        });

        // 3. Modify Cash Transactions (UangKAS) Table
        Schema::table('cash_transactions', function (Blueprint $table) {
            // Rename columns to match diagram indonesian terms
            if (Schema::hasColumn('cash_transactions', 'category') && !Schema::hasColumn('cash_transactions', 'kategori')) {
                $table->renameColumn('category', 'kategori');
            }
            if (Schema::hasColumn('cash_transactions', 'amount') && !Schema::hasColumn('cash_transactions', 'jumlah')) {
                $table->renameColumn('amount', 'jumlah');
            }
            if (Schema::hasColumn('cash_transactions', 'type') && !Schema::hasColumn('cash_transactions', 'tipe')) {
                $table->renameColumn('type', 'tipe');
            }

            // Relationship to Anggota (members)
            // Diagram: UangKAS -> Anggota (anggota_id)
            if (!Schema::hasColumn('cash_transactions', 'anggota_id')) {
                // Determine if we should make it nullable first to avoid data issues
                $table->foreignId('anggota_id')->nullable()->constrained('members')->cascadeOnDelete();
            }

            // Diagram doesn't show account_id or user_id.
            // We can make them nullable or drop them if we are strict.
            // For safety, we make them nullable.
            if (Schema::hasColumn('cash_transactions', 'account_id')) {
                $table->unsignedBigInteger('account_id')->nullable()->change();
            }
            if (Schema::hasColumn('cash_transactions', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert Users
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'nama')) {
                $table->renameColumn('nama', 'name');
            }
            if (Schema::hasColumn('users', 'username')) {
                $table->dropColumn('username');
            }
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
        });

        // Revert Members
        Schema::table('members', function (Blueprint $table) {
            if (Schema::hasColumn('members', 'sub_ranting')) {
                $table->renameColumn('sub_ranting', 'rayon');
            }
        });

        // Revert Cash
        Schema::table('cash_transactions', function (Blueprint $table) {
            $table->renameColumn('kategori', 'category');
            $table->renameColumn('jumlah', 'amount');
            $table->renameColumn('tipe', 'type');
            $table->dropForeign(['anggota_id']);
            $table->dropColumn('anggota_id');
        });
    }
};
