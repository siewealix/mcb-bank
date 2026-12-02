<?php

// Charge la classe de base des migrations.
use Illuminate\Database\Migrations\Migration;
// Permet de définir les colonnes SQL.
use Illuminate\Database\Schema\Blueprint;
// Donne accès à la création des tables.
use Illuminate\Support\Facades\Schema;

// Définit la migration des notifications envoyées aux clients.
return new class extends Migration
{
    // Crée la table des notifications.
    public function up(): void
    {
        // Ouvre la définition de la table notices.
        Schema::create('notices', function (Blueprint $table): void {
            // Crée l'identifiant principal.
            $table->id();
            // Associe la notification à son destinataire client.
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            // Conserve le compte concerné par la notification.
            $table->foreignId('bank_account_id')->constrained('bank_accounts')->restrictOnDelete();
            // Identifie l'administrateur qui a envoyé le message.
            $table->foreignId('admin_id')->constrained('users')->restrictOnDelete();
            // Conserve le contenu du message.
            $table->text('message');
            // Laisse la date de lecture vide tant que le client n'a pas lu le message.
            $table->timestamp('read_at')->nullable();
            // Ajoute les dates techniques de création et de mise à jour.
            $table->timestamps();
            // Facilite le tri des messages reçus par un client.
            $table->index(['user_id', 'created_at']);
        });
    }

    // Permet de revenir volontairement à l'état antérieur.
    public function down(): void
    {
        // Supprime uniquement la table de notifications.
        Schema::dropIfExists('notices');
    }
};
