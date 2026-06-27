<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('forum_comments')->delete();
        DB::table('article_comments')->delete();
        DB::table('forums')->delete();
        DB::table('articles')->delete();
        DB::table('informations')->delete();
    }

    public function down(): void
    {
        // Deleted content is intentionally not restored.
    }
};
