<?php

// Charge l'outil de déclaration des routes web.
use Illuminate\Support\Facades\Route;

// Importe les contrôleurs créés au cours des premières étapes.
use App\Http\Controllers\ClientController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\BankAccountController;

// Importe le contrôleur qui affichera les comptes personnels du client.
use App\Http\Controllers\ClientAccountController;

// Importe les contrôleurs des nouveaux messages.
use App\Http\Controllers\ClientAuthController;
use App\Http\Controllers\ClientFeedbackController;
use App\Http\Controllers\ClientNoticeController;
use App\Http\Controllers\AdminFeedbackController;
use App\Http\Controllers\AdminNoticeController;

// Importe les règles de sécurité des espaces administrateur et client.
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureClient;

// Redirige la racine vers la page de présentation client.
Route::redirect('/', '/client/home');

// Conserve l'accueil client public de l'étape 2.
Route::get('/client/home', [ClientController::class, 'home'])->name('client.home');

// Affiche la connexion administrateur de l'étape 6.
Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');

// Vérifie la connexion administrateur avec une limite de six essais par minute.
Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:6,1')->name('login.submit');

// Affiche la nouvelle page de connexion du titulaire client.
Route::get('/client/login', [ClientAuthController::class, 'showLogin'])->name('client.login');

// Vérifie le mot de passe d'un client avec une limite de six essais par minute.
Route::post('/client/login', [ClientAuthController::class, 'login'])->middleware('throttle:6,1')->name('client.login.submit');

// Déclare le groupe de pages réservé aux clients authentifiés.
Route::middleware([EnsureClient::class])->group(function (): void {
    // Affiche la liste personnelle des comptes bancaires actifs.
    Route::get('/client/accounts', [ClientAccountController::class, 'index'])->name('client.accounts.index');

    // Affiche le profil personnel du titulaire authentifié.
    Route::get('/client/profile', [ClientAccountController::class, 'profile'])->name('client.profile');

    // Affiche le détail d'un seul compte bancaire appartenant au client.
    Route::get('/client/accounts/{accountNumber}', [ClientAccountController::class, 'show'])
        ->whereNumber('accountNumber')->name('client.accounts.show');

    // Affiche la photo d'un compte uniquement pour son propriétaire.
    Route::get('/client/accounts/{accountNumber}/photo', [ClientAccountController::class, 'photo'])
        ->whereNumber('accountNumber')->name('client.accounts.photo');

    // Affiche le formulaire d'envoi de feedback et l'historique personnel.
    Route::get('/client/feedback', [ClientFeedbackController::class, 'create'])->name('client.feedback');

    // Enregistre un nouveau message associé à un compte du client connecté.
    Route::post('/client/feedback', [ClientFeedbackController::class, 'store'])->name('client.feedback.store');

    // Affiche les notifications reçues par le client.
    Route::get('/client/notices', [ClientNoticeController::class, 'index'])->name('client.notices.index');

    // Marque une notification personnelle comme lue, sans l'effacer.
    Route::post('/client/notices/{noticeId}/read', [ClientNoticeController::class, 'markRead'])
        ->whereNumber('noticeId')->name('client.notices.read');

    // Permet à un client de fermer sa session par une requête POST.
    Route::post('/client/logout', [ClientAuthController::class, 'logout'])->name('client.logout');
});

// Protège toutes les pages administrateur avec la connexion et le rôle admin.
Route::middleware(['auth', EnsureAdmin::class])->group(function (): void {
    // Conserve le tableau de bord des comptes bancaires réels.
    Route::get('/admin/home', [AdminController::class, 'home'])->name('admin.home');

    // Conserve la liste des caissiers réalisée à l'étape 6.
    Route::get('/admin/accounts', [CashierController::class, 'index'])->name('admin.accounts');

    // Conserve la création d'un nouveau caissier.
    Route::post('/admin/cashiers', [CashierController::class, 'store'])->name('admin.cashiers.store');

    // Conserve la modification d'un caissier existant.
    Route::patch('/admin/cashiers/{cashierId}', [CashierController::class, 'update'])
        ->whereNumber('cashierId')->name('admin.cashiers.update');

    // Conserve la suppression d'un caissier.
    Route::delete('/admin/cashiers/{cashierId}', [CashierController::class, 'destroy'])
        ->whereNumber('cashierId')->name('admin.cashiers.destroy');

    // Conserve le formulaire de création d'un client et de son compte.
    Route::get('/admin/accounts/create', [BankAccountController::class, 'create'])->name('admin.accounts.create');

    // Conserve l'enregistrement de comptes bancaires de démonstration.
    Route::post('/admin/bank-accounts', [BankAccountController::class, 'store'])->name('admin.bank-accounts.store');

    // Conserve l'affichage du détail d'un compte bancaire.
    Route::get('/admin/accounts/{accountNumber}', [BankAccountController::class, 'show'])
        ->whereNumber('accountNumber')->name('admin.accounts.show');

    // Conserve l'accès privé à la photo d'un titulaire.
    Route::get('/admin/bank-accounts/{accountNumber}/photo', [BankAccountController::class, 'photo'])
        ->whereNumber('accountNumber')->name('admin.bank-accounts.photo');

    // Conserve l'archivage logique d'un compte.
    Route::delete('/admin/bank-accounts/{accountNumber}', [BankAccountController::class, 'destroy'])
        ->whereNumber('accountNumber')->name('admin.bank-accounts.destroy');

    // Affiche cette fois les véritables feedbacks dans l'administration.
    Route::get('/admin/feedback', [AdminFeedbackController::class, 'index'])->name('admin.feedback');

    // Supprime un feedback par une requête DELETE protégée.
    Route::delete('/admin/feedback/{feedbackId}', [AdminFeedbackController::class, 'destroy'])
        ->whereNumber('feedbackId')->name('admin.feedback.destroy');

    // Conserve le formulaire de notification destiné à un compte précis.
    Route::get('/admin/accounts/{accountNumber}/notice', [AdminController::class, 'notice'])
        ->whereNumber('accountNumber')->name('admin.accounts.notice');

    // Envoie la notification après validation côté serveur.
    Route::post('/admin/accounts/{accountNumber}/notice', [AdminNoticeController::class, 'store'])
        ->whereNumber('accountNumber')->name('admin.accounts.notice.store');

    // Conserve la déconnexion sécurisée de l'administrateur.
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
});
