<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Chef;

class ChefTestSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate([
            'email' => 'admin@gmail.com',
        ],[
            'name' => 'Admin User',
            'password' => Hash::make('password123'),
            'is_admin' => true,
        ]);

        $user = User::firstOrCreate([
            'email' => 'chef1@example.com',
        ],[
            'name' => 'Test Chef',
            'password' => Hash::make('password'),
            'is_admin' => false,
        ]);

        Chef::updateOrCreate([
            'user_id' => $user->id,
        ],[
            'name' => 'Test Chef',
            'restaurant_name' => 'Test Kitchen',
            'location' => 'Port Harcourt',
            'phone' => '08000000000',
            'specialty' => 'Nigerian Cuisine',
            'years_experience' => 5,
            'bio' => 'Experienced chef for small events.',
            'is_approved' => false,
        ]);
    }
}
