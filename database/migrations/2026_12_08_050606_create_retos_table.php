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
        Schema::create('retos', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('nivel'); // 1 a 5
            $table->string('tipo', 30); // completar, predecir, corregir_indice, corregir_if
            $table->string('tema', 50);
            $table->unsignedTinyInteger('dificultad'); // 1 a 3
            $table->text('enunciado');
            $table->text('codigo')->nullable();
            $table->text('respuesta_correcta');
            $table->text('pista')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('retos');
    }
};
