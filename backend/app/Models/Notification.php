<?php
// app/Models/Notification.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'contenu',
        'type',
        'priorite',
        'destinataires',
        'date_envoi',
        'date_expiration',
        'est_lue',
        'envoyer_push',
        'envoyer_email',
        'afficher_popup',
        'metadata',
        'expediteur_id',
        'statut',
    ];

    protected $casts = [
        'destinataires' => 'array',
        'date_envoi' => 'datetime',
        'date_expiration' => 'datetime',
        'est_lue' => 'boolean',
        'envoyer_push' => 'boolean',
        'envoyer_email' => 'boolean',
        'afficher_popup' => 'boolean',
        'metadata' => 'array',
    ];

    // Relations
    public function expediteur()
    {
        return $this->belongsTo(User::class, 'expediteur_id');
    }

    // Scopes
    public function scopeNonLues($query)
    {
        return $query->where('est_lue', false);
    }

    public function scopeEnvoyees($query)
    {
        return $query->where('statut', 'envoyee');
    }

    public function scopeActives($query)
    {
        return $query->where(function ($query) {
            $query->whereNull('date_expiration')
                  ->orWhere('date_expiration', '>', now());
        });
    }

    public function scopeParType($query, $type)
    {
        return $query->where('type', $type);
    }
}