<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            // Document PDF joint, téléchargeable depuis l'article (facultatif).
            if (! Schema::hasColumn('blog_posts', 'fichier_pdf')) {
                $table->string('fichier_pdf')->nullable()->after('images');
            }
            if (! Schema::hasColumn('blog_posts', 'fichier_pdf_nom')) {
                $table->string('fichier_pdf_nom')->nullable()->after('fichier_pdf');
            }
        });
    }

    public function down(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $columns = array_filter(['fichier_pdf', 'fichier_pdf_nom'], fn ($c) => Schema::hasColumn('blog_posts', $c));
            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
