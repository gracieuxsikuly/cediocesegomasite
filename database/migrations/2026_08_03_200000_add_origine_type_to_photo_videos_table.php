<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('photo_videos', 'origine_type')) {
            Schema::table('photo_videos', function (Blueprint $table) {
                $table->string('origine_type', 30)->default('paroisse')->after('liens');
            });
        }

        $this->dropForeignIfExists('photo_videos', 'photo_videos_doyenne_id_foreign');
        $this->dropForeignIfExists('photo_videos', 'photo_videos_paroisse_id_foreign');

        Schema::table('photo_videos', function (Blueprint $table) {
            $table->unsignedBigInteger('doyenne_id')->nullable()->change();
            $table->unsignedBigInteger('paroisse_id')->nullable()->change();
        });

        // Recreer les FK seulement si le moteur les supporte (InnoDB)
        try {
            Schema::table('photo_videos', function (Blueprint $table) {
                $table->foreign('doyenne_id')->references('id')->on('doyennes')->nullOnDelete();
                $table->foreign('paroisse_id')->references('id')->on('paroisses')->nullOnDelete();
            });
        } catch (\Throwable $e) {
            // MyISAM / contraintes deja absentes : ignorer
        }

        DB::table('photo_videos')->whereNotNull('paroisse_id')->update(['origine_type' => 'paroisse']);
        DB::table('photo_videos')->whereNull('paroisse_id')->whereNotNull('doyenne_id')->update(['origine_type' => 'doyenne']);
        DB::table('photo_videos')->whereNull('paroisse_id')->whereNull('doyenne_id')->update(['origine_type' => 'diocese']);
    }

    public function down(): void
    {
        $this->dropForeignIfExists('photo_videos', 'photo_videos_doyenne_id_foreign');
        $this->dropForeignIfExists('photo_videos', 'photo_videos_paroisse_id_foreign');

        if (Schema::hasColumn('photo_videos', 'origine_type')) {
            Schema::table('photo_videos', function (Blueprint $table) {
                $table->dropColumn('origine_type');
            });
        }
    }

    private function dropForeignIfExists(string $table, string $constraint): void
    {
        try {
            Schema::table($table, function (Blueprint $blueprint) use ($constraint) {
                $blueprint->dropForeign($constraint);
            });
        } catch (\Throwable $e) {
            // contrainte absente
        }
    }
};
