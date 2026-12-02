<?php

// Rend disponibles les outils de migration de Laravel.
use Illuminate\Database\Migrations\Migration;
// Permet de déclarer les colonnes de la nouvelle table.
use Illuminate\Database\Schema\Blueprint;
// Donne accès aux opérations sur la structure SQL.
use Illuminate\Support\Facades\Schema;

// Déclare la migration chargée des messages envoyés par les clients.
return new class extends Migration
{
    // Crée la table lors de la commande php artisan migrate.
    public function up(): void
    {
        // Crée la table feedbacks dans notre base de démonstration.
        Schema::create('feedbacks', function (Blueprint $table): void {
            // Attribue un identifiant unique à chaque message.
            $table->id();
            // Associe le message au client et empêche une suppression incohérente du client.
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            // Conserve le compte bancaire auquel le message se rapporte.
            $table->foreignId('bank_account_id')->constrained('bank_accounts')->restrictOnDelete();
            // Stocke le texte rédigé par le client.
            $table->text('message');
            // Enregistre automatiquement les dates de création et de mise à jour.
            $table->timestamps();
            // Accélère la consultation des messages récents d'un client.
            $table->index(['user_id', 'created_at']);
        });
    }

    // Supprime la table uniquement lors d'une annulation volontaire de cette migration.
    public function down(): void
    {
        // Détruit la table feedbacks si elle existe encore.
        Schema::dropIfExists('feedbacks');
    }
};
