<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ressources', function (Blueprint $table) {
            if (! Schema::hasColumn('ressources', 'nombre_vues')) {
                $table->unsignedBigInteger('nombre_vues')->default(0)->after('formatressource');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ressources', function (Blueprint $table) {
            if (Schema::hasColumn('ressources', 'nombre_vues')) {
                $table->dropColumn('nombre_vues');
            }
        });
    }
};