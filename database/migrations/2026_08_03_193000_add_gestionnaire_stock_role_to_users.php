<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY role ENUM(
            'user',
            'admin',
            'activites_ressources',
            'radio_maria',
            'manager_donnees',
            'secretariat',
            'zelateur',
            'tresorerie',
            'gestionnaire_stock'
        ) NOT NULL DEFAULT 'admin'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY role ENUM(
            'user',
            'admin',
            'activites_ressources',
            'radio_maria',
            'manager_donnees',
            'secretariat',
            'zelateur',
            'tresorerie'
        ) NOT NULL DEFAULT 'admin'");
    }
};
