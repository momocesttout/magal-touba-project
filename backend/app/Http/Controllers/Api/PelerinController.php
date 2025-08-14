<?php
// app/Http/Controllers/Api/PelerinController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PelerinResource;
use App\Models\Pelerin;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PelerinController extends Controller
{
    public function index(Request $request)
    {
        $query = Pelerin::with('user');

        // Filtres
        if ($request->has('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->has('nationalite')) {
            $query->where('nationalite', $request->nationalite);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('prenom', 'LIKE', "%{$search}%")
                  ->orWhere('nom', 'LIKE', "%{$search}%")
                  ->orWhere('numero_pelerin', 'LIKE', "%{$search}%");
            });
        }

        // Pagination
        $pelerins = $query->paginate($request->get('per_page', 15));

        return PelerinResource::collection($pelerins);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:pelerins,user_id',
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'date_naissance' => 'nullable|date',
            'sexe' => 'nullable|in:M,F',
            'nationalite' => 'nullable|string|max:100',
            'ville_origine' => 'nullable|string|max:255',
            'contact_urgence' => 'nullable|string|max:255',
            'besoins_speciaux' => 'nullable|string',
            'date_arrivee' => 'nullable|date',
            'date_depart' => 'nullable|date|after_or_equal:date_arrivee',
            'lieu_hebergement' => 'nullable|string|max:255',
        ]);

        $pelerin = Pelerin::create($validated);
        $pelerin->load('user');

        return new PelerinResource($pelerin);
    }
}