<?php

// Définit l'espace de noms des modèles de notre application.
namespace App\Models;

// Importe le modèle d'authentification utilisé par Laravel.
use Illuminate\Foundation\Auth\User as Authenticatable;

// Importe la classe qui décrit une relation vers plusieurs enregistrements.
use Illuminate\Database\Eloquent\Relations\HasMany;

// Importe le trait permettant l'utilisation des factories Laravel.
use Illuminate\Database\Eloquent\Factories\HasFactory;

// Importe le trait utilisé par les notifications Laravel.
use Illuminate\Notifications\Notifiable;

// Déclare notre modèle d'utilisateur pour les clients et le personnel.
class User extends Authenticatable
{
    // Active les factories et les notifications de ce modèle.
    use HasFactory, Notifiable;

    // Liste les informations pouvant être renseignées lors d'une création contrôlée.
    // N'inclut PAS role afin d'empêcher son attribution libre depuis un formulaire.
    protected $fillable = [
        // Autorise la saisie du nom.
        'name',
        // Autorise la saisie de l'adresse électronique.
        'email',
        // Autorise la saisie du mot de passe, automatiquement haché plus bas.
        'password',
        // Autorise la saisie de l'identifiant CNIC.
        'cnic',
        // Autorise la saisie de la ville.
        'city',
        // Autorise la saisie de l'adresse postale.
        'address',
        // Autorise la saisie du numéro de téléphone.
        'phone',
        // Autorise la saisie de la source des revenus.
        'source_of_income',
        // Autorise l'enregistrement d'un chemin de photographie validé côté serveur.
        'photo_path',
    ];

    // Cache les informations qui ne doivent pas apparaître dans les réponses sérialisées.
    protected $hidden = [
        // Ne montre jamais le mot de passe dans le JSON de l'utilisateur.
        'password',
        // Ne montre pas le jeton de mémorisation de connexion.
        'remember_token',
    ];

    // Définit la conversion automatique de certaines données.
    protected function casts(): array
    {
        // Retourne les règles de conversion souhaitées pour ce modèle.
        return [
            // Transforme la date de vérification de l'adresse électronique en date Laravel.
            'email_verified_at' => 'datetime',
            // Hache le mot de passe lorsqu'il est attribué via le modèle Eloquent.
            'password' => 'hashed',
        ];
    }

    // Déclare qu'un utilisateur peut posséder plusieurs comptes bancaires.
    public function bankAccounts(): HasMany
    {
        // Utilise la colonne user_id de bank_accounts pour retrouver ses comptes.
        return $this->hasMany(BankAccount::class);
    }
}
