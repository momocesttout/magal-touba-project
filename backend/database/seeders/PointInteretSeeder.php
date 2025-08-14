<?php
// database/seeders/PointInteretSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PointInteret;

class PointInteretSeeder extends Seeder
{
    public function run(): void
    {
        $points = [
            [
                'nom' => 'Grande Mosquée de Touba',
                'description' => 'La plus grande mosquée du Sénégal, lieu de pèlerinage principal',
                'type' => 'mosquee',
                'latitude' => 14.8833,
                'longitude' => -15.8833,
                'adresse' => 'Centre ville, Touba',
                'services' => ['Prière', 'Ablutions', 'Guide touristique'],
                'est_accessible_handicap' => true,
                'ordre_affichage' => 1,
            ],
            [
                'nom' => 'Mausolée de Cheikh Ahmadou Bamba',
                'description' => 'Lieu de repos du fondateur du mouridisme',
                'type' => 'mausolee',
                'latitude' => 14.8830,
                'longitude' => -15.8830,
                'adresse' => 'À côté de la Grande Mosquée',
                'services' => ['Visite guidée', 'Recueillement'],
                'ordre_affichage' => 2,
            ],
            [
                'nom' => 'Hôtel Salam Touba',
                'description' => 'Hôtel moderne avec restaurant halal',
                'type' => 'hotel',
                'latitude' => 14.8840,
                'longitude' => -15.8840,
                'adresse' => 'Avenue Cheikh Ahmadou Bamba, Touba',
                'telephone' => '+221338651234',
                'services' => ['Hébergement', 'Restaurant', 'Wi-Fi', 'Climatisation'],
                'horaires_ouverture' => [
                    'lundi' => '00:00-23:59',
                    'mardi' => '00:00-23:59',
                    'mercredi' => '00:00-23:59',
                    'jeudi' => '00:00-23:59',
                    'vendredi' => '00:00-23:59',
                    'samedi' => '00:00-23:59',
                    'dimanche' => '00:00-23:59'
                ],
                'note_moyenne' => 4,
                'nombre_avis' => 45,
                'ordre_affichage' => 3,
            ],
            [
                'nom' => 'Centre de Santé de Touba',
                'description' => 'Centre médical pour les urgences et soins',
                'type' => 'hopital',
                'latitude' => 14.8820,
                'longitude' => -15.8850,
                'adresse' => 'Quartier Médina, Touba',
                'telephone' => '+221338652345',
                'services' => ['Urgences', 'Consultation', 'Pharmacie'],
                'horaires_ouverture' => [
                    'lundi' => '08:00-18:00',
                    'mardi' => '08:00-18:00',
                    'mercredi' => '08:00-18:00',
                    'jeudi' => '08:00-18:00',
                    'vendredi' => '08:00-18:00',
                    'samedi' => '08:00-12:00',
                    'dimanche' => 'Fermé'
                ],
                'est_accessible_handicap' => true,
                'ordre_affichage' => 4,
            ],
            [
                'nom' => 'Gare Routière de Touba',
                'description' => 'Principal point de transport pour Dakar et autres villes',
                'type' => 'transport',
                'latitude' => 14.8810,
                'longitude' => -15.8860,
                'adresse' => 'Route de Dakar, Touba',
                'services' => ['Bus', 'Taxi collectif', 'Consigne bagages'],
                'horaires_ouverture' => [
                    'lundi' => '05:00-22:00',
                    'mardi' => '05:00-22:00',
                    'mercredi' => '05:00-22:00',
                    'jeudi' => '05:00-22:00',
                    'vendredi' => '05:00-22:00',
                    'samedi' => '05:00-22:00',
                    'dimanche' => '05:00-22:00'
                ],
                'ordre_affichage' => 5,
            ],
        ];

        foreach ($points as $point) {
            PointInteret::create($point);
        }
    }
}