<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\PilgrimController as AdminPilgrimController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Partie publique : inscription du pèlerin
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => redirect()->route('registration.create'));

Route::get('/inscription', [RegistrationController::class, 'create'])->name('registration.create');
Route::post('/inscription', [RegistrationController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('registration.store');

Route::get('/inscription/{pilgrim:token}/paiement', [PaymentController::class, 'show'])
    ->name('registration.payment');
Route::post('/inscription/{pilgrim:token}/paiement', [PaymentController::class, 'storeProof'])
    ->middleware('throttle:20,1')
    ->name('registration.payment.proof');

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