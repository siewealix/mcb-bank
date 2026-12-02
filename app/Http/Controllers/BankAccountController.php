<?php

// Identifie le dossier qui contient nos contrôleurs Laravel.
namespace App\Http\Controllers;

// Importe le modèle représentant un compte bancaire.
use App\Models\BankAccount;

// Importe le modèle de l'utilisateur qui possède un compte.
use App\Models\User;

// Importe la réponse de redirection après une opération.
use Illuminate\Http\RedirectResponse;

// Importe les informations envoyées par les formulaires.
use Illuminate\Http\Request;

// Importe les transactions pour préserver la cohérence des deux tables.
use Illuminate\Support\Facades\DB;

// Importe l'accès au stockage des photographies.
use Illuminate\Support\Facades\Storage;

// Importe les objets permettant d'afficher une vue.
use Illuminate\View\View;

// Importe le type de réponse pour une photographie protégée.
use Symfony\Component\HttpFoundation\StreamedResponse;

// Importe le type général d'une erreur PHP.
use Throwable;

// Déclare le contrôleur chargé des comptes bancaires clients.
class BankAccountController extends Controller
{
    // Affiche le formulaire de création issu de maddnew.html.
    public function create(): View
    {
        // Affiche le fichier resources/views/admin/create-account.blade.php.
        return view('admin.create-account');
    }

