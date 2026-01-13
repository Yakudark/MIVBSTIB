<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // Vérifier si la table employees existe, sinon pas d'erreur
        if (!Schema::hasTable('employees')) {
            // Ne rien faire si employees n'existe pas
            return;
        }

        Schema::table('employees', function (Blueprint $table) {
            // Ajouter colonne pool_id si elle n'existe pas
            if (!Schema::hasColumn('employees', 'pool_id')) {
                $table->unsignedBigInteger('pool_id')->nullable()->after('service');
                $table->foreign('pool_id')->references('id')->on('pools')->onDelete('set null');
            }

            // Ajouter des indices si le table existe
            if (!Schema::hasIndex('employees', 'employees_pool_id_index')) {
                $table->index('pool_id');
            }
            if (!Schema::hasIndex('employees', 'employees_pm_id_index')) {
                $table->index('pm_id');
            }
            if (!Schema::hasIndex('employees', 'employees_em_id_index')) {
                $table->index('em_id');
            }
            if (!Schema::hasIndex('employees', 'employees_dm_id_index')) {
                $table->index('dm_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('employees')) {
            return;
        }

        Schema::table('employees', function (Blueprint $table) {
            // Supprimer avec sécurité
            if (Schema::hasColumn('employees', 'pool_id')) {
                try {
                    $table->dropForeignIdFor(\App\Models\Pool::class);
                } catch (\Exception $e) {
                    // Ignore
                }
                $table->dropColumn('pool_id');
            }
        });
    }
};
