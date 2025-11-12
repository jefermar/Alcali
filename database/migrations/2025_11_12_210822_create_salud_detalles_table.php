<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('salud_detalles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
             $table->unsignedBigInteger('eps_id');
            $table->unsignedBigInteger('regimen_id');
            $table->unsignedBigInteger('estudiante_id');

            $table->foreign('eps_id')->references('id')->on('eps')->onDelete('cascade');
            $table->foreign('regimen_id')->references('id')->on('regimenes')->onDelete('cascade');
            $table->foreign('estudiante_id')->references('id')->on('estudiantes')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salud_detalles');
    }
};
