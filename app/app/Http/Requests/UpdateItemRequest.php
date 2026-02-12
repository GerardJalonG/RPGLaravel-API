<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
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
            'type' => 'sometimes|required|string|in:weapon,armor,consumable',
            'slot' => 'nullable|string|in:head,body,weapon',
            'power' => 'sometimes|required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'name.string'   => 'El nombre debe ser texto.',
            'name.max'      => 'El nombre no puede tener más de 255 caracteres.',
            'type.required' => 'El tipo es obligatorio.',
            'type.string'   => 'El tipo debe ser texto.',
            'type.in'       => 'El tipo debe ser: weapon, armor o consumable.',
            'slot.string'   => 'La ranura debe ser texto.',
            'slot.in'       => 'La ranura debe ser: head, body o weapon.',
            'power.required' => 'El poder es obligatorio.',
            'power.integer'  => 'El poder debe ser un número entero.',
            'power.min'      => 'El poder debe ser al menos 1.',
        ];
    }
}
