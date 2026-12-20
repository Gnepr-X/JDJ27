<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\PilgrimController as AdminPilgrimController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Partie publique : inscription du pèlerin
|--------------------------------------------------------------------------
*/
// Route::get('/', fn () => redirect()->route('registration.create'));
Route::get('/', fn () => view('welcome'))->name('home');

// Étape 1 : informations + paiement de l'inscription
Route::get('/inscription', [RegistrationController::class, 'create'])->name('registration.create');
Route::post('/inscription', [RegistrationController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('registration.store');

Route::get('/inscription/{pilgrim:token}/paiement', [PaymentController::class, 'registration'])
    ->name('registration.payment');

// Page d'un paiement précis (inscription ou T-shirt) + envoi de la preuve
Route::get('/inscription/{pilgrim:token}/paiements/{payment}', [PaymentController::class, 'show'])
    ->name('pilgrim.payments.show');
Route::post('/inscription/{pilgrim:token}/paiements/{payment}', [PaymentController::class, 'storeProof'])
    ->middleware('throttle:20,1')
    ->name('pilgrim.payments.proof');

// Étape 2 : boutique T-shirt
Route::get('/inscription/{pilgrim:token}/boutique', [ShopController::class, 'show'])->name('shop.show');
Route::post('/inscription/{pilgrim:token}/boutique', [ShopController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('shop.store');
Route::post('/inscription/{pilgrim:token}/boutique/{order}/annuler', [ShopController::class, 'cancel'])
    ->name('shop.cancel');

// Étape 3 : carte du pèlerin (le QR code pointe vers cette page)
Route::get('/carte/{pilgrim:token}', [CardController::class, 'show'])->name('card.show');
Route::get('/carte/{pilgrim:token}/pdf', [CardController::class, 'pdf'])
    ->middleware('throttle:30,1')
    ->name('card.pdf');

/*
|--------------------------------------------------------------------------
| Espace admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.submit');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', fn () => redirect()->route('admin.dashboard'));
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Paiements
        Route::get('/paiements', [AdminPaymentController::class, 'index'])->name('payments.index');
        Route::get('/paiements/{payment}', [AdminPaymentController::class, 'show'])->name('payments.show');
        Route::get('/paiements/{payment}/preuve', [AdminPaymentController::class, 'proof'])->name('payments.proof');
        Route::post('/paiements/{payment}/valider', [AdminPaymentController::class, 'approve'])->name('payments.approve');
        Route::post('/paiements/{payment}/rejeter', [AdminPaymentController::class, 'reject'])->name('payments.reject');

        // Pèlerins (clé = id côté admin, le token sert uniquement aux liens publics)
        Route::get('/pelerins', [AdminPilgrimController::class, 'index'])->name('pilgrims.index');
        Route::get('/pelerins/{pilgrim:id}', [AdminPilgrimController::class, 'show'])->name('pilgrims.show');
    });
});