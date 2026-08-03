<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('biens', function (Blueprint $table) {
            if (! Schema::hasColumn('biens', 'created_by')) {
                $table->foreignId('created_by')->nullable()->after('valeur_estimee')->constrained('users')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('biens', function (Blueprint $table) {
            if (Schema::hasColumn('biens', 'created_by')) {
                $table->dropConstrainedForeignId('created_by');
            }
        });
    }
};
