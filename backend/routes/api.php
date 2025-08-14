<?php
// routes/api.php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PelerinController;
use App\Http\Controllers\Api\HoraireController;
use App\Http\Controllers\Api\PointInteretController;
use App\Http\Controllers\Api\NotificationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user()->load('pelerin');
});

// Routes d'authentification (publiques)
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);
    Route::middleware('auth:sanctum')->get('/me', [AuthController::class, 'me']);
});

// Routes protégées
Route::middleware('auth:sanctum')->group(function () {
    
    // Routes Pèlerins
    Route::apiResource('pelerins', PelerinController::class);
    Route::get('my-profile', [PelerinController::class, 'myProfile']);
    Route::put('my-profile', [PelerinController::class, 'updateMyProfile']);
    
    // Routes Horaires (lecture seule pour pèlerins, CRUD pour admins/guides)
    Route::apiResource('horaires', HoraireController::class);
    Route::get('horaires-aujourdhui', [HoraireController::class, 'aujourd_hui']);
    Route::get('horaires/type/{type}', [HoraireController::class, 'par_type']);
    
    // Routes Points d'intérêt
    Route::apiResource('points-interet', PointInteretController::class);
    Route::get('points-interet/type/{type}', [PointInteretController::class, 'par_type']);
    Route::post('points-interet/proches', [PointInteretController::class, 'proches']);
    
    // Routes Notifications
    Route::apiResource('notifications', NotificationController::class);
    Route::put('notifications/{notification}/mark-read', [NotificationController::class, 'markAsRead']);
    Route::get('notifications-unread', [NotificationController::class, 'unread']);
    Route::put('notifications/mark-all-read', [NotificationController::class, 'markAllAsRead']);
    
});

// Routes publiques (lecture seule)
Route::prefix('public')->group(function () {
    
    // Horaires publics
    Route::get('horaires', [HoraireController::class, 'index']);
    Route::get('horaires/{horaire}', [HoraireController::class, 'show']);
    Route::get('horaires-aujourdhui', [HoraireController::class, 'aujourd_hui']);
    Route::get('horaires/type/{type}', [HoraireController::class, 'par_type']);
    
    // Points d'intérêt publics
    Route::get('points-interet', [PointInteretController::class, 'index']);
    Route::get('points-interet/{pointInteret}', [PointInteretController::class, 'show']);
    Route::get('points-interet/type/{type}', [PointInteretController::class, 'par_type']);
    Route::post('points-interet/proches', [PointInteretController::class, 'proches']);
    
    // Notifications publiques
    Route::get('notifications', function(Request $request) {
        return App\Http\Resources\NotificationResource::collection(
            App\Models\Notification::whereNull('destinataires')
                ->actives()
                ->envoyees()
                ->orderBy('created_at', 'desc')
                ->paginate($request->get('per_page', 10))
        );
    });
    
});