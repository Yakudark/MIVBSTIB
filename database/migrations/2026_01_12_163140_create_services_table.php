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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('nom'); // ex : Marly 1-3
            $table->string('entite'); // Marly, Haren, etc.
            $table->unsignedBigInteger('pm_id')->nullable();
            $table->unsignedBigInteger('em_id')->nullable();
            $table->unsignedBigInteger('dm_id')->nullable();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
