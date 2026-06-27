<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        Schema::dropIfExists('article_comments');
        Schema::dropIfExists('articles');
        Schema::dropIfExists('forum_comments');
        Schema::dropIfExists('forums');
        Schema::dropIfExists('comments');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('informations');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('events');
        Schema::dropIfExists('failed_jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('jobs');

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        // This cleanup is intentionally irreversible from this migration.
    }
};
