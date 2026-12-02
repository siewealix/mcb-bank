<?php

// Indique l'emplacement du contrôleur.
namespace App\Http\Controllers;

// Représente la réponse redirigeant vers une autre page.
use Illuminate\Http\RedirectResponse;
// Représente les champs et la session de la requête HTTP.
use Illuminate\Http\Request;
// Fournit les opérations de connexion et déconnexion Laravel.
use Illuminate\Support\Facades\Auth;
// Indique qu'une méthode retourne une vue Blade.
use Illuminate\View\View;

// Gère exclusivement la connexion des titulaires de comptes clients.
class ClientAuthController extends Controller
{
    // Affiche le formulaire de connexion client.
    public function showLogin(): View|RedirectResponse
    {
        // Reconnaît un client qui possède déjà une session active.
        if (Auth::check() && Auth::user()->role === 'client') {
            // Évite de lui afficher de nouveau le formulaire de connexion.
            return redirect()->route('client.home');
        }

        // Retourne la vue réservée à la connexion client.
        return view('client.login');
    }

    // Vérifie les informations de connexion envoyées par le formulaire.
    public function login(Request $request): RedirectResponse
    {
        // Refuse l'utilisation de ce formulaire lorsqu'un administrateur est déjà connecté.
        abort_if(Auth::check() && Auth::user()->role !== 'client', 403);

        // Vérifie la présence et le format des champs du formulaire.
        $validated = $request->validate([
            // Attend une véritable adresse électronique.
            'email' => ['required', 'email'],
            // Attend un mot de passe non vide.
            'password' => ['required', 'string'],
        ]);

        // Teste l'adresse, le mot de passe et le rôle client, tous les trois côté serveur.
        if (Auth::attempt([
            // Recherche l'utilisateur associé à l'adresse demandée.
            'email' => $validated['email'],
            // Vérifie automatiquement le mot de passe haché.
            'password' => $validated['password'],
            // Empêche la connexion d'un caissier ou d'un administrateur ici.
            'role' => 'client',
        ])) {
            // Change l'identifiant de session après une connexion réussie.
            $request->session()->regenerate();

            // Redirige le client authentifié vers son espace.
            return redirect()->route('client.home');
        }

        // Retourne au formulaire après un échec de connexion.
        return back()
            // Affiche une erreur générale sans dévoiler l'existence d'un compte.
            ->withErrors(['email' => 'Identifiants client incorrects.'])
            // Conserve seulement l'e-mail et jamais le mot de passe.
            ->onlyInput('email');
    }

    // Termine la connexion active du client.
    public function logout(Request $request): RedirectResponse
    {
        // Supprime l'utilisateur authentifié de la session courante.
        Auth::logout();

        // Invalide l'ancienne session.
        $request->session()->invalidate();

        // Renouvelle le jeton CSRF.
        $request->session()->regenerateToken();

        // Affiche le formulaire de connexion client.
        return redirect()->route('client.login');
    }
}
