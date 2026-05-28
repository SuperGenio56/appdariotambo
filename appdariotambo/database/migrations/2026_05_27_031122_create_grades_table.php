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
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            
            // Relaciones y precauciones: onDelete('cascade') asegura que si se
            // borra un estudiante, sus notas se borran solas y no dejen basura en la BD.
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            
            // Usamos decimales debido a la calificación con medios puntos (ej. 50.50)
            // default(0) evita errores de valores nulos si recién se inscribe a la materia.
            $table->decimal('nota_1', 5, 2)->default(0);
            $table->decimal('nota_2', 5, 2)->default(0);
            $table->decimal('nota_final', 5, 2)->default(0);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
