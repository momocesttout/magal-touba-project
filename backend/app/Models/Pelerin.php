<?php
// app/Models/Pelerin.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelerin extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'numero_pelerin',
        'prenom',
        'nom',
        'date_naissance',
        'sexe',
        'nationalite',
        'ville_origine',
        'contact_urgence',
        'besoins_speciaux',
        'statut',
        'date_arrivee',
        'date_depart',
        'lieu_hebergement',
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'date_arrivee' => 'date',
        'date_depart' => 'date',
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accesseurs
    public function getNomCompletAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }

    // Méthodes utilitaires
    public function isActif()
    {
        return $this->statut === 'actif';
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($pelerin) {
            if (empty($pelerin->numero_pelerin)) {
                $pelerin->numero_pelerin = 'P' . str_pad(Pelerin::count() + 1, 6, '0', STR_PAD_LEFT);
            }
        });
    }
}