<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 
        'subject_id', 
        'nota_1', 
        'nota_2', 
        'nota_final'
    ];

    /**
     * Relación: Una calificación pertenece a un estudiante (Belongs To)
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Relación: Una calificación pertenece a una materia (Belongs To)
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}