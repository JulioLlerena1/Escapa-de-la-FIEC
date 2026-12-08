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
        Schema::create('partidas', function (Blueprint $table) {
            $table->id();
            $table->string('jugador', 50);
            $table->unsignedTinyInteger('nivel_actual')->default(1);
            $table->unsignedTinyInteger('vidas')->default(3);
            $table->unsignedInteger('puntaje')->default(0);
            $table->unsignedInteger('tiempo_segundos')->default(0);
            $table->string('estado', 20)->default('en_curso'); // en_curso, ganada, perdida
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partidas');
    }
};
