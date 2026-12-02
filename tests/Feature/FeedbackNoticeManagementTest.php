<?php

// Place le test automatisé dans le groupe des tests Feature.
namespace Tests\Feature;

// Importe les modèles nécessaires à la préparation de données fictives.
use App\Models\BankAccount;
use App\Models\Feedback;
use App\Models\Notice;
use App\Models\User;
// Active la remise en état de la base de test entre les scénarios.
use Illuminate\Foundation\Testing\RefreshDatabase;
// Importe les assertions de la classe de base des tests Laravel.
use Tests\TestCase;

// Vérifie l'envoi et la protection des messages des clients.
class FeedbackNoticeManagementTest extends TestCase
{
    // Rafraîchit uniquement la base DE TEST avant chaque méthode.
    use RefreshDatabase;

    // Prépare un compte fictif possédé par l'utilisateur donné.
    private function createAccount(User $client, string $number): BankAccount
    {
        // Construit un nouveau compte de démonstration.
        $account = new BankAccount();
        // Enregistre le titulaire attendu.
        $account->user_id = $client->id;
        // Attribue un numéro de compte entièrement fictif.
        $account->account_number = $number;
        // Sélectionne le type saving du TP.
        $account->account_type = 'saving';
        // Définit un solde fictif de zéro, sans mouvement financier.
        $account->balance = '0.00';
        // Rend le compte actif pour nos scénarios.
        $account->status = 'active';
        // Insère ce compte dans la base isolée.
        $account->save();
        // Retourne le compte disponible pour les requêtes de test.
        return $account;
    }

    // Prépare un utilisateur de test avec le rôle indiqué.
    private function createUser(string $role): User
    {
        // Crée un utilisateur fictif avec la factory native de Laravel.
        $user = User::factory()->create();
        // Fixe son rôle côté serveur et non par formulaire.
        $user->role = $role;
        // Enregistre son rôle pour les tests de sécurité.
        $user->save();
        // Fournit cet utilisateur au scénario.
        return $user;
    }

    // Vérifie qu'un client peut envoyer un feedback sur son compte.
    public function test_client_can_send_feedback_for_own_active_account(): void
    {
        // Crée un client fictif.
        $client = $this->createUser('client');
        // Crée le compte possédé par ce client.
        $account = $this->createAccount($client, '9000000001');
        // Simule sa connexion et l'envoi du formulaire.
        $this->actingAs($client)->post(route('client.feedback.store'), [
            // Choisit le vrai compte du client.
            'bank_account_id' => $account->id,
            // Envoie le message fictif du test.
            'message' => 'Bonjour, ceci est un test de feedback.',
        // Vérifie que Laravel retourne sur le formulaire.
        ])->assertRedirect(route('client.feedback'));
        // Vérifie que le message existe réellement dans la base de test.
        $this->assertDatabaseHas('feedbacks', ['user_id' => $client->id, 'bank_account_id' => $account->id]);
    }

    // Vérifie qu'un client ne peut pas usurper le compte d'un autre client.
    public function test_client_cannot_send_feedback_for_another_person_account(): void
    {
        // Crée le client qui demande l'envoi.
        $client = $this->createUser('client');
        // Crée un autre propriétaire.
        $other = $this->createUser('client');
        // Attribue le compte à cet autre propriétaire.
        $account = $this->createAccount($other, '9000000002');
        // Tente d'utiliser l'identifiant de ce compte étranger.
        $this->actingAs($client)->post(route('client.feedback.store'), [
            // Fournit volontairement le mauvais compte.
            'bank_account_id' => $account->id,
            // Fournit un message valide pour isoler le contrôle de propriété.
            'message' => 'Message non autorisé.',
        // Exige une erreur de validation sur le champ du compte.
        ])->assertSessionHasErrors('bank_account_id');
        // Vérifie qu'aucun enregistrement n'a été créé.
        $this->assertDatabaseCount('feedbacks', 0);
    }

    // Vérifie qu'un compte archivé ne peut plus envoyer de message.
    public function test_archived_account_cannot_be_used_for_feedback(): void
    {
        // Crée un propriétaire de démonstration.
        $client = $this->createUser('client');
        // Prépare son compte bancaire.
        $account = $this->createAccount($client, '9000000003');
        // Ferme fictivement le compte.
        $account->status = 'closed';
        // Sauvegarde ce changement de statut.
        $account->save();
        // Archive logiquement le compte comme à l'étape 7.
        $account->delete();
        // Tente d'envoyer un feedback au moyen du compte archivé.
        $this->actingAs($client)->post(route('client.feedback.store'), [
            // Fournit l'identifiant devenu inactif.
            'bank_account_id' => $account->id,
            // Fournit un message valide.
            'message' => 'Test sur un compte clos.',
        // Exige le refus côté validation.
        ])->assertSessionHasErrors('bank_account_id');
        // Confirme l'absence de message en base.
        $this->assertDatabaseCount('feedbacks', 0);
    }

