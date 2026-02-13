<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Character;

class CharacterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $players = User::query()->where('role', 'player')->get();

        foreach ($players as $player) {
            Character::factory()->count(2)->create([
                'user_id' => $player->id,
            ]);
        }
    }
}
