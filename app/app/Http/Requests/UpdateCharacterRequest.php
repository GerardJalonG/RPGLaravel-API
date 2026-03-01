<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCharacterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $character = $this->route('character');
        return $this->user() && $this->user()->can('update', $character);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'level' => 'sometimes|required|integer|min:1',
            'user_id' => ['prohibited'],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'El campo nombre es obligatorio.',
            'name.string' => 'El nombre debe ser una cadena de texto.',
            'name.max' => 'El nombre no puede tener más de 255 caracteres.',
            'level.required' => 'El campo nivel es obligatorio.',
            'level.integer' => 'El nivel debe ser un número entero.',
            'level.min' => 'El nivel debe ser como mínimo 1.',
            'user_id.prohibited' => 'You may not set user_id manually.',
        ];
    }
}