    // Traite le formulaire de création d'un nouveau client et de son compte.
    public function store(Request $request): RedirectResponse
    {
        // Contrôle toutes les informations avant de modifier la base.
        $validated = $request->validate([
            // Demande le nom du nouveau titulaire.
            'name' => ['required', 'string', 'max:255'],
            // Vérifie le CNIC et empêche les doublons.
            'cnic' => ['required', 'string', 'max:30', 'unique:users,cnic'],
            // Exige une adresse électronique encore inutilisée.
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            // Demande un mot de passe confirmé.
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            // Contrôle la ville de résidence.
            'city' => ['required', 'string', 'max:100'],
            // Contrôle l'adresse du titulaire.
            'address' => ['required', 'string', 'max:1000'],
            // Contrôle le numéro de téléphone comme une chaîne de caractères.
            'phone' => ['required', 'string', 'max:30'],
            // Accepte la source de revenus facultative.
            'source_of_income' => ['nullable', 'string', 'max:150'],
            // Limite les types aux deux options du template fourni.
            'account_type' => ['required', 'in:current,saving'],
            // Vérifie le solde initial fictif du TP, sans exécuter de mouvement bancaire.
            'opening_balance' => ['required', 'numeric', 'min:500', 'max:9999999999999.99', 'decimal:0,2'],
            // Autorise uniquement une photographie PNG ou JPEG de 2 Mo au maximum.
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        // Initialise le chemin de la photographie pour gérer les erreurs éventuelles.
        $photoPath = null;

        // Démarre le traitement protégé du formulaire.
        try {
            // Vérifie si une photo valide a été transmise.
            if ($request->hasFile('photo')) {
                // Stocke la photographie dans le disque privé local de Laravel.
                $photoPath = $request->file('photo')->store('client-photos', 'local');
            }

            // Enregistre le client et son compte ensemble dans une transaction.
            $account = DB::transaction(function () use ($validated, $photoPath): BankAccount {
                // Crée l'objet représentant le nouveau client.
                $client = new User();
                // Affecte le nom validé.
                $client->name = $validated['name'];
                // Affecte l'adresse électronique validée.
                $client->email = $validated['email'];
                // Le modèle User hache automatiquement ce mot de passe.
                $client->password = $validated['password'];
                // Attribue exclusivement le rôle client côté serveur.
                $client->role = 'client';
                // Conserve le numéro CNIC tel qu'il est saisi.
                $client->cnic = $validated['cnic'];
                // Enregistre la ville du titulaire.
                $client->city = $validated['city'];
                // Enregistre son adresse postale.
                $client->address = $validated['address'];
                // Enregistre son numéro de contact.
                $client->phone = $validated['phone'];
                // Enregistre la source des revenus si elle existe.
                $client->source_of_income = $validated['source_of_income'] ?? null;
                // Enregistre seulement le chemin de la photographie.
                $client->photo_path = $photoPath;
                // Insère le client dans la table users.
                $client->save();

                // Prépare l'objet représentant le compte bancaire.
                $account = new BankAccount();
                // Relie le compte au nouveau client.
                $account->user_id = $client->id;
                // Génère le numéro de compte uniquement sur le serveur.
                $account->account_number = $this->generateAccountNumber();
                // Conserve le type validé dans le formulaire.
                $account->account_type = $validated['account_type'];
                // Attribue l'agence fictive déjà utilisée dans le template.
                $account->branch_name = 'Dera Ghazi Khan';
                // Conserve le code fictif de l'agence du template.
                $account->branch_code = '100101';
                // Enregistre la valeur initiale de simulation, sans dépôt réel.
                $account->balance = $validated['opening_balance'];
                // Rend ce compte visible dans les listes actives.
                $account->status = 'active';
                // Insère le compte dans bank_accounts.
                $account->save();

                // Retourne le compte créé une fois les deux insertions réussies.
                return $account;
            });
        // Intercepte une exception survenue pendant l'enregistrement.
        } catch (Throwable $exception) {
            // Vérifie si une photographie a déjà été enregistrée.
            if ($photoPath !== null) {
                // Supprime la photographie orpheline après un échec.
                Storage::disk('local')->delete($photoPath);
            }
            // Transmet à Laravel l'erreur pour son traitement normal.
            throw $exception;
        }

        // Ouvre la fiche du nouveau compte avec un message de réussite.
        return redirect()->route('admin.accounts.show', ['accountNumber' => $account->account_number])
            ->with('success', 'Le compte bancaire de démonstration a été créé.');
    }

    // Affiche le profil d'un compte réellement enregistré.
    public function show(string $accountNumber): View
    {
        // Charge le compte actif et son utilisateur ou produit une erreur 404.
        $account = BankAccount::query()->with('user')->where('status', 'active')
            ->where('account_number', $accountNumber)->firstOrFail();

        // Transmet ce compte à la fiche détaillée Blade.
        return view('admin.show-account', ['account' => $account]);
    }

    // Fournit la photographie uniquement à un administrateur authentifié.
    public function photo(string $accountNumber): StreamedResponse
    {
        // Cherche un compte actif et son client propriétaire.
        $account = BankAccount::query()->with('user')->where('status', 'active')
            ->where('account_number', $accountNumber)->firstOrFail();

        // Retrouve le chemin privé de la photographie du propriétaire.
        $path = $account->user->photo_path;

        // Retourne une erreur si aucune photographie n'est enregistrée.
        abort_unless($path !== null && Storage::disk('local')->exists($path), 404);

        // Transmet le fichier sans exposer directement le dossier de stockage.
        return Storage::disk('local')->response($path);
    }

    // Archive le compte bancaire sans détruire son historique en base.
    public function destroy(string $accountNumber): RedirectResponse
    {
        // Recherche uniquement un compte encore actif.
        $account = BankAccount::query()->where('status', 'active')
            ->where('account_number', $accountNumber)->firstOrFail();

        // Regroupe les deux mises à jour pour éviter un état partiellement fermé.
        DB::transaction(function () use ($account): void {
            // Change le statut du compte pour indiquer sa fermeture.
            $account->status = 'closed';
            // Enregistre ce nouveau statut.
            $account->save();
            // Renseigne deleted_at grâce au trait SoftDeletes du modèle.
            $account->delete();
        });

        // Revient à la liste en expliquant qu'il s'agit d'un archivage.
        return redirect()->route('admin.home')->with('success', 'Le compte a été archivé et retiré de la liste active.');
    }

    // Produit un numéro fictif à dix chiffres destiné uniquement à ce TP.
    private function generateAccountNumber(): string
    {
        // Prépare une variable qui contiendra notre numéro.
        $number = '';

        // Recommence tant que le numéro proposé existe déjà dans la table.
        do {
            // Produit aléatoirement dix chiffres sans préfixe public ni donnée sensible.
            $number = (string) random_int(1000000000, 9999999999);
        // Vérifie l'unicité, y compris des comptes logiquement supprimés.
        } while (BankAccount::withTrashed()->where('account_number', $number)->exists());

        // Retourne ce numéro, qui reste protégé par l'index UNIQUE SQL.
        return $number;
    }
}
