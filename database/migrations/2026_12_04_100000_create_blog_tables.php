<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('blog_categories')) {
            Schema::create('blog_categories', function (Blueprint $table) {
                $table->id();
                $table->string('nom');
                $table->string('slug')->unique();
                $table->string('description', 500)->nullable();
                $table->string('couleur', 20)->default('#28a6d8');
                $table->timestamps();
            });
        }

        // Une exécution précédente a pu échouer après avoir créé la table (sans être
        // enregistrée) : la table est alors forcément vide, on la recrée proprement.
        Schema::dropIfExists('blog_posts');

        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_category_id')->nullable()->constrained('blog_categories')->nullOnDelete();
            // Auteur : simple index. La clé étrangère est ajoutée plus bas seulement si
            // la table users est compatible (certaines bases ont users.id en INT ou en MyISAM).
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('titre');
            $table->string('slug')->unique();
            $table->text('extrait')->nullable();
            $table->longText('contenu');
            $table->string('image_couverture')->nullable();
            $table->string('legende_image')->nullable();
            $table->string('tags')->nullable();
            $table->string('meta_description', 300)->nullable();
            $table->enum('statut', ['brouillon', 'publie'])->default('brouillon');
            $table->timestamp('publie_le')->nullable();
            $table->boolean('en_vedette')->default(false);
            $table->unsignedBigInteger('nombre_vues')->default(0);
            $table->timestamps();

            $table->index(['statut', 'publie_le']);
        });

        if ($this->usersSupportsForeignKey()) {
            Schema::table('blog_posts', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_posts');
        Schema::dropIfExists('blog_categories');
    }

    /** users.id doit être un BIGINT UNSIGNED dans une table InnoDB (MySQL/MariaDB). */
    private function usersSupportsForeignKey(): bool
    {
        $connection = DB::connection();
        if (! in_array($connection->getDriverName(), ['mysql', 'mariadb'], true)) {
            return true;
        }

        $database = $connection->getDatabaseName();
        $table = $connection->getTablePrefix().'users';

        $engine = DB::selectOne(
            'SELECT ENGINE AS engine FROM information_schema.TABLES WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?',
            [$database, $table]
        );
        $column = DB::selectOne(
            'SELECT COLUMN_TYPE AS type FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?',
            [$database, $table, 'id']
        );

        return $engine && $column
            && strtolower((string) $engine->engine) === 'innodb'
            && str_starts_with(strtolower((string) $column->type), 'bigint')
            && str_contains(strtolower((string) $column->type), 'unsigned');
    }
};
