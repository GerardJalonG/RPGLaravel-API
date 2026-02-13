<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'  => fake()->unique()->words(2, true),
            'type'  => fake()->randomElement(['weapon', 'armor', 'consumable']),
            'slot'  => null,
            'power' => fake()->numberBetween(1, 100),
        ];
    }
}
