<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    public function definition(): array
    {
        // Guardamos el nombre para poder enviarlo a la API de la foto
        $nombre = fake()->firstName();
        $apellido = fake()->lastName();

        return [
            'ci' => fake()->unique()->numerify('########'),
            'nombres' => $nombre,
            'apellidos' => $apellido,
            // Genera una imagen con las iniciales del nombre (¡Cumplimos el requisito visual!)
            'foto_perfil' => 'https://ui-avatars.com/api/?name=' . urlencode($nombre . ' ' . $apellido) . '&background=random&color=fff',
        ];
    }
}