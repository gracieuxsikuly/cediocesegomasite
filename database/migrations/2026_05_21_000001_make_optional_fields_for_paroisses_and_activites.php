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
        Schema::table('paroisses', function (Blueprint $table) {
            $table->string('responsable')->nullable()->change();
            $table->enum('fonction', ['zelateur', 'zelatrice'])->nullable()->change();
            $table->string('contact')->nullable()->change();
        });

        Schema::table('activiteprogrammes', function (Blueprint $table) {
            $table->dropForeign(['doyenne_id']);
            $table->dropForeign(['paroisse_id']);
        });

        Schema::table('activiteprogrammes', function (Blueprint $table) {
            $table->unsignedBigInteger('doyenne_id')->nullable()->change();
            $table->unsignedBigInteger('paroisse_id')->nullable()->change();

            $table->foreign('doyenne_id')->references('id')->on('doyennes')->nullOnDelete();
            $table->foreign('paroisse_id')->references('id')->on('paroisses')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activiteprogrammes', function (Blueprint $table) {
            $table->dropForeign(['doyenne_id']);
            $table->dropForeign(['paroisse_id']);
        });

        Schema::table('activiteprogrammes', function (Blueprint $table) {
            $table->unsignedBigInteger('doyenne_id')->nullable(false)->change();
            $table->unsignedBigInteger('paroisse_id')->nullable(false)->change();

            $table->foreign('doyenne_id')->references('id')->on('doyennes')->cascadeOnDelete();
            $table->foreign('paroisse_id')->references('id')->on('paroisses')->cascadeOnDelete();
        });

        Schema::table('paroisses', function (Blueprint $table) {
            $table->string('responsable')->nullable(false)->change();
            $table->enum('fonction', ['zelateur', 'zelatrice'])->nullable(false)->change();
            $table->string('contact')->nullable()->change();
        });
    }
};