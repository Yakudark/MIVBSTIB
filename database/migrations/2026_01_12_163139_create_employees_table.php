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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->string('matricule')->unique();
            $table->string('service');
            $table->string('role'); // salarié, PM, EM, DM
            $table->string('langue')->default('FR'); // FR ou NL
            $table->unsignedBigInteger('pm_id')->nullable();
            $table->unsignedBigInteger('em_id')->nullable();
            $table->unsignedBigInteger('dm_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
