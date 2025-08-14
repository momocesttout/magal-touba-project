<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        if (!User::where('email', 'admin@magaltouba.com')->exists()) {
            User::create([
                'name' => 'Administrateur',
                'email' => 'admin@magaltouba.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+221771234567',
                'is_active' => 1,
            ]);
        }
    }
}