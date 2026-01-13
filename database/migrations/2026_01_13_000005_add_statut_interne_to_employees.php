<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ajouter le statut interne (salarié, PM, EM, DM) à la table employees
     */
    public function up()
    {
        Schema::table('employees', function (Blueprint $table) {
            if (!Schema::hasColumn('employees', 'statut_interne')) {
                $table->enum('statut_interne', ['salarié', 'PM', 'EM', 'DM'])->default('salarié')->after('pool_id');
            }
        });
    }

    public function down()
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('statut_interne');
        });
    }
};
