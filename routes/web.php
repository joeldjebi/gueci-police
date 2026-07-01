<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PoliceController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\DocumentationController;
use App\Http\Controllers\VisaController;
use App\Http\Controllers\EvenementController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PromoteurController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PrefectureController;
use App\Http\Controllers\RdvPromoteurController;
use App\Http\Controllers\PriseRdvController;


// Routes publiques
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showlogin'])->name('login');
    Route::get('/login', [AuthController::class, 'showlogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/register', [AuthController::class, 'showregister'])->name('auth.register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware(['auth:police'])->group(function () {
    // Routes du profil
    Route::get('/profil', [AuthController::class, 'me'])->name('profil.edit');
    Route::post('/profil/update', [AuthController::class, 'update'])->name('profil.update');
    Route::get('/profil/change-password', [AuthController::class, 'showChangePassword'])->name('profil.show-password');
    Route::post('/profil/change-password', [AuthController::class, 'updatePassword'])->name('profil.password');

    // Routes pour la gestion des utilisateurs
    Route::resource('users', UserController::class);
    Route::get('/rapporteurs', [UserController::class, 'rapporteurs'])->name('users.rapporteurs');
    Route::get('/experts', [UserController::class, 'experts'])->name('users.experts');

    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    // Routes pour les demandes
    Route::resource('demandes', DemandeController::class);
    Route::post('/demandes/{demande}/notification', [DemandeController::class, 'createNotification'])->name('demandes.notification');

    Route::resource('documentations', DocumentationController::class);
    Route::post('/documentations/{documentation}/validate', [DocumentationController::class, 'validateDocumentation'])->name('documentations.validate');
    Route::post('/documentations/{documentation}/update-status', [DocumentationController::class, 'updateStatus'])->name('documentations.update-status');

    Route::get('/', [EvenementController::class, 'index'])->name('evenements.index');
    Route::resource('evenements', EvenementController::class);
    Route::post('/evenements/{evenement}/toggle-status', [EvenementController::class, 'toggleStatus'])->name('evenements.toggle-status');

    // Routes pour les paiements
    Route::resource('paiements', PaiementController::class);
    Route::post('/paiements/{paiement}/notification', [PaiementController::class, 'createNotification'])->name('paiements.notification');

    // Historique des visas
    Route::get('/visas', [VisaController::class, 'index'])->name('visas.index');
    Route::get('/visas/{id}/html', [VisaController::class, 'showHtml'])->name('visas.showHtml');

    // Génération PDF visa
    Route::get('/visas/{id}/pdf', [VisaController::class, 'pdf'])->name('visas.pdf');

    // Historique des notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');

    Route::resource('promoteurs', PromoteurController::class);
    Route::get('/promoteurs/{id}/demandes', [PromoteurController::class, 'demandes'])->name('promoteurs.demandes');

    // Routes pour les préfectures de police
    Route::resource('prefectures', PrefectureController::class);

    // Routes pour les rendez-vous promoteurs
    Route::resource('rdv-promoteurs', RdvPromoteurController::class);

    // Routes pour la prise de RDV
    Route::resource('prise-rdv', PriseRdvController::class)->parameters(['prise-rdv' => 'rdv']);
});