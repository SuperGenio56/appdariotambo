<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class GradeRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado a hacer esta petición.
     */
    public function authorize(): bool
    {
        return true; // Cambiamos a true para que deje pasar los datos
    }

    /**
     * Reglas de validación estrictas para las calificaciones.
     */
    public function rules(): array
    {
        return [
            // El ID debe existir obligatoriamente en sus respectivas tablas
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            // Las notas deben ser números entre 0 y 100
            'nota_1' => 'required|numeric|min:0|max:100',
            'nota_2' => 'required|numeric|min:0|max:100',
        ];
    }

    /**
     * Mensajes por si falla la validación
     */
    public function messages(): array
    {
        return [
            'nota_1.max' => 'La Nota 1 no puede ser mayor a 100.',
            'nota_2.max' => 'La Nota 2 no puede ser mayor a 100.',
            'student_id.required' => 'Debes seleccionar un estudiante.',
        ];
    }
}