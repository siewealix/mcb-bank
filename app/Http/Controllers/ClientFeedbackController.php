<?php

// Place le contrôleur dans le dossier normalisé de Laravel.
namespace App\Http\Controllers;

// Charge le modèle de compte bancaire.
use App\Models\BankAccount;
// Charge le modèle des messages envoyés par les clients.
use App\Models\Feedback;
// Précise le type de réponse après l'enregistrement.
use Illuminate\Http\RedirectResponse;
// Permet de consulter les valeurs soumises.
use Illuminate\Http\Request;
// Donne accès à l'identifiant du client connecté.
use Illuminate\Support\Facades\Auth;
// Fournit les règles de validation avancées.
use Illuminate\Validation\Rule;
// Précise le type de réponse d'une vue.
use Illuminate\View\View;

// Permet à chaque client connecté de contacter l'administration.
class ClientFeedbackController extends Controller
{
    // Affiche le formulaire inspiré du fichier feedback.html.
    public function create(): View
    {
        // Recherche uniquement les comptes actifs du client actuel.
        $accounts = BankAccount::query()
            // Ne consulte jamais les comptes d'un autre utilisateur.
            ->where('user_id', Auth::id())
            // Ignore les comptes clos de la démonstration.
            ->where('status', 'active')
            // Trie les comptes par numéro.
            ->orderBy('account_number')
            // Exécute la requête SQL et récupère les comptes.
            ->get();

        // Charge uniquement les messages déjà envoyés par ce même client.
        $feedbacks = Feedback::query()
            // Charge le compte associé sans multiplication de requêtes.
            ->with('bankAccount')
            // Restreint les résultats à la session en cours.
            ->where('user_id', Auth::id())
            // Place les messages récents en premier.
            ->latest()
            // Limite le résultat à dix messages par page.
            ->paginate(10);

        // Affiche la page avec les comptes et l'historique privés du client.
        return view('client.feedback', compact('accounts', 'feedbacks'));
    }

    // Enregistre un message envoyé par un client authentifié.
    public function store(Request $request): RedirectResponse
    {
        // Contrôle le compte sélectionné et le contenu du message.
        $validated = $request->validate([
            // Vérifie que le compte existe, est actif, n'est pas archivé et appartient au client.
            'bank_account_id' => [
                // Le choix du compte est obligatoire.
                'required',
                // L'identifiant envoyé doit être un nombre entier.
                'integer',
                // Vérifie la propriété et l'état du compte directement dans la base.
                Rule::exists('bank_accounts', 'id')
                    // Refuse les comptes qui appartiennent à une autre personne.
                    ->where('user_id', Auth::id())
                    // Refuse les comptes inactifs.
                    ->where('status', 'active')
                    // Refuse les comptes archivés logiquement.
                    ->whereNull('deleted_at'),
            ],
            // Un message doit être lisible et ne pas dépasser 2000 caractères.
            'message' => ['required', 'string', 'max:2000'],
        ]);

        // Instancie un message vide au lieu de faire confiance à une création en masse.
        $feedback = new Feedback();

        // Affecte l'auteur depuis la session et jamais depuis un champ du navigateur.
        $feedback->user_id = Auth::id();

        // Conserve le compte qui a passé toutes les règles de validation.
        $feedback->bank_account_id = $validated['bank_account_id'];

        // Enregistre seulement le contenu validé.
        $feedback->message = $validated['message'];

        // Insère le feedback dans MySQL.
        $feedback->save();

        // Revient au formulaire avec une confirmation visible.
        return redirect()->route('client.feedback')->with('success', 'Votre message a été envoyé à la banque.');
    }
}
