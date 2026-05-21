<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('emission_radio_marias', function (Blueprint $table) {
            if (! Schema::hasColumn('emission_radio_marias', 'nombre_jaimes')) {
                $table->unsignedBigInteger('nombre_jaimes')->default(0)->after('nombre_ecoutes');
            }
        });

        if (! Schema::hasTable('emission_radio_maria_commentaires')) {
            Schema::create('emission_radio_maria_commentaires', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('emission_radio_maria_id');
                $table->string('nom');
                $table->text('content');
                $table->timestamps();
            });
        }

        if (! $this->foreignKeyExists('emission_radio_maria_commentaires', 'ermc_emission_fk')) {
            Schema::table('emission_radio_maria_commentaires', function (Blueprint $table) {
                $table->foreign('emission_radio_maria_id', 'ermc_emission_fk')
                    ->references('id')
                    ->on('emission_radio_marias')
                    ->cascadeOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('emission_radio_maria_commentaires')
            && $this->foreignKeyExists('emission_radio_maria_commentaires', 'ermc_emission_fk')) {
            Schema::table('emission_radio_maria_commentaires', function (Blueprint $table) {
                $table->dropForeign('ermc_emission_fk');
            });
        }

        Schema::dropIfExists('emission_radio_maria_commentaires');

        Schema::table('emission_radio_marias', function (Blueprint $table) {
            if (Schema::hasColumn('emission_radio_marias', 'nombre_jaimes')) {
                $table->dropColumn('nombre_jaimes');
            }
        });
    }

    private function foreignKeyExists(string $table, string $constraint): bool
    {
        return DB::table('information_schema.table_constraints')
            ->where('constraint_schema', DB::raw('database()'))
            ->where('table_name', $table)
            ->where('constraint_name', $constraint)
            ->where('constraint_type', 'FOREIGN KEY')
            ->exists();
    }
};