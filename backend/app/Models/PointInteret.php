<?php
// app/Models/PointInteret.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PointInteret extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'type',
        'latitude',
        'longitude',
        'adresse',
        'telephone',
        'horaires_ouverture',
        'services',
        'image_url',
        'images',
        'note_moyenne',
        'nombre_avis',
        'est_accessible_handicap',
        'est_active',
        'ordre_affichage',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'horaires_ouverture' => 'array',
        'services' => 'array',
        'images' => 'array',
        'note_moyenne' => 'integer',
        'nombre_avis' => 'integer',
        'est_accessible_handicap' => 'boolean',
        'est_active' => 'boolean',
        'ordre_affichage' => 'integer',
    ];

    // Scopes
    public function scopeActifs($query)
    {
        return $query->where('est_active', true);
    }

    public function scopeParType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeProches($query, $latitude, $longitude, $rayon = 5)
    {
        // Formule haversine pour calculer la distance
        return $query->selectRaw("*, 
            (6371 * acos(cos(radians(?)) 
            * cos(radians(latitude)) 
            * cos(radians(longitude) - radians(?)) 
            + sin(radians(?)) 
            * sin(radians(latitude)))) AS distance", 
            [$latitude, $longitude, $latitude])
            ->having('distance', '<', $rayon)
            ->orderBy('distance');
    }

    // Accesseurs
    public function getNoteMoyenneFormateeAttribute()
    {
        return number_format($this->note_moyenne, 1);
    }
}