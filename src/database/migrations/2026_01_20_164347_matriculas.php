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
        //
Schema::create('alumnos', function (Blueprint $table) {
            $table->id();
            $table->string('dni')->unique();
            $table->string('nombre');
            $table->string('email')->unique();
            $table->timestamps();   
    }
);  

Schema::create('matriculas', function (Blueprint $table) { 
    $table->id(); 
     $table->unsignedBigInteger('alumno_id'); 
     $table->foreign('alumno_id')->references('id')->on('alumnos')->onDelete('cascade'); 
     $table->string('curso'); $table->date('fecha_matricula'); 
     $table->timestamps();
    }
);
    }

  

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::dropIfExists('alumnos');
        Schema::dropIfExists('matriculas');
        
    }
};
