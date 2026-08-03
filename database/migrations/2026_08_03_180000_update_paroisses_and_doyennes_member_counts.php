<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('paroisses', function (Blueprint $table) {
            if (Schema::hasColumn('paroisses', 'nombreaproximatifmembre')) {
                $table->dropColumn('nombreaproximatifmembre');
            }

            if (! Schema::hasColumn('paroisses', 'count_croisillons')) {
                $table->unsignedInteger('count_croisillons')->default(0)->after('contact');
            }
            if (! Schema::hasColumn('paroisses', 'count_feunouveau')) {
                $table->unsignedInteger('count_feunouveau')->default(0)->after('count_croisillons');
            }
            if (! Schema::hasColumn('paroisses', 'count_cadets')) {
                $table->unsignedInteger('count_cadets')->default(0)->after('count_feunouveau');
            }
            if (! Schema::hasColumn('paroisses', 'count_equap')) {
                $table->unsignedInteger('count_equap')->default(0)->after('count_cadets');
            }
        });

        Schema::table('doyennes', function (Blueprint $table) {
            if (Schema::hasColumn('doyennes', 'nombreaproximatifmembre')) {
                $table->dropColumn('nombreaproximatifmembre');
            }
        });
    }

    public function down(): void
    {
        Schema::table('paroisses', function (Blueprint $table) {
            foreach (['count_croisillons', 'count_feunouveau', 'count_cadets', 'count_equap'] as $column) {
                if (Schema::hasColumn('paroisses', $column)) {
                    $table->dropColumn($column);
                }
            }

            if (! Schema::hasColumn('paroisses', 'nombreaproximatifmembre')) {
                $table->integer('nombreaproximatifmembre')->nullable();
            }
        });

        Schema::table('doyennes', function (Blueprint $table) {
            if (! Schema::hasColumn('doyennes', 'nombreaproximatifmembre')) {
                $table->integer('nombreaproximatifmembre')->nullable();
            }
        });
    }
};
