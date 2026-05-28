<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    // Protegemos la tabla definiendo qué campos se pueden guardar
    protected $fillable = ['ci', 'nombres', 'apellidos', 'foto_perfil'];

    /**
     * Relación: Un estudiante tiene muchas calificaciones (One to Many)
     */
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
}