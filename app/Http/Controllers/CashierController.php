<?php

// Place notre contrôleur dans le dossier des contrôleurs Laravel.
namespace App\Http\Controllers;

// Importe le modèle des utilisateurs de notre base de données.
use App\Models\User;

// Importe le type de réponse après l'enregistrement ou la suppression.
use Illuminate\Http\RedirectResponse;

// Importe les données reçues depuis un formulaire.
use Illuminate\Http\Request;

// Importe la règle qui contrôle l'unicité d'une adresse électronique.
use Illuminate\Validation\Rule;

// Importe le type d'affichage d'une vue Blade.
use Illuminate\View\View;

// Déclare le contrôleur qui réalise le CRUD des caissiers.
class CashierController extends Controller
{
    // Affiche tous les utilisateurs ayant le rôle caissier.
    public function index(): View
    {
        // Recherche les caissiers, dans l'ordre de leur création.
        $cashiers = User::query()->where('role', 'cashier')->orderBy('id')->get();

        // Transmet les données à la vue Blade Accounts du template.
        return view('admin.accounts', ['cashiers' => $cashiers]);
    }

    // Enregistre un nouveau caissier depuis la fenêtre New Cashier Account.
    public function store(Request $request): RedirectResponse
    {
        // Vérifie les informations avant toute insertion dans users.
        $validated = $request->validate([
            // Exige un nom de caissier et limite sa longueur.
            'name' => ['required', 'string', 'max:255'],
            // Vérifie l'adresse et refuse une adresse déjà enregistrée.
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            // Impose au moins huit caractères et une confirmation identique.
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Crée un nouveau modèle utilisateur sans accepter de rôle issu du formulaire.
        $cashier = new User();

        // Affecte le nom que Laravel vient de valider.
        $cashier->name = $validated['name'];

        // Affecte l'adresse électronique que Laravel vient de valider.
        $cashier->email = $validated['email'];

        // Affecte le mot de passe, haché par le cast du modèle User existant.
        $cashier->password = $validated['password'];

        // Fixe le rôle exclusivement sur le serveur.
        $cashier->role = 'cashier';

        // Enregistre le caissier dans la table users.
        $cashier->save();

        // Revient à la liste avec une confirmation d'enregistrement.
        return redirect()->route('admin.accounts')->with('success', 'Le caissier a été créé.');
    }

    // Modifie uniquement un enregistrement existant de type caissier.
    public function update(Request $request, int $cashierId): RedirectResponse
    {
        // Retrouve le caissier grâce à son identifiant et refuse les autres rôles.
        $cashier = User::query()->where('role', 'cashier')->findOrFail($cashierId);

        // Vérifie les champs, en autorisant la conservation du mot de passe existant.
        $validated = $request->validate([
            // Exige un nom valide.
            'name' => ['required', 'string', 'max:255'],
            // Refuse une adresse employée par un autre utilisateur.
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($cashier->id)],
            // Ne vérifie la confirmation que si un nouveau mot de passe est saisi.
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        // Remplace le nom du caissier avec la nouvelle valeur.
        $cashier->name = $validated['name'];

        // Remplace son adresse électronique avec la nouvelle valeur.
        $cashier->email = $validated['email'];

        // Vérifie si l'administrateur souhaite changer le mot de passe.
        if ($request->filled('password')) {
            // Affecte le nouveau mot de passe, haché automatiquement par User.
            $cashier->password = $validated['password'];
        }

        // Enregistre la modification sans changer le rôle cashier.
        $cashier->save();

        // Revient à la liste des caissiers avec un message de réussite.
        return redirect()->route('admin.accounts')->with('success', 'Le caissier a été modifié.');
    }

    // Supprime un caissier en utilisant uniquement une requête HTTP DELETE.
    public function destroy(int $cashierId): RedirectResponse
    {
        // Retrouve l'utilisateur seulement s'il appartient aux caissiers.
        $cashier = User::query()->where('role', 'cashier')->findOrFail($cashierId);

        // Empêche de supprimer un utilisateur encore propriétaire de comptes bancaires.
        if ($cashier->bankAccounts()->exists()) {
            // Retourne un message plutôt que de casser la clé étrangère en base.
            return redirect()->route('admin.accounts')->with('error', 'Suppression impossible : ce compte possède des comptes bancaires.');
        }

        // Supprime la ligne du caissier dans la table users.
        $cashier->delete();

        // Informe l'administrateur que la suppression est terminée.
        return redirect()->route('admin.accounts')->with('success', 'Le caissier a été supprimé.');
    }
}