    // Vérifie qu'un administrateur peut lire et supprimer un feedback.
    public function test_administrator_can_delete_feedback(): void
    {
        // Prépare l'administrateur fictif.
        $admin = $this->createUser('admin');
        // Prépare un client fictif.
        $client = $this->createUser('client');
        // Prépare un compte autorisé.
        $account = $this->createAccount($client, '9000000004');
        // Crée un feedback via ses propriétés protégées.
        $feedback = new Feedback();
        // Renseigne son propriétaire.
        $feedback->user_id = $client->id;
        // Renseigne le compte concerné.
        $feedback->bank_account_id = $account->id;
        // Enregistre le texte du message.
        $feedback->message = 'Message à supprimer.';
        // Insère l'enregistrement de test.
        $feedback->save();
        // Exécute la suppression comme administrateur.
        $this->actingAs($admin)->delete(route('admin.feedback.destroy', ['feedbackId' => $feedback->id]))
            // Vérifie la redirection vers les messages administrateur.
            ->assertRedirect(route('admin.feedback'));
        // Confirme l'effacement de ce seul message dans la base de test.
        $this->assertDatabaseMissing('feedbacks', ['id' => $feedback->id]);
    }

    // Vérifie qu'un client ne peut pas consulter la page administrateur des feedbacks.
    public function test_client_cannot_access_admin_feedback(): void
    {
        // Crée un client sans le rôle administrateur.
        $client = $this->createUser('client');
        // Simule une consultation interdite.
        $this->actingAs($client)->get(route('admin.feedback'))
            // Exige un code HTTP 403.
            ->assertForbidden();
    }

    // Vérifie l'envoi d'une notification et sa visibilité par le bon client.
    public function test_administrator_notice_is_visible_to_its_recipient_only(): void
    {
        // Crée un administrateur fictif.
        $admin = $this->createUser('admin');
        // Crée le destinataire autorisé.
        $client = $this->createUser('client');
        // Crée un autre client qui ne doit pas lire la notification.
        $other = $this->createUser('client');
        // Prépare le compte cible du message.
        $account = $this->createAccount($client, '9000000005');
        // Envoie une notification à ce compte depuis l'administration.
        $this->actingAs($admin)->post(route('admin.accounts.notice.store', ['accountNumber' => $account->account_number]), [
            // Écrit le contenu de test.
            'message' => 'Notification privée de test.',
        // Vérifie que le formulaire de notification est réaffiché.
        ])->assertRedirect(route('admin.accounts.notice', ['accountNumber' => $account->account_number]));
        // Confirme que la notification appartient à la bonne personne.
        $this->assertDatabaseHas('notices', ['user_id' => $client->id, 'bank_account_id' => $account->id, 'admin_id' => $admin->id]);
        // Simule un autre client qui ouvre ses notifications.
        $this->actingAs($other)->get(route('client.notices.index'))
            // Vérifie que l'affichage du message privé est absent.
            ->assertDontSee('Notification privée de test.');
        // Simule ensuite le véritable destinataire.
        $this->actingAs($client)->get(route('client.notices.index'))
            // Vérifie qu'il retrouve son message.
            ->assertSee('Notification privée de test.');
    }

    // Vérifie qu'une lecture ne peut pas être enregistrée pour la notification d'autrui.
    public function test_client_cannot_mark_another_client_notice_as_read(): void
    {
        // Crée l'expéditeur administrateur.
        $admin = $this->createUser('admin');
        // Prépare un premier client.
        $first = $this->createUser('client');
        // Prépare un second client.
        $second = $this->createUser('client');
        // Prépare le compte du premier client.
        $account = $this->createAccount($first, '9000000006');
        // Construit la notification appartenant au premier client.
        $notice = new Notice();
        // Fixe son destinataire réel.
        $notice->user_id = $first->id;
        // Fixe son compte d'origine.
        $notice->bank_account_id = $account->id;
        // Fixe l'expéditeur.
        $notice->admin_id = $admin->id;
        // Enregistre le message de test.
        $notice->message = 'Message protégé.';
        // Sauvegarde la notification.
        $notice->save();
        // Le second client essaie d'accuser lecture de la notification du premier.
        $this->actingAs($second)->post(route('client.notices.read', ['noticeId' => $notice->id]))
            // Laravel doit masquer l'existence de ce message par une réponse 404.
            ->assertNotFound();
        // Vérifie que le message demeure non lu.
        $this->assertDatabaseHas('notices', ['id' => $notice->id, 'read_at' => null]);
        // Le véritable client peut marquer son propre message comme lu.
        $this->actingAs($first)->post(route('client.notices.read', ['noticeId' => $notice->id]))
            // Le contrôleur le ramène à sa liste.
            ->assertRedirect(route('client.notices.index'));
        // Vérifie que la colonne read_at contient une date valide.
        $this->assertNotNull($notice->fresh()->read_at);
    }
}
