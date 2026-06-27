<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->replaceWording('Rayon', 'Sub Ranting');
    }

    public function down(): void
    {
        $this->replaceWording('Sub Ranting', 'Rayon');
    }

    private function replaceWording(string $from, string $to): void
    {
        if (! Schema::hasTable('kategori_kas')) {
            return;
        }

        DB::table('kategori_kas')
            ->select(['id', 'nama_kategori'])
            ->orderBy('id')
            ->each(function (object $category) use ($from, $to): void {
                $name = preg_replace(
                    '/\b'.preg_quote($from, '/').'\b/i',
                    $to,
                    (string) $category->nama_kategori
                );

                if ($name !== $category->nama_kategori) {
                    DB::table('kategori_kas')
                        ->where('id', $category->id)
                        ->update(['nama_kategori' => $name]);
                }
            });
    }
};
