<?php

// Définit le dossier des contrôles d'accès HTTP de notre application.
namespace App\Http\Middleware;

// Importe la fonction qui permet de passer au prochain contrôle.
use Closure;

// Importe les informations de la requête reçue.
use Illuminate\Http\Request;

// Importe le type de réponse standard d'une requête HTTP.
use Symfony\Component\HttpFoundation\Response;

// Crée le contrôle de rôle réservé aux administrateurs.
class EnsureAdmin
{
    // Vérifie le rôle avant d'autoriser l'accès à une page administrateur.
    public function handle(Request $request, Closure $next): Response
    {
        // Refuse l'accès si le compte connecté n'est pas administrateur.
        abort_unless($request->user()?->role === 'admin', 403);

        // Autorise l'exécution de la suite de la requête.
        return $next($request);
    }
}
