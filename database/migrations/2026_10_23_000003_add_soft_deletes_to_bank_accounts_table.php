<?php

// Importe le type de fichier de migration de Laravel.
use Illuminate\Database\Migrations\Migration;

// Importe l'outil de définition des colonnes SQL.
use Illuminate\Database\Schema\Blueprint;

// Importe l'outil de gestion du schéma de la base.
use Illuminate\Support\Facades\Schema;

// Définit une migration anonyme qui complète une table existante.
return new class extends Migration
{
    // Ajoute la colonne utilisée pour archiver les comptes sans les effacer.
    public function up(): void
    {
        // Modifie la table bank_accounts créée à l'étape 5.
        Schema::table('bank_accounts', function (Blueprint $table): void {
            // Ajoute la colonne nullable deleted_at reconnue par SoftDeletes.
            $table->softDeletes();
        });
    }

    // Permet de revenir en arrière sur ce changement de structure.
    public function down(): void
    {
        // Modifie la table pour supprimer uniquement deleted_at.
        Schema::table('bank_accounts', function (Blueprint $table): void {
            // Retire la colonne gérant les suppressions logiques.
            $table->dropSoftDeletes();
        });
    }
};
