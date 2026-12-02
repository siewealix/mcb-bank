<?php

// Définit l'espace de noms habituel des contrôleurs Laravel.
namespace App\Http\Controllers;

// Charge le modèle qui représente les comptes bancaires.
use App\Models\BankAccount;
// Permet de lire la session et l'utilisateur authentifié.
use Illuminate\Http\Request;
// Fournit l'accès aux photographies stockées de façon privée.
use Illuminate\Support\Facades\Storage;
// Indique que nos pages sont des vues Blade.
use Illuminate\View\View;
// Définit le type de réponse utilisé pour une photographie privée.
use Symfony\Component\HttpFoundation\StreamedResponse;

// Regroupe les pages de consultation des comptes du client connecté.
class ClientAccountController extends Controller
{
    // Affiche uniquement les comptes actifs du client authentifié.
    public function index(Request $request): View
    {
        // Retrouve le propriétaire à partir de la session sécurisée.
        $client = $request->user();

        // Accède aux comptes de ce client grâce à la relation Eloquent existante.
        $accounts = $client->bankAccounts()
            // Ne retient que les comptes encore actifs dans notre démonstration.
            ->where('status', 'active')
            // Classe les résultats par numéro de compte.
            ->orderBy('account_number')
            // Exécute la requête et récupère les résultats.
            ->get();

        // Transmet le titulaire et ses comptes à la vue de consultation.
        return view('client.accounts', compact('client', 'accounts'));
    }

    // Affiche la fiche d'un compte du client connecté.
    public function show(Request $request, string $accountNumber): View
    {
        // Retrouve seulement un compte actif qui appartient à la session courante.
        $account = $this->findOwnedActiveAccount($request, $accountNumber);

        // Affiche la vue inspirée de accounts.html avec les données réelles.
        return view('client.account-show', compact('account'));
    }

    // Affiche les informations personnelles du client, sans permettre de les modifier.
    public function profile(Request $request): View
    {
        // Récupère le client actuellement authentifié depuis la requête.
        $client = $request->user();

        // Ne révèle pas le CNIC entier dans une capture d'écran ordinaire.
        $maskedCnic = $client->cnic
            // Conserve seulement les quatre derniers caractères du CNIC.
            ? str_repeat('*', max(mb_strlen($client->cnic) - 4, 0)).mb_substr($client->cnic, -4)
            // Affiche une valeur neutre lorsque le CNIC n'est pas connu.
            : 'Non renseigné';

        // Affiche les données personnelles du seul client connecté.
        return view('client.profile', compact('client', 'maskedCnic'));
    }

    // Sert la photographie du titulaire uniquement à son propriétaire connecté.
    public function photo(Request $request, string $accountNumber): StreamedResponse
    {
        // Vérifie la propriété et l'état actif du compte demandé.
        $account = $this->findOwnedActiveAccount($request, $accountNumber);

        // Lit le chemin de la photographie stockée sur le disque privé local.
        $path = $account->user->photo_path;

        // Refuse un compte sans photo ou un chemin qui n'existe pas.
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        // Retourne le contenu uniquement au navigateur autorisé, sans cache partagé.
        return Storage::disk('local')->response($path, null, [
            // Empêche les intermédiaires de conserver une copie privée.
            'Cache-Control' => 'private, no-store, max-age=0',
            // Évite que le navigateur interprète un autre type que celui du fichier.
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    // Centralise le filtrage pour empêcher l'accès aux comptes d'autres clients.
    private function findOwnedActiveAccount(Request $request, string $accountNumber): BankAccount
    {
        // Construit une requête qui n'interroge que les comptes non archivés.
        return BankAccount::query()
            // Charge le titulaire pour éviter des requêtes supplémentaires dans la vue.
            ->with('user')
            // Limite impérativement la recherche au client connecté.
            ->where('user_id', $request->user()->id)
            // Compare le numéro de compte demandé dans l'adresse.
            ->where('account_number', $accountNumber)
            // Refuse les comptes fermés même s'ils existent encore en base.
            ->where('status', 'active')
            // Retourne une erreur 404 si le compte n'est pas autorisé ou n'existe pas.
            ->firstOrFail();
    }
}
