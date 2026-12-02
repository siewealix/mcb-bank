<?php

// Place le contrôle d'accès dans l'espace de noms des middlewares.
namespace App\Http\Middleware;

// Importe l'outil qui permet de continuer le traitement HTTP.
use Closure;
// Importe les informations sur la requête reçue.
use Illuminate\Http\Request;
// Importe la façade permettant de lire la session de connexion.
use Illuminate\Support\Facades\Auth;
// Indique le type possible de résultat HTTP.
use Symfony\Component\HttpFoundation\Response;

// Protège les pages réservées aux véritables clients de démonstration.
class EnsureClient
{
    // Contrôle la connexion et le rôle avant l'accès à la page.
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifie si personne n'est actuellement connecté.
        if (!Auth::check()) {
            // Redirige un visiteur vers le formulaire de connexion client.
            return redirect()->guest(route('client.login'));
        }

        // Refuse l'accès si l'utilisateur n'est pas un client.
        abort_unless($request->user()?->role === 'client', 403);

        // Laisse continuer le traitement pour un client autorisé.
        return $next($request);
    }
}
