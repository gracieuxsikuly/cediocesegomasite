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
        Schema::table('activiteprogrammes', function (Blueprint $table) {
            if (! Schema::hasColumn('activiteprogrammes', 'nombre_vues')) {
                $table->unsignedBigInteger('nombre_vues')->default(0)->after('slug');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activiteprogrammes', function (Blueprint $table) {
            if (Schema::hasColumn('activiteprogrammes', 'nombre_vues')) {
                $table->dropColumn('nombre_vues');
            }
        });
    }
};