<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Migration pour refactoriser la table pools selon la logique 3 niveaux
     * Niveau 0: All (racine)
     * Niveau 1: Pool principal (Delta, Epsilon, Gamma)
     * Niveau 2: Sous-pool (Delta 1, Delta 2)
     * Niveau 3: Section (Delta 1-2, Delta 1-3)
     */
    public function up()
    {
        // Ajouter les colonnes manquantes si elles n'existent pas
        Schema::table('pools', function (Blueprint $table) {
            // Colonne numero pour les sous-pools (ex: 1 pour Delta 1)
            if (!Schema::hasColumn('pools', 'numero')) {
                $table->integer('numero')->nullable()->after('niveau');
            }

            // Colonne sous_numero pour les sections (ex: 2 pour Delta 1-2)
            if (!Schema::hasColumn('pools', 'sous_numero')) {
                $table->integer('sous_numero')->nullable()->after('numero');
            }

            // Type de pool pour faciliter les requêtes
            if (!Schema::hasColumn('pools', 'type')) {
                $table->enum('type', ['all', 'principal', 'sous-pool', 'section'])->default('principal')->after('sous_numero');
            }

            // Index pour performances
            if (!Schema::hasIndex('pools', 'pools_type_index')) {
                $table->index('type');
            }

            if (!Schema::hasIndex('pools', 'pools_parent_id_index')) {
                $table->index('parent_id');
            }

            if (!Schema::hasIndex('pools', 'pools_niveau_index')) {
                $table->index('niveau');
            }
        });
    }

    public function down()
    {
        Schema::table('pools', function (Blueprint $table) {
            $table->dropIndex('pools_type_index');
            $table->dropIndex('pools_parent_id_index');
            $table->dropIndex('pools_niveau_index');

            $table->dropColumn(['numero', 'sous_numero', 'type']);
        });
    }
};
