<?php
// app/Http/Middleware/ValidateJsonApi.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ValidateJsonApi
{
    public function handle(Request $request, Closure $next)
    {
        // Vérifier que le Content-Type est application/json pour les POST/PUT/PATCH
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH'])) {
            if (!$request->isJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Content-Type doit être application/json',
                ], 400);
            }
        }

        // Ajouter le header Accept si manquant
        if (!$request->hasHeader('Accept')) {
            $request->headers->set('Accept', 'application/json');
        }

        return $next($request);
    }
}