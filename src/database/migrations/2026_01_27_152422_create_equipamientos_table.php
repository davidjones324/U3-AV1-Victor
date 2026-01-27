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
        Schema::create('equipamientos', function (Blueprint $table) {
    $table->id();
    $table->foreignId('tipo_equipamiento_id')->constrained('tipos_equipamiento')->onDelete('cascade');
    $table->foreignId('aula_id')->constrained('aulas')->onDelete('cascade');
    $table->string('marca');
    $table->string('modelo');
    $table->string('numero_serie')->unique();
    $table->date('fecha_instalacion')->nullable();
    $table->string('estado')->default('operativo');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipamientos');
    }
};
