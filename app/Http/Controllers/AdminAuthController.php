<?php

// Indique l'emplacement du contrôleur dans notre application Laravel.
namespace App\Http\Controllers;

// Importe les réponses utilisées après la connexion et la déconnexion.
use Illuminate\Http\RedirectResponse;

// Importe les informations envoyées par les formulaires HTTP.
use Illuminate\Http\Request;

// Importe le service qui gère la connexion des utilisateurs.
use Illuminate\Support\Facades\Auth;

// Importe le type de réponse utilisé pour afficher une page Blade.
use Illuminate\View\View;

// Crée le contrôleur consacré à la connexion administrateur.
class AdminAuthController extends Controller
{
    // Affiche le formulaire de connexion inspiré de login.html.
    public function showLogin(): View|RedirectResponse
    {
        // Envoie directement un administrateur déjà connecté vers son accueil.
        if (Auth::check() && Auth::user()->role === 'admin') {
            // Retourne vers la page protégée de l'administrateur.
            return redirect()->route('admin.home');
        }

        // Affiche le formulaire de connexion sans mot de passe prérempli.
        return view('auth.login');
    }

    // Vérifie les identifiants et ouvre une session administrateur.
    public function login(Request $request): RedirectResponse
    {
        // Valide les deux informations envoyées par le formulaire.
        $validated = $request->validate([
            // Exige une adresse électronique correcte.
            'email' => ['required', 'email'],
            // Exige un mot de passe saisi sous forme de texte.
            'password' => ['required', 'string'],
        ]);

        // Essaie de connecter seulement un utilisateur possédant le rôle admin.
        if (Auth::attempt([
            // Utilise l'adresse validée pour retrouver l'utilisateur.
            'email' => $validated['email'],
            // Vérifie son mot de passe avec le hachage enregistré par Laravel.
            'password' => $validated['password'],
            // Refuse la connexion administrateur aux clients et aux caissiers.
            'role' => 'admin',
        ])) {
            // Renouvelle l'identifiant de session pour limiter sa fixation.
            $request->session()->regenerate();

            // Ouvre la page demandée ou l'accueil administrateur.
            return redirect()->intended(route('admin.home'));
        }

        // Revient au formulaire lorsqu'un identifiant est incorrect.
        return back()
            // Affiche un message volontairement général.
            ->withErrors(['email' => 'Identifiants administrateur incorrects.'])
            // Conserve seulement l'adresse, jamais le mot de passe.
            ->onlyInput('email');
    }

    // Met fin à la session d'un administrateur connecté.
    public function logout(Request $request): RedirectResponse
    {
        // Déconnecte l'utilisateur de la session web.
        Auth::logout();

        // Invalide la session précédente.
        $request->session()->invalidate();

        // Crée un nouveau jeton de protection CSRF.
        $request->session()->regenerateToken();

        // Retourne au formulaire de connexion.
        return redirect()->route('login');
    }
}
