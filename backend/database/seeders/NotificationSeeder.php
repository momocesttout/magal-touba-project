<?php
// database/seeders/NotificationSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Notification;
use App\Models\User;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        
        $notifications = [
            [
                'titre' => 'Bienvenue au Grand Magal 2025',
                'contenu' => 'Nous vous souhaitons la bienvenue pour le Grand Magal de Touba 2025. Que ce pèlerinage soit source de bénédictions.',
                'type' => 'annonce',
                'priorite' => 'haute',
                'destinataires' => null, // Notification globale
                'date_envoi' => now(),
                'expediteur_id' => $admin->id,
                'statut' => 'envoyee',
                'envoyer_push' => true,
            ],
            [
                'titre' => 'Horaires des prières modifiés',
                'contenu' => 'En raison de l\'affluence, les horaires des prières sont légèrement modifiés. Consultez l\'onglet Horaires pour plus de détails.',
                'type' => 'info',
                'priorite' => 'normale',
                'destinataires' => null,
                'date_envoi' => now()->subHours(2),
                'expediteur_id' => $admin->id,
                'statut' => 'envoyee',
                'envoyer_push' => true,
            ],
            [
                'titre' => 'Mesures sanitaires importantes',
                'contenu' => 'Veuillez respecter les gestes barrières et porter un masque dans les lieux bondés.',
                'type' => 'alerte',
                'priorite' => 'haute',
                'destinataires' => null,
                'date_envoi' => now()->subDay(),
                'date_expiration' => now()->addWeek(),
                'expediteur_id' => $admin->id,
                'statut' => 'envoyee',
                'envoyer_push' => true,
                'afficher_popup' => true,
            ],
        ];

        foreach ($notifications as $notification) {
            Notification::create($notification);
        }
    }
}   