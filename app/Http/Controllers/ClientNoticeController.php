<?php

// Définit le dossier du contrôleur.
namespace App\Http\Controllers;

// Importe le modèle des notifications client.
use App\Models\Notice;
// Indique le type de réponse après une modification.
use Illuminate\Http\RedirectResponse;
// Identifie la session client courante.
use Illuminate\Support\Facades\Auth;
// Indique le type retourné pour les pages Blade.
use Illuminate\View\View;

// Gère exclusivement les notifications du client connecté.
class ClientNoticeController extends Controller
{
    // Affiche les notifications reçues par le client courant.
    public function index(): View
    {
        // Prépare la recherche des messages privés du client.
        $notices = Notice::query()
            // Récupère le compte lié à chaque notification.
            ->with('bankAccount')
            // Empêche la lecture des messages destinés à un autre utilisateur.
            ->where('user_id', Auth::id())
            // Affiche d'abord les messages les plus récents.
            ->latest()
            // Limite à dix lignes par page.
            ->paginate(10);

        // Affiche les notifications à partir du template notice.html.
        return view('client.notice', compact('notices'));
    }

    // Permet au client de marquer l'une de ses notifications comme lue.
    public function markRead(int $noticeId): RedirectResponse
    {
        // Recherche la notification uniquement parmi celles de l'utilisateur courant.
        $notice = Notice::query()
            // Compare le destinataire à l'utilisateur authentifié.
            ->where('user_id', Auth::id())
            // Recherche l'identifiant fourni dans l'URL.
            ->findOrFail($noticeId);

        // Vérifie si le message est toujours non lu.
        if ($notice->read_at === null) {
            // Enregistre la date de lecture de la notification.
            $notice->read_at = now();

            // Sauvegarde cette modification en base de données.
            $notice->save();
        }

        // Retourne à la liste personnelle des messages.
        return redirect()->route('client.notices.index')->with('success', 'Notification marquée comme lue.');
    }
}
