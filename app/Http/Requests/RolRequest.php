<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RolRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $rolId = $this->route('rol') ?? $this->route('id');

        return [
            'name' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:50',
                Rule::unique('rol', 'name')->ignore($rolId, 'id_rol'),
            ],

            'description' => [
                'nullable',
                'string',
                'max:225',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del rol es obligatorio.',
            'name.string' => 'El nombre del rol debe ser texto.',
            'name.max' => 'El nombre del rol no puede exceder los 50 caracteres.',
            'name.unique' => 'Este nombre de rol ya está registrado.',

            'description.string' => 'La descripción debe ser texto.',
            'description.max' => 'La descripción no puede exceder los 225 caracteres.',
        ];
    }
}
