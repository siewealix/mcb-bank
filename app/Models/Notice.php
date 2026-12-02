<?php

// Indique le dossier des modèles Laravel.
namespace App\Models;

// Importe le modèle Eloquent.
use Illuminate\Database\Eloquent\Model;
// Importe les relations vers les modèles propriétaires.
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Représente une notification adressée à un client.
class Notice extends Model
{
    // Désactive l'affectation en masse de champs non autorisés.
    protected $guarded = ['*'];

    // Convertit automatiquement la date de lecture en objet date.
    protected function casts(): array
    {
        // Décrit les conversions de propriétés.
        return [
            // Convertit read_at en date si sa valeur existe.
            'read_at' => 'datetime',
        ];
    }

    // Retrouve le client destinataire du message.
    public function user(): BelongsTo
    {
        // Associe user_id à la table users.
        return $this->belongsTo(User::class);
    }

    // Retrouve le compte bancaire concerné.
    public function bankAccount(): BelongsTo
    {
        // Associe le compte et conserve sa visibilité après archivage.
        return $this->belongsTo(BankAccount::class)->withTrashed();
    }

    // Retrouve l'administrateur qui a rédigé la notification.
    public function admin(): BelongsTo
    {
        // Utilise admin_id au lieu du nom de clé étrangère standard.
        return $this->belongsTo(User::class, 'admin_id');
    }
}
