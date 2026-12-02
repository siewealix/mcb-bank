<?php

// Définit l'espace de noms des tests fonctionnels de Laravel.
namespace Tests\Feature;

// Importe le modèle utilisateur utilisé dans nos tests.
use App\Models\User;

// Importe l'outil qui prépare une base de test propre.
use Illuminate\Foundation\Testing\RefreshDatabase;

// Importe l'outil permettant de vérifier le hachage du mot de passe.
use Illuminate\Support\Facades\Hash;

// Importe la classe principale des tests du projet.
use Tests\TestCase;

// Définit les tests des opérations CRUD sur les caissiers.
class CashierManagementTest extends TestCase
{
    // Prépare les migrations dans la base de test, jamais dans une base de production.
    use RefreshDatabase;

    // Vérifie que l'administration refuse les visiteurs non connectés.
    public function test_guest_is_redirected_to_login(): void
    {
        // Demande la page sans ouvrir de session.
        $response = $this->get(route('admin.accounts'));

        // Vérifie que Laravel renvoie vers le formulaire de connexion.
        $response->assertRedirect(route('login'));
    }

    // Vérifie qu'un client ne peut pas gérer les comptes caissiers.
    public function test_client_is_forbidden(): void
    {
        // Crée un utilisateur client dans la base temporaire du test.
        $client = User::factory()->create(['role' => 'client']);

        // Connecte ce client puis lui demande la page administrateur.
        $response = $this->actingAs($client)->get(route('admin.accounts'));

        // Attend un refus HTTP 403, même si le client est connecté.
        $response->assertForbidden();
    }

    // Vérifie que la création attribue toujours le rôle cashier et hache le secret.
    public function test_admin_can_create_cashier_with_hashed_password(): void
    {
        // Crée un administrateur pour réaliser l'opération.
        $admin = User::factory()->create(['role' => 'admin']);

        // Envoie le formulaire de création avec un rôle malveillant ajouté.
        $response = $this->actingAs($admin)->post(route('admin.cashiers.store'), [
            // Fournit le nom de démonstration.
            'name' => 'Caissier Test',
            // Fournit une adresse unique.
            'email' => 'cashier.test@example.org',
            // Fournit un mot de passe de test.
            'password' => 'DemoPassword123!',
            // Confirme ce mot de passe.
            'password_confirmation' => 'DemoPassword123!',
            // Tente de se donner le rôle admin depuis le formulaire.
            'role' => 'admin',
        ]);

        // Vérifie que la requête revient vers la liste.
        $response->assertRedirect(route('admin.accounts'));

        // Vérifie que le rôle cashier est conservé en base.
        $this->assertDatabaseHas('users', ['email' => 'cashier.test@example.org', 'role' => 'cashier']);

        // Récupère le caissier nouvellement créé.
        $cashier = User::query()->where('email', 'cashier.test@example.org')->firstOrFail();

        // Vérifie que le mot de passe stocké n'est jamais le texte original.
        $this->assertNotSame('DemoPassword123!', $cashier->password);

        // Vérifie que le hachage permet de reconnaître le bon mot de passe.
        $this->assertTrue(Hash::check('DemoPassword123!', $cashier->password));
    }

    // Vérifie le refus d'une adresse électronique déjà utilisée.
    public function test_duplicate_cashier_email_is_rejected(): void
    {
        // Crée le compte administrateur utilisé pour l'opération.
        $admin = User::factory()->create(['role' => 'admin']);

        // Crée un utilisateur possédant déjà cette adresse.
        User::factory()->create(['email' => 'occupied@example.org', 'role' => 'client']);

        // Essaie d'enregistrer un caissier avec l'adresse occupée.
        $response = $this->actingAs($admin)->post(route('admin.cashiers.store'), [
            // Fournit un nom valide.
            'name' => 'Test Double',
            // Réutilise l'adresse existante.
            'email' => 'occupied@example.org',
            // Fournit un mot de passe valide.
            'password' => 'DemoPassword123!',
            // Confirme le mot de passe.
            'password_confirmation' => 'DemoPassword123!',
        ]);

        // Vérifie que Laravel rejette le champ email.
        $response->assertSessionHasErrors('email');
    }

    // Vérifie qu'une modification conserve le rôle du caissier.
    public function test_admin_can_update_cashier(): void
    {
        // Crée un administrateur pour autoriser la modification.
        $admin = User::factory()->create(['role' => 'admin']);

        // Prépare le compte caissier à modifier.
        $cashier = User::factory()->create(['role' => 'cashier']);

        // Envoie les nouvelles informations avec une tentative de changement de rôle.
        $response = $this->actingAs($admin)->patch(route('admin.cashiers.update', ['cashierId' => $cashier->id]), [
            // Met à jour le nom du caissier.
            'name' => 'Nouveau nom',
            // Met à jour son adresse électronique.
            'email' => 'new.cashier@example.org',
            // Laisse le mot de passe inchangé.
            'password' => '',
            // Essaie sans succès de passer le caissier en administrateur.
            'role' => 'admin',
        ]);

        // Vérifie la redirection après modification.
        $response->assertRedirect(route('admin.accounts'));

        // Vérifie le nom, l'adresse et le rôle enregistrés.
        $this->assertDatabaseHas('users', ['id' => $cashier->id, 'name' => 'Nouveau nom', 'email' => 'new.cashier@example.org', 'role' => 'cashier']);
    }

    // Vérifie que l'administrateur peut supprimer un caissier.
    public function test_admin_can_delete_cashier(): void
    {
        // Crée un administrateur autorisé.
        $admin = User::factory()->create(['role' => 'admin']);

        // Crée le caissier à supprimer.
        $cashier = User::factory()->create(['role' => 'cashier']);

        // Envoie une vraie requête de suppression.
        $response = $this->actingAs($admin)->delete(route('admin.cashiers.destroy', ['cashierId' => $cashier->id]));

        // Vérifie le retour sur la page de liste.
        $response->assertRedirect(route('admin.accounts'));

        // Vérifie la disparition de l'utilisateur en base.
        $this->assertDatabaseMissing('users', ['id' => $cashier->id]);
    }

    // Vérifie qu'un client ne peut pas être effacé avec une route de caissier.
    public function test_admin_cannot_delete_client_using_cashier_route(): void
    {
        // Prépare le responsable qui exécute la requête.
        $admin = User::factory()->create(['role' => 'admin']);

        // Prépare un compte client qui ne doit pas être supprimé.
        $client = User::factory()->create(['role' => 'client']);

        // Essaie d'effacer ce client par la route réservée aux caissiers.
        $response = $this->actingAs($admin)->delete(route('admin.cashiers.destroy', ['cashierId' => $client->id]));

        // Vérifie que ce compte n'est pas reconnu comme un caissier.
        $response->assertNotFound();

        // Vérifie que le compte client reste dans la table users.
        $this->assertDatabaseHas('users', ['id' => $client->id, 'role' => 'client']);
    }
}
