<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('blog_posts', 'images')) {
            Schema::table('blog_posts', function (Blueprint $table) {
                // Jusqu'à 4 photos supplémentaires : [{"path": "...", "legende": "..."}, ...]
                $table->text('images')->nullable()->after('legende_image');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('blog_posts', 'images')) {
            Schema::table('blog_posts', function (Blueprint $table) {
                $table->dropColumn('images');
            });
        }
    }
};
