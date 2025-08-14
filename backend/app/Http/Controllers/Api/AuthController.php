<?php
// app/Http/Controllers/Api/AuthController.php (version complète)

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Models\Pelerin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'role' => 'in:pelerin,guide', // Seuls pelerin et guide peuvent s'inscrire
            // Données pèlerin optionnelles
            'prenom' => 'required_if:role,pelerin|string|max:255',
            'nom' => 'required_if:role,pelerin|string|max:255',
            'date_naissance' => 'nullable|date',
            'sexe' => 'nullable|in:M,F',
            'nationalite' => 'nullable|string|max:100',
            'ville_origine' => 'nullable|string|max:255',
            'contact_urgence' => 'nullable|string|max:255',
            'besoins_speciaux' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'] ?? 'pelerin',
                'phone' => $validated['phone'] ?? null,
                'is_active' => true,
            ]);

            // Créer le profil pèlerin si nécessaire
            if ($user->role === 'pelerin') {
                Pelerin::create([
                    'user_id' => $user->id,
                    'prenom' => $validated['prenom'],
                    'nom' => $validated['nom'],
                    'date_naissance' => $validated['date_naissance'] ?? null,
                    'sexe' => $validated['sexe'] ?? null,
                    'nationalite' => $validated['nationalite'] ?? null,
                    'ville_origine' => $validated['ville_origine'] ?? null,
                    'contact_urgence' => $validated['contact_urgence'] ?? null,
                    'besoins_speciaux' => $validated['besoins_speciaux'] ?? null,
                ]);
            }

            $token = $user->createToken('auth_token')->plainTextToken;
            $user->load('pelerin');

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Inscription réussie',
                'user' => new UserResource($user),
                'token' => $token,
                'token_type' => 'Bearer',
            ], 201);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'inscription',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'remember_me' => 'boolean'
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Les identifiants fournis sont incorrects.'],
            ]);
        }

        if (!$user->is_active) {
            throw ValidationException::withMessages([
                'email' => ['Votre compte est désactivé. Contactez l\'administration.'],
            ]);
        }

        // Mettre à jour la dernière connexion
        $user->update(['last_login_at' => now()]);

        // Créer le token
        $tokenName = $validated['remember_me'] ?? false ? 'remember_token' : 'auth_token';
        $token = $user->createToken($tokenName)->plainTextToken;

        $user->load('pelerin');

        return response()->json([
            'success' => true,
            'message' => 'Connexion réussie',
            'user' => new UserResource($user),
            'token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function logout(Request $request)
    {
        // Supprimer le token actuel
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Déconnexion réussie',
        ]);
    }

    public function logoutAll(Request $request)
    {
        // Supprimer tous les tokens de l'utilisateur
        $request->user()->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Déconnecté de tous les appareils',
        ]);
    }

    public function me(Request $request)
    {
        $user = $request->user();
        $user->load('pelerin');

        return response()->json([
            'success' => true,
            'user' => new UserResource($user),
        ]);
    }

    public function refreshToken(Request $request)
    {
        $user = $request->user();
        
        // Supprimer le token actuel
        $request->user()->currentAccessToken()->delete();
        
        // Créer un nouveau token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['Le mot de passe actuel est incorrect.'],
            ]);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Mot de passe modifié avec succès',
        ]);
    }
}