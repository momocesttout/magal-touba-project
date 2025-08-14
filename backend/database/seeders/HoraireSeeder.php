<?php
// database/seeders/HoraireSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Horaire;

class HoraireSeeder extends Seeder
{
    public function run(): void
    {
        $horaires = [
            [
                'titre' => 'Prière de Fajr',
                'description' => 'Prière de l\'aube à la Grande Mosquée',
                'type' => 'priere',
                'date' => now()->addDay(),
                'heure_debut' => '05:30',
                'heure_fin' => '06:00',
                'lieu' => 'Grande Mosquée de Touba',
                'priorite' => 'haute',
                'obligatoire' => true,
            ],
            [
                'titre' => 'Visite du Mausolée',
                'description' => 'Visite guidée du mausolée de Cheikh Ahmadou Bamba',
                'type' => 'visite',
                'date' => now()->addDay(),
                'heure_debut' => '09:00',
                'heure_fin' => '11:00',
                'lieu' => 'Mausolée Cheikh Ahmadou Bamba',
                'details' => 'Visite guidée en français et wolof',
                'priorite' => 'normale',
            ],
            [
                'titre' => 'Conférence sur l\'histoire du Mouridisme',
                'description' => 'Conférence historique animée par des érudits',
                'type' => 'conference',
                'date' => now()->addDays(2),
                'heure_debut' => '15:00',
                'heure_fin' => '17:00',
                'lieu' => 'Centre Culturel de Touba',
                'priorite' => 'normale',
            ],
        ];

        foreach ($horaires as $horaire) {
            Horaire::create($horaire);
        }
    }
}