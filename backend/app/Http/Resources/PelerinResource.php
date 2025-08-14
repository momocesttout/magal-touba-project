<?php
// app/Http/Resources/PelerinResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PelerinResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'numero_pelerin' => $this->numero_pelerin,
            'prenom' => $this->prenom,
            'nom' => $this->nom,
            'nom_complet' => $this->nom_complet,
            'date_naissance' => $this->date_naissance?->format('Y-m-d'),
            'sexe' => $this->sexe,
            'nationalite' => $this->nationalite,
            'ville_origine' => $this->ville_origine,
            'contact_urgence' => $this->contact_urgence,
            'besoins_speciaux' => $this->besoins_speciaux,
            'statut' => $this->statut,
            'date_arrivee' => $this->date_arrivee?->format('Y-m-d'),
            'date_depart' => $this->date_depart?->format('Y-m-d'),
            'lieu_hebergement' => $this->lieu_hebergement,
            'user' => new UserResource($this->whenLoaded('user')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}