<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Character;
use App\Models\Item;

class InventoryMovementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $characters = Character::all();
        $items = Item::all();
        $equipadoCompletamente = $characters[0];
        $equipadoLoot = $characters[1];
        $equipadoVacio = $characters[2];
        $weapon = $items->firstWhere('slot', 'weapon');
        $head = $items->firstWhere('slot', 'head');
        $body = $items->firstWhere('slot', 'body');

        $equipadoCompletamente->inventoryMovements()->create([
            'item_id' => $weapon->id,
            'type' => 'LOOT',
        ]);
        $equipadoCompletamente->inventoryMovements()->create([
            'item_id' => $weapon->id,
            'type' => 'EQUIP',
        ]);
        $equipadoCompletamente->inventoryMovements()->create([
            'item_id' => $head->id,
            'type' => 'LOOT',
        ]);
        $equipadoCompletamente->inventoryMovements()->create([
            'item_id' => $head->id,
            'type' => 'EQUIP',
        ]);

        $equipadoCompletamente->inventoryMovements()->create([
            'item_id' => $body->id,
            'type' => 'LOOT',
        ]);
        $equipadoCompletamente->inventoryMovements()->create([
            'item_id' => $body->id,
            'type' => 'EQUIP',
        ]);

        $itemLooteado = $items->random();
        $equipadoLoot->inventoryMovements()->create([
            'item_id' => $itemLooteado->id,
            'type' => 'LOOT',
        ]);

        $itemCharacterVacio = $items->random();
        $equipadoVacio->inventoryMovements()->create([
            'item_id' => $itemCharacterVacio->id, 'type' => 'LOOT'
        ]);
        $equipadoVacio->inventoryMovements()->create([
            'item_id' => $itemCharacterVacio->id, 'type' => 'DROP'
        ]);

        $allCharacters = collect([
            $characters[0], $characters[1], $characters[3],
            $characters[4], $characters[5],
        ]);

        for ($i = 0; $i < 25; $i++) {
            $randomCharacter = $allCharacters->random();
            $randomItem = $items->random();
            $randomCharacter->inventoryMovements()->create([
                'item_id' => $randomItem->id,
                'type' => 'LOOT',
            ]);
        }

        for ($i = 0; $i < 7; $i++) {
            $randomCharacter = $allCharacters->random();
            $randomItem = $items->random();
            $randomCharacter->inventoryMovements()->create([
                'item_id' => $randomItem->id,
                'type' => 'EQUIP',
            ]);
        }

        for ($i = 0; $i < 10; $i++) {
            $randomCharacter = $allCharacters->random();
            $randomItem = $items->random();
            $randomCharacter->inventoryMovements()->create([
                'item_id' => $randomItem->id,
                'type' => 'UNEQUIP',
            ]);
        }

        for ($i = 0; $i < 9; $i++) {
            $randomCharacter = $allCharacters->random();
            $randomItem = $items->random();
            $randomCharacter->inventoryMovements()->create([
                'item_id' => $randomItem->id,
                'type' => 'DROP',
            ]);
        }
    }
}
