<?php
// app/Http/Controllers/Api/PointInteretController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PointInteretResource;
use App\Models\PointInteret;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PointInteretController extends Controller
{
    public function index(Request $request)
    {
        $query = PointInteret::actifs();

        // Filtres
        if ($request->has('type')) {
            $query->parType($request->type);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhere('adresse', 'LIKE', "%{$search}%");
            });
        }

        // Recherche par proximité
        if ($request->has('latitude') && $request->has('longitude')) {
            $rayon = $request->get('rayon', 5); // 5km par défaut
            $query->proches(
                $request->latitude,
                $request->longitude,
                $rayon
            );
        } else {
            // Tri par ordre d'affichage si pas de recherche géographique
            $query->orderBy('ordre_affichage', 'asc')
                  ->orderBy('nom', 'asc');
        }

        $points = $query->paginate($request->get('per_page', 20));

        return PointInteretResource::collection($points);
    }

    public function store(Request $request)
    {
        // Seuls les admins peuvent créer des points d'intérêt
        if (!Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:mosquee,mausolee,ecole,hotel,restaurant,hopital,transport,commerce,historique,autre',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'adresse' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:50',
            'horaires_ouverture' => 'nullable|array',
            'services' => 'nullable|array',
            'image_url' => 'nullable|url',
            'images' => 'nullable|array',
            'est_accessible_handicap' => 'boolean',
            'ordre_affichage' => 'integer|min:0',
        ]);

        $point = PointInteret::create($validated);

        return new PointInteretResource($point);
    }

    public function show(PointInteret $pointInteret)
    {
        if (!$pointInteret->est_active) {
            return response()->json(['message' => 'Point d\'intérêt non disponible'], 404);
        }

        return new PointInteretResource($pointInteret);
    }

    public function update(Request $request, PointInteret $pointInteret)
    {
        // Seuls les admins peuvent modifier
        if (!Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $validated = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'type' => 'sometimes|required|in:mosquee,mausolee,ecole,hotel,restaurant,hopital,transport,commerce,historique,autre',
            'latitude' => 'sometimes|required|numeric|between:-90,90',
            'longitude' => 'sometimes|required|numeric|between:-180,180',
            'adresse' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:50',
            'horaires_ouverture' => 'nullable|array',
            'services' => 'nullable|array',
            'image_url' => 'nullable|url',
            'images' => 'nullable|array',
            'note_moyenne' => 'integer|between:0,5',
            'nombre_avis' => 'integer|min:0',
            'est_accessible_handicap' => 'boolean',
            'est_active' => 'boolean',
            'ordre_affichage' => 'integer|min:0',
        ]);

        $pointInteret->update($validated);

        return new PointInteretResource($pointInteret);
    }

    public function destroy(PointInteret $pointInteret)
    {
        // Seuls les admins peuvent supprimer
        if (!Auth::user()->isAdmin()) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $pointInteret->delete();

        return response()->json([
            'message' => 'Point d\'intérêt supprimé avec succès'
        ]);
    }

    public function par_type($type)
    {
        $points = PointInteret::actifs()
            ->parType($type)
            ->orderBy('ordre_affichage')
            ->orderBy('nom')
            ->get();

        return PointInteretResource::collection($points);
    }

    public function proches(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'rayon' => 'nullable|numeric|min:0.1|max:50',
        ]);

        $points = PointInteret::actifs()
            ->proches(
                $request->latitude,
                $request->longitude,
                $request->get('rayon', 5)
            )
            ->limit(20)
            ->get();

        return PointInteretResource::collection($points);
    }
}