<?php

namespace Database\Seeders;

use App\Models\Food;
use App\Models\Postprices;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostpricesSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first() ?? User::factory()->create();

        $foods = Food::all();

        foreach ($foods as $food) {
            // Create 5-7 posts per food over past 7 days
            for ($i = 0; $i < rand(5, 7); $i++) {
                Postprices::create([
                    'food_id' => $food->id,
                    'user_id' => $user->id,
                    'price' => $food->price + rand(-500, 1000),
                    'description' => "Market update: {$food->name} in " . ($food->market ?? 'Lagos'),
                    'created_at' => now()->subDays(7 - $i),
                    'updated_at' => now()->subDays(7 - $i),
                ]);
            }
        }
    }
}
