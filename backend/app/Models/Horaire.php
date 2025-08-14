<?php
// app/Models/Horaire.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Horaire extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'type',
        'date',
        'heure_debut',
        'heure_fin',
        'lieu',
        'details',
        'priorite',
        'obligatoire',
        'est_active',
        'destinataires',
    ];

    protected $casts = [
        'date' => 'date',
        'heure_debut' => 'datetime:H:i',
        'heure_fin' => 'datetime:H:i',
        'obligatoire' => 'boolean',
        'est_active' => 'boolean',
        'destinataires' => 'array',
    ];

    // Scopes
    public function scopeActives($query)
    {
        return $query->where('est_active', true);
    }

    public function scopeAujourdhui($query)
    {
        return $query->whereDate('date', today());
    }

    public function scopeProchains($query, $jours = 7)
    {
        return $query->where('date', '>=', today())
                     ->where('date', '<=', today()->addDays($jours));
    }

    public function scopeParType($query, $type)
    {
        return $query->where('type', $type);
    }
}