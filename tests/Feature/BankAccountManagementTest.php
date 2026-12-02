<?php

// Identifie le dossier des tests fonctionnels Laravel.
namespace Tests\Feature;

// Importe le modèle de compte bancaire.
use App\Models\BankAccount;

// Importe le modèle utilisateur.
use App\Models\User;

// Importe le trait qui réinitialise seulement la base de tests configurée.
use Illuminate\Foundation\Testing\RefreshDatabase;

// Importe l'outil qui vérifie le mot de passe haché.
use Illuminate\Support\Facades\Hash;

// Importe la classe principale des tests Laravel.
use Tests\TestCase;

// Regroupe les tests sur la gestion des comptes bancaires.
class BankAccountManagementTest extends TestCase
{
    // Prépare une base de test isolée à chaque méthode.
    use RefreshDatabase;

    // Prépare les champs valides d'un client de démonstration.
    private function validAccountData(): array
    {
        // Retourne les valeurs attendues par le formulaire.
        return [
            // Indique un nom fictif.
            'name' => 'Client Exemple',
            // Conserve l'identifiant fictif sous forme textuelle.
            'cnic' => '0000000123456',
            // Fournit une adresse de démonstration.
            'email' => 'client-demo@example.test',
            // Fournit un mot de passe réservé aux tests.
            'password' => 'TestPassword123!',
            // Confirme le mot de passe fictif.
            'password_confirmation' => 'TestPassword123!',
            // Indique la ville fictive du client.
            'city' => 'Ville test',
            // Indique son adresse fictive.
            'address' => '10 rue de test',
            // Indique un téléphone fictif.
            'phone' => '0000000000',
            // Ajoute sa source de revenus.
            'source_of_income' => 'Salaire fictif',
            // Sélectionne un type présent dans le template.
            'account_type' => 'saving',
            // Définit un solde fictif conforme au minimum du template.
            'opening_balance' => '500.00',
        ];
    }

    // Vérifie que la création est réservée aux administrateurs.
    public function test_guest_cannot_open_bank_account_form(): void
    {
        // Demande le formulaire sans session ouverte.
        $response = $this->get(route('admin.accounts.create'));
        // Vérifie la redirection vers la connexion.
        $response->assertRedirect(route('login'));
    }

    // Vérifie que le rôle client ne permet pas l'insertion en banque.
    public function test_client_cannot_create_bank_account(): void
    {
        // Crée un utilisateur client dans la base temporaire.
        $client = User::factory()->create(['role' => 'client']);
        // Essaie d'enregistrer un autre utilisateur en tant que client.
        $response = $this->actingAs($client)->post(route('admin.bank-accounts.store'), $this->validAccountData());
        // Vérifie que le contrôle d'accès renvoie HTTP 403.
        $response->assertForbidden();
        // Vérifie qu'aucun compte bancaire n'a été inséré.
        $this->assertDatabaseCount('bank_accounts', 0);
    }

    // Vérifie la création complète d'un utilisateur et de son compte.
    public function test_admin_creates_client_and_bank_account(): void
    {
        // Crée un administrateur autorisé à enregistrer les comptes.
        $admin = User::factory()->create(['role' => 'admin']);
        // Soumet le formulaire de création avec une tentative de changer le rôle.
        $response = $this->actingAs($admin)->post(route('admin.bank-accounts.store'), array_merge($this->validAccountData(), ['role' => 'admin', 'account_number' => '1234567890']));
        // Vérifie que l'enregistrement redirige vers la fiche créée.
        $response->assertRedirect();
        // Vérifie que l'utilisateur a reçu le rôle imposé par le serveur.
        $this->assertDatabaseHas('users', ['email' => 'client-demo@example.test', 'role' => 'client']);
        // Retrouve l'utilisateur créé pendant la requête.
        $client = User::query()->where('email', 'client-demo@example.test')->firstOrFail();
        // Vérifie que son mot de passe est correctement haché.
        $this->assertTrue(Hash::check('TestPassword123!', $client->password));
        // Retrouve son compte bancaire dans la table.
        $account = BankAccount::query()->where('user_id', $client->id)->firstOrFail();
        // Vérifie que le solde de démonstration est conservé à deux décimales.
        $this->assertSame('500.00', $account->balance);
        // Vérifie que le numéro produit par le serveur comporte dix chiffres.
        $this->assertMatchesRegularExpression('/^[0-9]{10}$/', $account->account_number);
        // Vérifie que le numéro n'est pas imposé par le formulaire.
        $this->assertNotSame('1234567890', $account->account_number);
        // Vérifie que le compte créé est visible parmi les comptes actifs.
        $this->actingAs($admin)->get(route('admin.home'))->assertOk()->assertSee('Client Exemple');
        // Vérifie que la fiche de détail est accessible.
        $this->actingAs($admin)->get(route('admin.accounts.show', ['accountNumber' => $account->account_number]))->assertOk()->assertSee('client-demo@example.test');
    }

