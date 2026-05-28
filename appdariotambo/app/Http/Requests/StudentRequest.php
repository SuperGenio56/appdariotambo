<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Habilitamos el paso de datos
    }

    public function rules(): array
    {
        // Esto sirve para que al editar, ignore el CI del propio estudiante y no marque error de "duplicado"
        $studentId = $this->route('student') ? $this->route('student')->id : null;

        return [
            'ci' => 'required|string|unique:students,ci,' . $studentId,
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'foto_perfil' => 'nullable|url',
        ];
    }

    public function messages(): array
    {
        return [
            'ci.required' => 'El Carnet de Identidad es obligatorio.',
            'ci.unique' => 'Este C.I. ya se encuentra registrado en el sistema.',
            'nombres.required' => 'El nombre es obligatorio.',
            'apellidos.required' => 'El apellido es obligatorio.',
        ];
    }
}