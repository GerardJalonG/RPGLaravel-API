<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInventoryMovementRequest;
use App\Models\Character;
use App\Models\InventoryMovement;
use App\Models\MongoLog;

class InventoryMovementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function store(StoreInventoryMovementRequest $request)
    {
        $data = $request->validated();

        $character = Character::findOrFail($data['character_id']);
        $this->authorize('update', $character);

        $movement = InventoryMovement::create([
            'character_id' => $data['character_id'],
            'item_id' => $data['item_id'],
            'type' => $data['type'],
            'executed_at' => now(),
        ]);

        MongoLog::create([
            'action' => 'inventory_movement_created',
            'user_id' => $request->user()->id,
            'metadata' => [
                'characterId' => $movement->character_id,
                'itemId' => $movement->item_id,
                'type' => $movement->type,
            ],
            'created_at' => now(),
        ]);

        return response()->json($movement, 201);
    }

    public function equipment(Character $character)
    {
        $this->authorize('view', $character);

        $equipped = [
            'head' => null, 'body' => null, 'weapon' => null,
        ];

        $movements = $character->inventoryMovements()->with('item')
            ->orderBy('executed_at')->get();

        foreach ($movements as $movement) {
            $item = $movement->item;

            if (!$item || !$item->slot) {
                continue;
            }

            $slot = $item->slot;

            if ($movement->type === 'EQUIP') {
                $equipped[$slot] = $item->id;
            }
            if ($movement->type === 'UNEQUIP') {
                $equipped[$slot] = null;
            }
        }

        return response()->json($equipped);
    }

    public function inventory(Character $character)
    {
        $this->authorize('view', $character);

        $movements = $character->inventoryMovements()
            ->orderBy('executed_at')->get();

        $items = $movements->pluck('item')->unique('id')->filter()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'type' => $item->type,
                    'slot' => $item->slot,
                    'power' => $item->power,
                ];
            });

        return response()->json([
            'character_id' => $character->id,
            'items' => $items,
        ]);
    }
}
