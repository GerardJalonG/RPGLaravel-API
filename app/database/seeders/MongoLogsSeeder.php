<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MongoLog;
use App\Models\User;
use App\Models\Character;
use App\Models\Item;
use App\Models\InventoryMovement;

class MongoLogsSeeder extends Seeder
{
    public function run(): void
    {
        $actor = User::first();

        if (!$actor) {
            return;
        }

        $count = 0;

        foreach (Character::all() as $character) {
            MongoLog::create([
                'action' => 'character_created',
                'user_id' => $actor->id,
                'metadata' => [
                    'characterId' => $character->id,
                ],
                'created_at' => now(),
            ]);
            $count++;
        }

        foreach (Item::all() as $item) {
            MongoLog::create([
                'action' => 'item_created',
                'user_id' => $actor->id,
                'metadata' => [
                    'itemId' => $item->id,
                ],
                'created_at' => now(),
            ]);
            $count++;
        }

        foreach (InventoryMovement::all() as $movement) {
            MongoLog::create([
                'action' => 'inventory_movement_created',
                'user_id' => $actor->id,
                'metadata' => [
                    'itemId' => $movement->item_id ?? null,
                ],
                'created_at' => now(),
            ]);
            $count++;
        }

        while ($count < 40) {
            MongoLog::create([
                'action' => 'inventory_movement_created',
                'user_id' => $actor->id,
                'metadata' => [
                    'note' => 'auto_generated_to_reach_40_logs',
                ],
                'created_at' => now(),
            ]);
            $count++;
        }
    }
}

