<?php

// Indique le dossier contenant les modèles Eloquent de notre application.
namespace App\Models;

// Importe le modèle Eloquent de Laravel.
use Illuminate\Database\Eloquent\Model;

// Importe la gestion des suppressions logiques.
use Illuminate\Database\Eloquent\SoftDeletes;

// Importe la relation indiquant le propriétaire du compte.
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Déclare notre modèle de compte bancaire.
class BankAccount extends Model
{
    // Active l'archivage logique avec la colonne deleted_at.
    use SoftDeletes;

    // Limite les informations autorisées lors d'une affectation en masse.
    protected $fillable = [
        // Permet d'attribuer le titulaire d'un compte après validation.
        'user_id',
        // Permet d'indiquer le type de compte.
        'account_type',
        // Permet d'indiquer l'agence bancaire.
        'branch_name',
        // Permet d'enregistrer le code de l'agence.
        'branch_code',
    ];

    // Définit les conversions automatiques des attributs.
    protected function casts(): array
    {
        // Retourne les règles appliquées à la lecture des valeurs.
        return [
            // Garantit deux décimales pour la représentation du solde.
            'balance' => 'decimal:2',
        ];
    }

    // Déclare le propriétaire du compte bancaire.
    public function user(): BelongsTo
    {
        // Retrouve le titulaire dans la table users grâce à user_id.
        return $this->belongsTo(User::class);
    }
}
