<?php

// Importe la classe qui permet de modifier la structure de la base de données.
use Illuminate\Database\Migrations\Migration;

// Importe l'outil servant à définir les colonnes d'une table.
use Illuminate\Database\Schema\Blueprint;

// Importe l'outil permettant de créer ou de modifier des tables.
use Illuminate\Support\Facades\Schema;

// Retourne une migration anonyme, comme dans les migrations Laravel récentes.
return new class extends Migration
{
    // Exécute les changements lorsque nous lançons php artisan migrate.
    public function up(): void
    {
        // Modifie la table users déjà créée par Laravel.
        Schema::table('users', function (Blueprint $table): void {
            // Indique le rôle de l'utilisateur : client, cashier ou admin.
            $table->string('role', 20)->default('client');

            // Conserve l'identifiant CNIC sous forme de texte, sans perdre ses zéros.
            $table->string('cnic', 30)->nullable()->unique();

            // Conserve la ville du titulaire, si elle a été renseignée.
            $table->string('city', 100)->nullable();

            // Conserve l'adresse du titulaire, qui peut être assez longue.
            $table->text('address')->nullable();

            // Conserve le numéro de téléphone sous forme de texte.
            $table->string('phone', 30)->nullable();

            // Conserve l'origine des revenus indiquée dans le formulaire du TP.
            $table->string('source_of_income', 150)->nullable();

            // Conserve uniquement le chemin d'une photographie éventuelle.
            $table->string('photo_path')->nullable();
        });
    }

    // Annule uniquement les changements de cette migration.
    public function down(): void
    {
        // Modifie de nouveau la table users sans supprimer les comptes utilisateurs.
        Schema::table('users', function (Blueprint $table): void {
            // Supprime d'abord l'index d'unicité du CNIC.
            $table->dropUnique(['cnic']);

            // Supprime les colonnes ajoutées dans la méthode up.
            $table->dropColumn([
                // Supprime la colonne qui indique le rôle.
                'role',
                // Supprime le numéro d'identification CNIC.
                'cnic',
                // Supprime la ville du client.
                'city',
                // Supprime l'adresse du client.
                'address',
                // Supprime le numéro de téléphone.
                'phone',
                // Supprime la source des revenus.
                'source_of_income',
                // Supprime le chemin de la photographie.
                'photo_path',
            ]);
        });
    }
};
