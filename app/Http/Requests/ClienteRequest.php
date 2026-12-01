<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        $clienteId = $this->route('cliente');

        return [
            'user_id' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
                'exists:usuarios,id'
            ],
            'tipo_de_documento' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:30'
            ],
            'numero_documento' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:30',
                Rule::unique('clientes', 'numero_documento')->ignore($clienteId)
            ],
            'nombres' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:150'
            ],
            'apellidos' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:150'
            ],
            'correo' => [
                $isUpdate ? 'sometimes' : 'required',
                'email',
                'max:255',
                Rule::unique('clientes', 'correo')->ignore($clienteId)
            ],
            'telefono' => [
                'nullable',
                'string',
                'max:30'
            ],
            'direccion' => [
                'nullable',
                'string',
                'max:255'
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'El usuario que registra es obligatorio.',
            'user_id.integer' => 'El usuario que registra debe ser un número entero.',
            'user_id.exists' => 'El usuario que registra no existe en el sistema.',

            'tipo_documento.required' => 'El tipo de documento es obligatorio.',
            'tipo_documento.string' => 'El tipo de documento debe ser texto.',
            'tipo_documento.max' => 'El tipo de documento no puede exceder los 30 caracteres.',

            'numero_documento.required' => 'El número de documento es obligatorio.',
            'numero_documento.string' => 'El número de documento debe ser texto.',
            'numero_documento.max' => 'El número de documento no puede exceder los 30 caracteres.',
            'numero_documento.unique' => 'Este número de documento ya se encuentra registrado en el sistema.',

            'nombres.required' => 'Los nombres son obligatorios.',
            'nombres.string' => 'Los nombres deben ser texto.',
            'nombres.max' => 'Los nombres no pueden exceder los 150 caracteres.',

            'apellidos.required' => 'Los apellidos son obligatorios.',
            'apellidos.string' => 'Los apellidos deben ser texto.',
            'apellidos.max' => 'Los apellidos no pueden exceder los 150 caracteres.',

            'correo.required' => 'El correo electrónico es obligatorio.',
            'correo.email' => 'Debe proporcionar un formato de correo electrónico válido.',
            'correo.max' => 'El correo electrónico no puede exceder los 255 caracteres.',
            'correo.unique' => 'Este correo electrónico ya está registrado por otro cliente.',

            'telefono.string' => 'El teléfono debe ser texto.',
            'telefono.max' => 'El teléfono no puede exceder los 30 caracteres.',

            'direccion.string' => 'La dirección debe ser texto.',
            'direccion.max' => 'La dirección no puede exceder los 255 caracteres.'
        ];
    }
}
