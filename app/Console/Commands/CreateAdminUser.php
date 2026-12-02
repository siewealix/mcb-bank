<?php

// Place la commande dans l'espace de noms des commandes Laravel.
namespace App\Console\Commands;

// Importe le modèle existant de la table users.
use App\Models\User;

// Importe la classe permettant de créer des commandes Artisan.
use Illuminate\Console\Command;

// Importe l'outil qui valide les informations avant de les enregistrer.
use Illuminate\Support\Facades\Validator;

// Déclare une commande locale pour créer le premier administrateur.
class CreateAdminUser extends Command
{
    // Donne un nom à la commande que nous exécuterons dans le terminal.
    protected $signature = 'mcb:create-admin';

    // Décrit brièvement la fonction de la commande.
    protected $description = 'Créer un compte administrateur MCB Bank avec un mot de passe secret';

    // Exécute la commande lorsqu'elle est lancée dans Artisan.
    public function handle(): int
    {
        // Demande le nom du responsable dans le terminal.
        $name = (string) $this->ask('Nom de l’administrateur');

        // Demande son adresse électronique.
        $email = (string) $this->ask('Adresse e-mail');

        // Demande le mot de passe sans l'afficher à l'écran.
        $password = (string) $this->secret('Mot de passe (au moins 8 caractères)');

        // Demande une seconde saisie invisible pour vérifier le mot de passe.
        $confirmation = (string) $this->secret('Confirme le mot de passe');

        // Vérifie le format des informations et l'unicité de l'adresse.
        $validator = Validator::make([
            // Transmet le nom au validateur.
            'name' => $name,
            // Transmet l'adresse électronique au validateur.
            'email' => $email,
            // Transmet le mot de passe au validateur.
            'password' => $password,
            // Transmet la confirmation au validateur.
            'password_confirmation' => $confirmation,
        ], [
            // Vérifie que le nom a au maximum 255 caractères.
            'name' => ['required', 'string', 'max:255'],
            // Vérifie que l'adresse n'existe pas déjà dans users.
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            // Vérifie la longueur et la confirmation du mot de passe.
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Vérifie si au moins une information est invalide.
        if ($validator->fails()) {
            // Parcourt les messages d'erreur de validation.
            foreach ($validator->errors()->all() as $error) {
                // Affiche chaque erreur dans le terminal.
                $this->error($error);
            }

            // Termine la commande sans créer de compte.
            return self::FAILURE;
        }

        // Crée un utilisateur avec les informations validées.
        $admin = new User();

        // Enregistre le nom de cet utilisateur.
        $admin->name = $name;

        // Enregistre son adresse électronique.
        $admin->email = $email;

        // Stocke son mot de passe haché par le cast du modèle User.
        $admin->password = $password;

        // Attribue le rôle admin côté serveur, jamais depuis une page publique.
        $admin->role = 'admin';

        // Écrit le nouveau compte dans la base users.
        $admin->save();

        // Confirme que le compte a été créé sans afficher son mot de passe.
        $this->info('Le compte administrateur a été créé.');

        // Termine normalement la commande Artisan.
        return self::SUCCESS;
    }
}
