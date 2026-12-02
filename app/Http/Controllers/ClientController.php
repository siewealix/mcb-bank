<?php

// Indique l'espace de noms des contrôleurs Laravel.
namespace App\Http\Controllers;

// Importe le modèle des notifications personnelles.
use App\Models\Notice;
// Permet de lire l'utilisateur connecté.
use Illuminate\Support\Facades\Auth;
// Représente le résultat retournant une vue.
use Illuminate\View\View;

// Gère la page d'accueil publique et la partie privée de présentation client.
class ClientController extends Controller
{
    // Affiche la page d'accueil déjà intégrée depuis index.html.
    public function home(): View
    {
        // Commence sans information privée pour les visiteurs non connectés.
        $latestNotice = null;

        // Vérifie qu'un véritable client est connecté.
        if (Auth::check() && Auth::user()->role === 'client') {
            // Recherche uniquement la notification la plus récente du client actif.
            $latestNotice = Notice::query()
                // Filtre avec l'identifiant tiré de la session.
                ->where('user_id', Auth::id())
                // Trie les nouvelles notifications en premier.
                ->latest()
                // Récupère une seule notification, ou aucune si la liste est vide.
                ->first();
        }

        // Rend la page avec l'annonce personnelle facultative.
        return view('client.home', compact('latestNotice'));
    }
}
