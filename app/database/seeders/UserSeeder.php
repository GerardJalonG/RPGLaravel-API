<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Lluis',
            'email' => 'lluisPerez@gmail.com',
            'password' => '12345',
            'role' => 'admin',
        ]);


        User::factory()->create([
            'name' => 'Dean',
            'email' => 'deanMartin@gmail.com',
            'password' => '12345',
            'role' => 'player',
        ]);


        User::factory()->count(3)->create();
    }
}
