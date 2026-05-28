<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Ignorar la sigla actual si estamos editando
        $subjectId = $this->route('subject') ? $this->route('subject')->id : null;

        return [
            'sigla' => 'required|string|max:10|unique:subjects,sigla,' . $subjectId,
            'nombre' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'sigla.required' => 'La sigla de la materia es obligatoria.',
            'sigla.unique' => 'Esta sigla ya está registrada en otra materia.',
            'nombre.required' => 'El nombre de la materia es obligatorio.',
        ];
    }
}