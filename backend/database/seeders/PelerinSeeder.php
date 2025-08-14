<?php
// database/seeders/PelerinSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelerin;
use App\Models\User;

class PelerinSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('role', 'pelerin')->get();
        
        foreach ($users as $user) {
            Pelerin::create([
                'user_id' => $user->id,
                'prenom' => fake('fr_FR')->firstName(),
                'nom' => fake('fr_FR')->lastName(),
                'date_naissance' => fake()->dateTimeBetween('-70 years', '-18 years'),
                'sexe' => fake()->randomElement(['M', 'F']),
                'nationalite' => fake()->randomElement(['Sénégalaise', 'Malienne', 'Burkinabé', 'Ivoirienne', 'Guinéenne']),
                'ville_origine' => fake()->city(),
                'contact_urgence' => fake()->phoneNumber(),
                'date_arrivee' => now()->subDays(rand(1, 10)),
                'date_depart' => now()->addDays(rand(5, 15)),
                'lieu_hebergement' => fake()->randomElement(['Hotel Salam', 'Daara Touba', 'Chez l\'habitant', 'Auberge Barakah']),
            ]);
        }
    }
}