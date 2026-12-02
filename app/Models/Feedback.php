<?php

// Place notre classe dans le dossier des modèles.
namespace App\Models;

// Importe le modèle de base d'Eloquent.
use Illuminate\Database\Eloquent\Model;
// Importe la relation qui relie un message à son auteur.
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Représente un feedback enregistré dans la table feedbacks.
class Feedback extends Model
{
    // Empêche toute affectation en masse non explicitement autorisée.
    protected $guarded = ['*'];

    // Identifie l'utilisateur qui a envoyé le message.
    public function user(): BelongsTo
    {
        // Relie user_id à la clé primaire de users.
        return $this->belongsTo(User::class);
    }

    // Identifie le compte associé au message.
    public function bankAccount(): BelongsTo
    {
        // Relie le compte et autorise la lecture historique d'un compte archivé.
        return $this->belongsTo(BankAccount::class)->withTrashed();
    }
}
