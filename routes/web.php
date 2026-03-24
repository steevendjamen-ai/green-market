<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\FrontController; 
use App\Http\Controllers\PaymentController; 

/*
|--------------------------------------------------------------------------
| Web Routes - GREEN MARKET
|--------------------------------------------------------------------------
*/

// 1. ACCUEIL PUBLIC (Front-End) - Accessible à tous même non connectés
Route::get('/', [FrontController::class, 'index'])->name('home');

// --- ROUTES DE PAIEMENT CLIENTS ---
Route::post('/paiement/momo', [PaymentController::class, 'processPayment'])->name('payment.momo');

// --- TOUTES LES ROUTES NÉCESSITANT UNE CONNEXION ---
Route::middleware(['auth', 'verified'])->group(function () {

    // ==========================================
    // ZONE ADMNISTRATEUR (Uniquement Steeve)
    // ==========================================
    Route::middleware(['role:admin'])->group(function () { 
        
        // 2. DASHBOARD & ANALYSES
        Route::get('/dashboard', [ProductController::class, 'dashboard'])->name('dashboard');
        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');

        // 3. INFRASTRUCTURE & ACHATS (Données stratégiques)
        Route::resource('stores', StoreController::class);
        Route::resource('employees', EmployeeController::class);
        Route::resource('suppliers', SupplierController::class);
        Route::resource('purchases', PurchaseController::class);

        // 4. GESTION DES PAIEMENTS (ADMIN)
        Route::get('/admin/payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::post('/admin/payments/{id}/check', [PaymentController::class, 'checkStatus'])->name('payments.check');
        Route::post('/admin/payments/{id}/refund', [PaymentController::class, 'refund'])->name('payments.refund');
    });

    // ==========================================
    // ZONE OPÉRATIONNELLE (Admin + Employés)
    // ==========================================
    // On peut créer un groupe qui accepte admin OU employee si besoin, 
    // ou laisser en 'auth' simple si le menu cache déjà les liens.
    
    // 5. PRODUITS & STOCK
    Route::get('/products/low-stock', [ProductController::class, 'lowStock'])->name('products.low_stock');
    Route::get('/products/forecast', [ProductController::class, 'forecast'])->name('products.forecast');
    Route::resource('products', ProductController::class);
    Route::post('/products/{product}/reviews', [ProductController::class, 'addReview'])->name('products.reviews.store');

    // 6. VENTES & SAV
    Route::get('/sales/returns', [SaleController::class, 'returnsIndex'])->name('sales.returns.index');
    Route::resource('sales', SaleController::class);

    // 7. CLIENTS & FIDÉLITÉ
    Route::resource('customers', CustomerController::class);

    // 8. LOGISTIQUE & MARKETING
    Route::resource('promotions', PromotionController::class);
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/send', [NotificationController::class, 'send'])->name('notifications.send');

    Route::prefix('logistics')->group(function () {
        Route::get('/deliveries', [DeliveryController::class, 'index'])->name('deliveries.index');
        Route::get('/deliveries/{delivery}', [DeliveryController::class, 'show'])->name('deliveries.show');
        Route::put('/deliveries/{delivery}/assign', [DeliveryController::class, 'assign'])->name('deliveries.assign');
        Route::patch('/deliveries/{delivery}/status', [DeliveryController::class, 'updateStatus'])->name('deliveries.updateStatus');
    });

    // 9. PROFIL (Tous les utilisateurs connectés)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Importation automatique des routes Breeze (Login, Register, etc.)
require __DIR__.'/auth.php';