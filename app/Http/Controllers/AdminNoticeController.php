<?php

// Définit le dossier contenant notre contrôleur.
namespace App\Http\Controllers;

// Récupère les comptes bancaires et leurs titulaires.
use App\Models\BankAccount;
// Récupère le modèle des notifications.
use App\Models\Notice;
// Permet les redirections après un enregistrement.
use Illuminate\Http\RedirectResponse;
// Donne accès aux données du formulaire et à l'utilisateur connecté.
use Illuminate\Http\Request;

// Enregistre les notifications envoyées par un administrateur.
class AdminNoticeController extends Controller
{
    // Réceptionne le message destiné à un compte actif.
    public function store(Request $request, string $accountNumber): RedirectResponse
    {
        // Vérifie que le texte du formulaire est présent et pas trop long.
        $validated = $request->validate([
            // Accepte un message textuel de 2000 caractères au maximum.
            'message' => ['required', 'string', 'max:2000'],
        ]);

        // Charge le compte actif demandé sans inclure les comptes archivés.
        $account = BankAccount::query()
            // Autorise seulement les comptes au statut actif.
            ->where('status', 'active')
            // Associe la notification au numéro fourni dans la route.
            ->where('account_number', $accountNumber)
            // Arrête avec une erreur 404 si aucun compte correspondant n'existe.
            ->firstOrFail();

        // Prépare un nouvel enregistrement de notification.
        $notice = new Notice();

        // Le destinataire est le propriétaire réel du compte et non un champ libre.
        $notice->user_id = $account->user_id;

        // Retient le compte précis auquel le message se rapporte.
        $notice->bank_account_id = $account->id;

        // Renseigne l'administrateur authentifié comme expéditeur.
        $notice->admin_id = $request->user()->id;

        // Enregistre le contenu validé du message.
        $notice->message = $validated['message'];

        // Sauvegarde la notification, initialement non lue.
        $notice->save();

        // Retourne sur le formulaire du bon client avec une confirmation.
        return redirect()->route('admin.accounts.notice', ['accountNumber' => $account->account_number])
            ->with('success', 'La notification a bien été envoyée au client.');
    }
}
