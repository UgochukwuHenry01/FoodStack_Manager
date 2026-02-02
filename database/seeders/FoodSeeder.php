<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Food;

class FoodSeeder extends Seeder
{
    public function run(): void
    {
        $foods = [
            "Rice", "Beans", "Yam", "Garri", "Spaghetti",
            "Indomie", "Chicken", "Beef", "Tomato", "Pepper",
            "Onion", "Plantain", "Fish", "Eggs", "Milk",
            "Bread", "Oil", "Salt", "Sugar", "Corn",
            "Wheat", "Semovita", "Oats", "Banana", "Orange",
            "Apple", "Carrot", "Cabbage", "Cucumber", "Groundnut"
        ];

        foreach ($foods as $food) {
            Food::create([
                'name' => $food,
                'image' => "https://source.unsplash.com/600x400/?{$food},food",
                'price' => rand(200, 3000)
            ]);
        }
    }
}
