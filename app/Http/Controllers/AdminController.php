<?php

// Indique le dossier des contrôleurs Laravel.
namespace App\Http\Controllers;

// Permet de consulter les comptes bancaires réels.
use App\Models\BankAccount;
// Indique que les méthodes affichent des vues HTML.
use Illuminate\View\View;

// Gère les pages générales de l'administration.
class AdminController extends Controller
{
    // Affiche le tableau de bord bancaire réalisé à l'étape 7.
    public function home(): View
    {
        // Récupère les comptes actifs et leur propriétaire réel.
        $accounts = BankAccount::query()
            // Charge l'utilisateur sans requête supplémentaire pour chaque ligne.
            ->with('user')
            // Masque les comptes marqués comme clos.
            ->where('status', 'active')
            // Présente les comptes les plus récents d'abord.
            ->orderByDesc('id')
            // Limite l'affichage à dix comptes par page.
            ->paginate(10);

        // Affiche le même tableau qu'à l'étape précédente.
        return view('admin.home', ['accounts' => $accounts]);
    }

    // Affiche le formulaire permettant d'envoyer une notification à un client.
    public function notice(string $accountNumber): View
    {
        // Retrouve le compte actif et son propriétaire.
        $account = BankAccount::query()
            // Précharge le titulaire du compte.
            ->with('user')
            // Autorise seulement les comptes actifs.
            ->where('status', 'active')
            // Cible le numéro de compte figurant dans l'URL.
            ->where('account_number', $accountNumber)
            // Interrompt la requête si le compte n'existe pas.
            ->firstOrFail();

        // Affiche le formulaire original adapté au vrai destinataire.
        return view('admin.notice', ['account' => $account]);
    }
}
