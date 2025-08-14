<?php
// app/Http/Controllers/Api/HoraireController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\HoraireResource;
use App\Models\Horaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HoraireController extends Controller
{
    public function index(Request $request)
    {
        $query = Horaire::actives();

        // Filtres
        if ($request->has('type')) {
            $query->parType($request->type);
        }

        if ($request->has('date')) {
            $query->whereDate('date', $request->date);
        }

        if ($request->has('date_debut') && $request->has('date_fin')) {
            $query->whereBetween('date', [$request->date_debut, $request->date_fin]);
        }

        if ($request->has('priorite')) {
            $query->where('priorite', $request->priorite);
        }

        // Par défaut, afficher les prochains événements
        if (!$request->has('date') && !$request->has('date_debut')) {
            $query->prochains($request->get('jours', 7));
        }

        // Tri
        $query->orderBy('date', 'asc')
              ->orderBy('heure_debut', 'asc');

        $horaires = $query->paginate($request->get('per_page', 20));

        return HoraireResource::collection($horaires);
    }

    public function store(Request $request)
    {
        // Seuls les admins et guides peuvent créer des horaires
        if (!Auth::user()->isAdmin() && !Auth::user()->isGuide()) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:priere,ceremonie,conference,visite,transport,repas,autre',
            'date' => 'required|date',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'nullable|date_format:H:i|after:heure_debut',
            'lieu' => 'required|string|max:255',
            'details' => 'nullable|string',
            'priorite' => 'required|in:basse,normale,haute,urgente',
            'obligatoire' => 'boolean',
            'destinataires' => 'nullable|array',
        ]);

        $horaire = Horaire::create($validated);

        return new HoraireResource($horaire);
    }

    public function show(Horaire $horaire)
    {
        if (!$horaire->est_active) {
            return response()->json(['message' => 'Horaire non disponible'], 404);
        }

        return new HoraireResource($horaire);
    }

    public function update(Request $request, Horaire $horaire)
    {
        // Seuls les admins et guides peuvent modifier les horaires
        if (!Auth::user()->isAdmin() && !Auth::user()->isGuide()) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $validated = $request->validate([
            'titre' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'sometimes|required|in:priere,ceremonie,conference,visite,transport,repas,autre',
            'date' => 'sometimes|required|date',
            'heure_debut' => 'sometimes|required|date_format:H:i',
            'heure_fin' => 'nullable|date_format:H:i|after:heure_debut',
            'lieu' => 'sometimes|required|string|max:255',
            'details' => 'nullable|string',
            'priorite' => 'sometimes|required|in:basse,normale,haute,urgente',
            'obligatoire' => 'boolean',
            'est_active' => 'boolean',
            'destinataires' => 'nullable|array',
        ]);

        $horaire->update($validated);

        return new HoraireResource($horaire);
    }

    public function destroy(Horaire $horaire)
    {
        // Seuls les admins peuvent supprimer
        if (!Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $horaire->delete();

        return response()->json([
            'message' => 'Horaire supprimé avec succès'
        ]);
    }

    public function aujourd_hui()
    {
        $horaires = Horaire::actives()
            ->aujourdhui()
            ->orderBy('heure_debut')
            ->get();

        return HoraireResource::collection($horaires);
    }

    public function par_type($type)
    {
        $horaires = Horaire::actives()
            ->parType($type)
            ->prochains()
            ->orderBy('date')
            ->orderBy('heure_debut')
            ->get();

        return HoraireResource::collection($horaires);
    }
}