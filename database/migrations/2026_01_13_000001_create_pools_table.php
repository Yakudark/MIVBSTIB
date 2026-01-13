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
        Schema::create('pools', function (Blueprint $table) {
            $table->id();
            $table->string('nom'); // ex: Delta 1-2, Delta 1, Delta
            $table->string('slug', 100)->unique(); // Limiter à 100 caractères
            $table->text('description')->nullable();
            $table->unsignedBigInteger('parent_id')->nullable(); // Parent pool
            $table->unsignedBigInteger('responsable_id')->nullable(); // Responsable du pool
            $table->integer('niveau')->default(0); // 0=All, 1=service, 2=sous-service, 3=section
            $table->timestamps();
            $table->softDeletes();

            // Clés étrangères
            $table->foreign('parent_id')->references('id')->on('pools')->onDelete('set null');
            $table->foreign('responsable_id')->references('id')->on('employees')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pools');
    }
};
