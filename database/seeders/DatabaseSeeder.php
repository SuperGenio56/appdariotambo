<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Student;
use App\Models\Subject;
use App\Models\Grade;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear 3 materias base para el sistema
        $subjects = [
            Subject::create(['sigla' => 'INF310', 'nombre' => 'Programación III']),
            Subject::create(['sigla' => 'INF320', 'nombre' => 'Web II']),
            Subject::create(['sigla' => 'INF330', 'nombre' => 'Móvil I']),
            Subject::create(['sigla' => 'OS100', 'nombre' => 'Sistemas Operativos']),
        ];

        // 2. Generar 10 estudiantes automáticamente
        $students = Student::factory(10)->create();

        // 3. Asignarle una calificación aleatoria a cada estudiante
        foreach ($students as $student) {
            // Generamos notas entre 10 y 100
            $nota1 = fake()->randomFloat(2, 10, 100);
            $nota2 = fake()->randomFloat(2, 10, 100);
            
            // Calculamos el promedio
            $notaFinal = ($nota1 + $nota2) / 2;

            Grade::create([
                'student_id' => $student->id,
                // Asignamos una materia al azar del arreglo que se creó arriba
                'subject_id' => $subjects[array_rand($subjects)]->id,
                'nota_1' => $nota1,
                'nota_2' => $nota2,
                'nota_final' => $notaFinal,
            ]);
        }
    }
}
