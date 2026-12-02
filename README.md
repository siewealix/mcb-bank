# MCB Bank

Application web pédagogique de gestion bancaire développée avec Laravel 12, avec un espace administrateur et un espace client. Les soldes sont des valeurs de démonstration ; aucune transaction bancaire réelle n'est effectuée.

## Fonctionnalités

- **Administration** : connexion, tableau de bord, gestion des caissiers, création de clients et de comptes courants ou épargne, consultation et archivage des comptes.
- **Clients** : connexion, consultation du profil et de leurs propres comptes actifs, accès au détail des comptes.
- **Communication** : envoi de retours clients, consultation et suppression par l'administration, notifications et marquage comme lues.
- **Protection des accès** : rôles administrateur/client, validation des formulaires, CSRF, mots de passe hachés, limitation des tentatives de connexion et accès contrôlé aux photos privées.

## Technologies

PHP, Laravel 12, Blade, Eloquent, Bootstrap, jQuery et Font Awesome. SQLite est configuré par défaut ; MySQL peut aussi être utilisé. Le squelette contient Vite et Tailwind CSS, mais les interfaces bancaires chargent directement les ressources de `public/banque`.

## Installation

Prérequis : PHP 8.2 ou supérieur compatible avec `composer.lock`, Composer, extensions Laravel et PDO avec le pilote SQLite ou MySQL. Node.js compatible avec Vite 7 et npm sont nécessaires uniquement pour compiler les ressources Vite.

Depuis PowerShell, dans le dossier du projet :

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Configurer `.env` :

```dotenv
APP_NAME="MCB Bank"
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=sqlite
```

Créer la base SQLite vide si elle n'existe pas, puis lancer les migrations :

```powershell
if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }
php artisan migrate
php artisan mcb:create-admin
php artisan serve
```

La commande `mcb:create-admin` demande le nom, l'adresse e-mail et le mot de passe confirmé du premier administrateur. Aucun identifiant administrateur n'est fourni dans le dépôt. Créer les clients depuis l'administration.

| Page | Adresse locale |
| --- | --- |
| Accueil | http://127.0.0.1:8000 |
| Connexion administrateur | http://127.0.0.1:8000/login |
| Connexion client | http://127.0.0.1:8000/client/login |

### WampServer et MySQL

Placer le projet dans `C:\wamp64\www\mcb-bank`, activer une version PHP compatible et créer une base vide `mcb_bank`. Adapter `.env` avec les identifiants de son installation :

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mcb_bank
DB_USERNAME=votre_utilisateur
DB_PASSWORD=votre_mot_de_passe
```

Exécuter `php artisan config:clear`, `php artisan migrate`, puis `php artisan mcb:create-admin`. Le serveur intégré reste utilisable. Avec Apache, faire pointer le VirtualHost vers le dossier **public**, et non la racine du projet.

### Compilation Vite facultative

```powershell
npm install
npm run build
```

## Organisation

| Dossier | Contenu |
| --- | --- |
| `app/Http/Controllers` | Connexion, comptes, caissiers, retours et notifications |
| `app/Http/Middleware` | Contrôle d'accès administrateur et client |
| `app/Models` | Modèles Eloquent |
| `app/Console/Commands` | Création du premier administrateur |
| `database/migrations` | Structure de la base |
| `resources/views` | Pages Blade et mises en page |
| `public/banque` | Styles, scripts, polices et images du template |
| `routes/web.php` | Routes de l'application |
| `tests` | Tests unitaires et fonctionnels |

## Tests

```powershell
php artisan test
```

PHPUnit utilise SQLite en mémoire. Les tests fonctionnels couvrent notamment les comptes bancaires, les caissiers, les restrictions d'accès client, les retours et les notifications. Le test d'exemple Laravel attend encore un statut 200 sur `/`, alors que cette route redirige vers `/client/home` : cette assertion reste à adapter si elle échoue.

## Données locales

Le fichier `.env`, les bases locales, les dépendances installées, les journaux, les sessions et les fichiers téléversés sont exclus du versionnement. `.env.example` fournit une configuration sans secrets. Les photographies des clients sont stockées sur le disque privé et servies par des routes protégées.

Ce projet est pédagogique et n'est pas présenté comme un système bancaire de production.

## Ressources tierces

Les ressources du template et leurs mentions d'origine sont conservées dans `public/banque`. Laravel et les bibliothèques tierces conservent leurs licences respectives.
