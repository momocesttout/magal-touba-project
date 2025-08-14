<?php
// app/Http/Resources/HoraireResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HoraireResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'titre' => $this->titre,
            'description' => $this->description,
            'type' => $this->type,
            'date' => $this->date->format('Y-m-d'),
            'heure_debut' => $this->heure_debut,
            'heure_fin' => $this->heure_fin,
            'lieu' => $this->lieu,
            'details' => $this->details,
            'priorite' => $this->priorite,
            'obligatoire' => $this->obligatoire,
            'est_active' => $this->est_active,
            'destinataires' => $this->destinataires,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}