<?php

// Importe la classe de base des migrations Laravel.
use Illuminate\Database\Migrations\Migration;

// Importe la classe servant à définir les colonnes et les contraintes.
use Illuminate\Database\Schema\Blueprint;

// Importe la façade permettant de créer et de supprimer des tables.
use Illuminate\Support\Facades\Schema;

// Retourne la migration qui crée la table des comptes bancaires.
return new class extends Migration
{
    // Crée la nouvelle table lorsque nous exécutons les migrations.
    public function up(): void
    {
        // Crée la table bank_accounts qui n'existe pas encore.
        Schema::create('bank_accounts', function (Blueprint $table): void {
            // Crée une clé primaire numérique nommée id.
            $table->id();

            // Relie chaque compte bancaire à un utilisateur existant.
            // Empêche de supprimer un utilisateur tant qu'il possède un compte bancaire.
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();

            // Enregistre un numéro de compte unique, sous forme de texte.
            $table->string('account_number', 30)->unique();

            // Conserve le type de compte : current ou saving dans le template.
            $table->string('account_type', 20);

            // Conserve le nom de l'agence si celui-ci est connu.
            $table->string('branch_name', 100)->nullable();

            // Conserve le code de l'agence si celui-ci est connu.
            $table->string('branch_code', 20)->nullable();

            // Conserve le solde avec deux décimales, sans utiliser de nombre flottant.
            $table->decimal('balance', 15, 2)->default(0);

            // Indique si le compte est actif ou inactif dans notre démonstration.
            $table->string('status', 20)->default('active');

            // Enregistre les dates de création et de dernière modification.
            $table->timestamps();
        });
    }

    // Annule la création de la table en cas de retour arrière contrôlé.
    public function down(): void
    {
        // Supprime la table bank_accounts si elle existe.
        Schema::dropIfExists('bank_accounts');
    }
};
