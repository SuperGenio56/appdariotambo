<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = ['sigla', 'nombre'];

    /**
     * Relación: Una materia tiene muchas calificaciones (One to Many)
     */
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
}