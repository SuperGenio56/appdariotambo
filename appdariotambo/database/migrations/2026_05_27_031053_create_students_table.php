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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            // El CI debe ser único para evitar estudiantes duplicados
            $table->string('ci')->unique(); 
            $table->string('nombres');
            $table->string('apellidos');
            // nullable() precaución por si se olvida subir una foto al registrar
            $table->string('foto_perfil')->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
