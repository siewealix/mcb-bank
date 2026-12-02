<?php

// Indique le dossier des tests fonctionnels Laravel.
namespace Tests\Feature;

// Charge le modèle bancaire utilisé pendant les tests.
use App\Models\BankAccount;
// Charge le modèle des utilisateurs fictifs.
use App\Models\User;
// Isole les modifications dans la base de données réservée aux tests.
use Illuminate\Foundation\Testing\RefreshDatabase;
// Fournit les méthodes de test HTTP Laravel.
use Tests\TestCase;

// Vérifie l'affichage des comptes et la confidentialité des données personnelles.
class ClientAccountAccessTest extends TestCase
{
    // Recrée les tables uniquement dans la base réservée aux tests.
    use RefreshDatabase;

    // Prépare un client de démonstration ayant le rôle demandé.
    private function makeUser(string $role): User
    {
        // Crée l'utilisateur avec la factory native de Laravel.
        $user = User::factory()->create();
        // Attribue son rôle depuis le code de test.
        $user->role = $role;
        // Sauvegarde le rôle dans la base isolée.
        $user->save();
        // Retourne le nouvel utilisateur.
        return $user;
    }

    // Prépare un compte bancaire de démonstration pour le propriétaire choisi.
    private function makeAccount(User $client, string $number): BankAccount
    {
        // Instancie un nouveau compte bancaire.
        $account = new BankAccount();
        // Associe le compte au client spécifié.
        $account->user_id = $client->id;
        // Utilise un numéro fictif unique.
        $account->account_number = $number;
        // Attribue un type de compte présent dans le TP.
        $account->account_type = 'saving';
        // Définit l'agence fictive du modèle de cours.
        $account->branch_name = 'Dera Ghazi Khan';
        // Définit son code d'agence fictif.
        $account->branch_code = '100101';
        // Enregistre un montant fictif sans effectuer de dépôt bancaire.
        $account->balance = '500.00';
        // Marque le compte actif.
        $account->status = 'active';
        // Sauvegarde le compte dans la base de test.
        $account->save();
        // Fournit le compte créé au scénario.
        return $account;
    }

    // Vérifie qu'une personne non connectée ne peut pas consulter les comptes.
    public function test_guest_is_redirected_to_client_login(): void
    {
        // Ouvre la page privée sans session utilisateur.
        $this->get(route('client.accounts.index'))
            // Attend une redirection vers la connexion client.
            ->assertRedirect(route('client.login'));
    }

    // Vérifie que le client voit son compte mais pas celui d'autrui.
    public function test_client_sees_only_own_accounts(): void
    {
        // Crée le propriétaire principal.
        $client = $this->makeUser('client');
        // Crée un autre titulaire.
        $other = $this->makeUser('client');
        // Prépare le compte autorisé.
        $own = $this->makeAccount($client, '9000000101');
        // Prépare le compte interdit.
        $foreign = $this->makeAccount($other, '9000000102');
        // Ouvre la page depuis le compte principal.
        $this->actingAs($client)->get(route('client.accounts.index'))
            // Vérifie que l'affichage est réussi.
            ->assertOk()
            // Vérifie que le numéro personnel est visible.
            ->assertSee($own->account_number)
            // Vérifie que le numéro d'autrui n'apparaît jamais.
            ->assertDontSee($foreign->account_number);
    }

    // Vérifie que la consultation de son propre compte est autorisée.
    public function test_client_can_open_own_account(): void
    {
        // Prépare un client.
        $client = $this->makeUser('client');
        // Prépare son compte.
        $account = $this->makeAccount($client, '9000000103');
        // Consulte la fiche à partir de la session du propriétaire.
        $this->actingAs($client)->get(route('client.accounts.show', ['accountNumber' => $account->account_number]))
            // Attend une page réussie.
            ->assertOk()
            // Attend le numéro du compte.
            ->assertSee($account->account_number)
            // Attend le nom de l'agence du compte.
            ->assertSee('Dera Ghazi Khan');
    }

    // Vérifie qu'une URL modifiée ne donne pas accès au compte d'autrui.
    public function test_client_cannot_open_another_person_account(): void
    {
        // Prépare le client qui fait la requête.
        $client = $this->makeUser('client');
        // Prépare une seconde personne.
        $other = $this->makeUser('client');
        // Crée un compte appartenant à cette autre personne.
        $foreign = $this->makeAccount($other, '9000000104');
        // Tente d'ouvrir la fiche d'un tiers à partir de son numéro.
        $this->actingAs($client)->get(route('client.accounts.show', ['accountNumber' => $foreign->account_number]))
            // Attend une erreur 404 qui ne révèle pas le propriétaire.
            ->assertNotFound();
        // Tente d'ouvrir la photographie d'un tiers.
        $this->actingAs($client)->get(route('client.accounts.photo', ['accountNumber' => $foreign->account_number]))
            // Attend également un refus sans divulgation.
            ->assertNotFound();
    }

    // Vérifie qu'un compte fermé n'est plus consultable dans l'espace actif.
    public function test_archived_account_is_not_visible(): void
    {
        // Prépare son titulaire.
        $client = $this->makeUser('client');
        // Crée un compte actif.
        $account = $this->makeAccount($client, '9000000105');
        // Change le statut afin de simuler la fermeture.
        $account->status = 'closed';
        // Sauvegarde la fermeture.
        $account->save();
        // Active l'archivage logique de l'étape 7.
        $account->delete();
        // Ouvre la liste du client.
        $this->actingAs($client)->get(route('client.accounts.index'))
            // Vérifie que le numéro archivé n'est plus visible.
            ->assertDontSee('9000000105');
        // Tente l'ouverture directe par URL.
        $this->actingAs($client)->get(route('client.accounts.show', ['accountNumber' => '9000000105']))
            // Attend une erreur 404.
            ->assertNotFound();
    }

    // Vérifie que seul un client peut consulter les informations client.
    public function test_administrator_cannot_use_client_private_routes(): void
    {
        // Crée un administrateur fictif.
        $admin = $this->makeUser('admin');
        // Tente d'accéder à la liste personnelle des clients.
        $this->actingAs($admin)->get(route('client.accounts.index'))
            // Attend un refus d'accès.
            ->assertForbidden();
        // Tente d'ouvrir un profil client.
        $this->actingAs($admin)->get(route('client.profile'))
            // Attend également un refus.
            ->assertForbidden();
    }

    // Vérifie que la page de profil contient uniquement l'utilisateur connecté.
    public function test_client_profile_displays_own_information(): void
    {
        // Crée un client de test.
        $client = $this->makeUser('client');
        // Définit une ville fictive pour le test.
        $client->city = 'Ville fictive';
        // Enregistre cette ville.
        $client->save();
        // Ouvre sa fiche personnelle.
        $this->actingAs($client)->get(route('client.profile'))
            // Attend une réponse correcte.
            ->assertOk()
            // Vérifie la présence du nom du propriétaire.
            ->assertSee($client->name)
            // Vérifie la ville fictive.
            ->assertSee('Ville fictive');
    }
}
