<?php
// app/Http/Controllers/Api/NotificationController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $query = Notification::with('expediteur');

        // Pour les utilisateurs non-admin, ne montrer que leurs notifications
        if (!Auth::user()->isAdmin()) {
            $userId = Auth::id();
            $query->where(function ($q) use ($userId) {
                $q->whereJsonContains('destinataires', $userId)
                  ->orWhereNull('destinataires'); // Notifications globales
            });
        }

        // Filtres
        if ($request->has('type')) {
            $query->parType($request->type);
        }

        if ($request->has('priorite')) {
            $query->where('priorite', $request->priorite);
        }

        if ($request->has('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->has('non_lues')) {
            $query->nonLues();
        }

        // Seules les notifications actives et envoyées
        $query->actives()->envoyees();

        // Tri par date de création décroissante
        $query->orderBy('created_at', 'desc');

        $notifications = $query->paginate($request->get('per_page', 20));

        return NotificationResource::collection($notifications);
    }

    public function store(Request $request)
    {
        // Seuls les admins et guides peuvent créer des notifications
        if (!Auth::user()->isAdmin() && !Auth::user()->isGuide()) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'contenu' => 'required|string',
            'type' => 'required|in:info,alerte,urgence,rappel,annonce',
            'priorite' => 'required|in:basse,normale,haute,critique',
            'destinataires' => 'nullable|array',
            'destinataires.*' => 'exists:users,id',
            'date_envoi' => 'nullable|date|after_or_equal:now',
            'date_expiration' => 'nullable|date|after:date_envoi',
            'envoyer_push' => 'boolean',
            'envoyer_email' => 'boolean',
            'afficher_popup' => 'boolean',
            'metadata' => 'nullable|array',
        ]);

        $validated['expediteur_id'] = Auth::id();

        // Si pas de date d'envoi, envoyer immédiatement
        if (!isset($validated['date_envoi'])) {
            $validated['date_envoi'] = now();
            $validated['statut'] = 'envoyee';
        } else {
            $validated['statut'] = 'programmee';
        }

        $notification = Notification::create($validated);
        $notification->load('expediteur');

        return new NotificationResource($notification);
    }

    public function show(Notification $notification)
    {
        // Vérifier les permissions
        if (!Auth::user()->isAdmin()) {
            $userId = Auth::id();
            $canView = is_null($notification->destinataires) || 
                      in_array($userId, $notification->destinataires ?? []);
            
            if (!$canView) {
                return response()->json(['message' => 'Non autorisé'], 403);
            }
        }

        $notification->load('expediteur');
        return new NotificationResource($notification);
    }

    public function update(Request $request, Notification $notification)
    {
        // Seuls les admins et l'expéditeur peuvent modifier
        if (!Auth::user()->isAdmin() && Auth::id() !== $notification->expediteur_id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        // Ne pas pouvoir modifier une notification déjà envoyée
        if ($notification->statut === 'envoyee') {
            return response()->json(['message' => 'Impossible de modifier une notification déjà envoyée'], 422);
        }

        $validated = $request->validate([
            'titre' => 'sometimes|required|string|max:255',
            'contenu' => 'sometimes|required|string',
            'type' => 'sometimes|required|in:info,alerte,urgence,rappel,annonce',
            'priorite' => 'sometimes|required|in:basse,normale,haute,critique',
            'destinataires' => 'nullable|array',
            'destinataires.*' => 'exists:users,id',
            'date_envoi' => 'nullable|date|after_or_equal:now',
            'date_expiration' => 'nullable|date|after:date_envoi',
            'envoyer_push' => 'boolean',
            'envoyer_email' => 'boolean',
            'afficher_popup' => 'boolean',
            'metadata' => 'nullable|array',
        ]);

        $notification->update($validated);
        $notification->load('expediteur');

        return new NotificationResource($notification);
    }

    public function destroy(Notification $notification)
    {
        // Seuls les admins et l'expéditeur peuvent supprimer
        if (!Auth::user()->isAdmin() && Auth::id() !== $notification->expediteur_id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $notification->delete();

        return response()->json([
            'message' => 'Notification supprimée avec succès'
        ]);
    }

    public function markAsRead(Notification $notification)
    {
        // Vérifier les permissions
        if (!Auth::user()->isAdmin()) {
            $userId = Auth::id();
            $canRead = is_null($notification->destinataires) || 
                      in_array($userId, $notification->destinataires ?? []);
            
            if (!$canRead) {
                return response()->json(['message' => 'Non autorisé'], 403);
            }
        }

        $notification->update(['est_lue' => true]);

        return response()->json([
            'message' => 'Notification marquée comme lue'
        ]);
    }

    public function unread()
    {
        $userId = Auth::id();
        
        $notifications = Notification::with('expediteur')
            ->nonLues()
            ->actives()
            ->envoyees()
            ->where(function ($q) use ($userId) {
                $q->whereJsonContains('destinataires', $userId)
                  ->orWhereNull('destinataires');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return NotificationResource::collection($notifications);
    }

    public function markAllAsRead()
    {
        $userId = Auth::id();
        
        Notification::nonLues()
            ->where(function ($q) use ($userId) {
                $q->whereJsonContains('destinataires', $userId)
                  ->orWhereNull('destinataires');
            })
            ->update(['est_lue' => true]);

        return response()->json([
            'message' => 'Toutes les notifications ont été marquées comme lues'
        ]);
    }
}