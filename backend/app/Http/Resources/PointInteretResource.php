<?php
// app/Http/Resources/PointInteretResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PointInteretResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'description' => $this->description,
            'type' => $this->type,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'adresse' => $this->adresse,
            'telephone' => $this->telephone,
            'horaires_ouverture' => $this->horaires_ouverture,
            'services' => $this->services,
            'image_url' => $this->image_url,
            'images' => $this->images,
            'note_moyenne' => $this->note_moyenne,
            'note_moyenne_formatee' => $this->note_moyenne_formatee,
            'nombre_avis' => $this->nombre_avis,
            'est_accessible_handicap' => $this->est_accessible_handicap,
            'est_active' => $this->est_active,
            'distance' => $this->when(isset($this->distance), round($this->distance ?? 0, 2)),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}