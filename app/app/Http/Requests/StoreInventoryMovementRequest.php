<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInventoryMovementRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'character_id' => 'required|integer|exists:characters,id',
            'item_id' => 'required|integer|exists:items,id',
            'type' => 'required|string|in:LOOT,EQUIP,UNEQUIP,DROP',
        ];
    }


    public function messages(): array
    {
        return [
            'character_id.required' => 'El personaje es obligatorio.',
            'character_id.integer' => 'El personaje debe ser un número entero.',
            'character_id.exists' => 'El personaje indicado no existe.',
            'item_id.required' => 'El ítem es obligatorio.',
            'item_id.integer' => 'El ítem debe ser un número entero.',
            'item_id.exists' => 'El ítem indicado no existe.',
            'type.required' => 'El tipo de movimiento es obligatorio.',
            'type.string' => 'El tipo de movimiento debe ser texto.',
            'type.in' => 'El tipo debe ser: LOOT, EQUIP, UNEQUIP o DROP.',
        ];
    }
}