    // Vérifie qu'une adresse déjà utilisée n'est pas acceptée.
    public function test_duplicate_email_is_rejected(): void
    {
        // Prépare le responsable autorisé.
        $admin = User::factory()->create(['role' => 'admin']);
        // Crée un utilisateur avec l'adresse du formulaire.
        User::factory()->create(['email' => 'client-demo@example.test', 'role' => 'client']);
        // Essaie d'ouvrir un compte avec cette adresse existante.
        $response = $this->actingAs($admin)->post(route('admin.bank-accounts.store'), $this->validAccountData());
        // Vérifie que le champ email a été refusé.
        $response->assertSessionHasErrors('email');
        // Vérifie qu'aucun compte n'a été ouvert.
        $this->assertDatabaseCount('bank_accounts', 0);
    }

    // Vérifie le seuil du solde initial fictif fixé par le template.
    public function test_opening_balance_below_500_is_rejected(): void
    {
        // Prépare le compte administrateur de test.
        $admin = User::factory()->create(['role' => 'admin']);
        // Modifie seulement le solde initial dans les données valides.
        $values = array_merge($this->validAccountData(), ['opening_balance' => '499.99']);
        // Soumet le formulaire invalide.
        $response = $this->actingAs($admin)->post(route('admin.bank-accounts.store'), $values);
        // Vérifie que Laravel rejette le montant.
        $response->assertSessionHasErrors('opening_balance');
        // Vérifie qu'aucun enregistrement bancaire n'a été effectué.
        $this->assertDatabaseCount('bank_accounts', 0);
    }

    // Vérifie la suppression logique sans détruire les données SQL.
    public function test_admin_can_archive_an_account(): void
    {
        // Crée le responsable de l'opération.
        $admin = User::factory()->create(['role' => 'admin']);
        // Crée un titulaire pour notre compte fictif.
        $client = User::factory()->create(['role' => 'client']);
        // Crée un compte bancaire directement dans la base de test.
        $account = new BankAccount();
        // Associe le nouveau compte à ce client.
        $account->user_id = $client->id;
        // Donne un numéro fictif au compte de test.
        $account->account_number = '1234567890';
        // Indique un compte d'épargne.
        $account->account_type = 'saving';
        // Indique un solde de simulation.
        $account->balance = '500.00';
        // Active le compte avant son archivage.
        $account->status = 'active';
        // Enregistre le compte dans la base temporaire.
        $account->save();
        // Envoie une requête DELETE protégée.
        $response = $this->actingAs($admin)->delete(route('admin.bank-accounts.destroy', ['accountNumber' => $account->account_number]));
        // Vérifie la redirection vers le tableau de bord.
        $response->assertRedirect(route('admin.home'));
        // Vérifie que le compte est marqué comme supprimé logiquement.
        $this->assertSoftDeleted('bank_accounts', ['id' => $account->id]);
        // Vérifie que le statut fermé reste enregistré en SQL.
        $this->assertDatabaseHas('bank_accounts', ['id' => $account->id, 'status' => 'closed']);
        // Vérifie que le titulaire existe toujours dans users.
        $this->assertDatabaseHas('users', ['id' => $client->id]);
        // Vérifie que la fiche archivée n'est plus accessible dans la liste active.
        $this->actingAs($admin)->get(route('admin.accounts.show', ['accountNumber' => $account->account_number]))->assertNotFound();
    }
}
