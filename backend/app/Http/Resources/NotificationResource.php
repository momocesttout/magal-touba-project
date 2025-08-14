<?php
// app/Http/Resources/NotificationResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'titre' => $this->titre,
            'contenu' => $this->contenu,
            'type' => $this->type,
            'priorite' => $this->priorite,
            'destinataires' => $this->destinataires,
            'date_envoi' => $this->date_envoi?->format('Y-m-d H:i:s'),
            'date_expiration' => $this->date_expiration?->format('Y-m-d H:i:s'),
            'est_lue' => $this->est_lue,
            'envoyer_push' => $this->envoyer_push,
            'envoyer_email' => $this->envoyer_email,
            'afficher_popup' => $this->afficher_popup,
            'metadata' => $this->metadata,
            'expediteur' => new UserResource($this->whenLoaded('expediteur')),
            'statut' => $this->statut,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}