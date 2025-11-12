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
        Schema::create('estudiantes', function (Blueprint $table) {
            $table->id();
            $table->string('name');

            $table->unsignedBigInteger('documento_id');
            $table->unsignedBigInteger('genero_id');
            $table->unsignedBigInteger('rh_grupo_id');
            $table->unsignedBigInteger('municipio_id');
            $table->unsignedBigInteger('estrato_id');
            $table->unsignedBigInteger('religione_id');
            $table->unsignedBigInteger('grado_id');
            $table->unsignedBigInteger('discapacidad_id');
            $table->unsignedBigInteger('capacidad_id');
            $table->unsignedBigInteger('etnia_id');
            $table->unsignedBigInteger('subsidio_id');

            $table->foreign('documento_id')->references('id')->on('tipo_documentos')->onDelete('cascade');
            $table->foreign('genero_id')->references('id')->on('generos')->onDelete('cascade');
            $table->foreign('rh_grupo_id')->references('id')->on('rh_grupos')->onDelete('cascade');
            $table->foreign('municipio_id')->references('id')->on('municipios')->onDelete('cascade');
            $table->foreign('estrato_id')->references('id')->on('estratos')->onDelete('cascade');
            $table->foreign('religione_id')->references('id')->on('religiones')->onDelete('cascade');
            $table->foreign('grado_id')->references('id')->on('grados')->onDelete('cascade');
            $table->foreign('discapacidad_id')->references('id')->on('discapacidades')->onDelete('cascade');
            $table->foreign('capacidad_id')->references('id')->on('capacidades')->onDelete('cascade');
            $table->foreign('etnia_id')->references('id')->on('etnias')->onDelete('cascade');
            $table->foreign('subsidio_id')->references('id')->on('subsidios')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estudiantes');
    }
};
