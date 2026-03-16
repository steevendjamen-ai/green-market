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

/*
|--------------------------------------------------------------------------
| Web Routes - GREEN MARKET
|--------------------------------------------------------------------------
*/

// Redirection vers le dashboard si on est connecté, sinon vers le login
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// --- TOUTES LES ROUTES NÉCESSITANT UNE CONNEXION ---
Route::middleware(['auth', 'verified'])->group(function () {
    
    // 1. DASHBOARD & ANALYSES
    Route::get('/dashboard', [ProductController::class, 'dashboard'])->name('dashboard');
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');

    // 2. PRODUITS (Catalogue, Stock Faible, Prévisions)
    Route::get('/products/low-stock', [ProductController::class, 'lowStock'])->name('products.low_stock');
    Route::get('/products/forecast', [ProductController::class, 'forecast'])->name('products.forecast');
    Route::resource('products', ProductController::class);
    Route::post('/products/{product}/reviews', [ProductController::class, 'addReview'])->name('products.reviews.store');

    // 3. VENTES & SAV
    Route::get('/sales/returns', [SaleController::class, 'returnsIndex'])->name('sales.returns.index');
    Route::resource('sales', SaleController::class);

    // 4. CLIENTS & FIDÉLITÉ
    Route::resource('customers', CustomerController::class);

    // 5. INFRASTRUCTURE & ACHATS
    Route::resource('stores', StoreController::class);
    Route::resource('employees', EmployeeController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('purchases', PurchaseController::class);

    // 6. MARKETING
    Route::resource('promotions', PromotionController::class);

    // 7. NOTIFICATIONS
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/send', [NotificationController::class, 'send'])->name('notifications.send');

    // 8. LOGISTIQUE
    Route::prefix('logistics')->group(function () {
        Route::get('/deliveries', [DeliveryController::class, 'index'])->name('deliveries.index');
        Route::get('/deliveries/{delivery}', [DeliveryController::class, 'show'])->name('deliveries.show');
        Route::put('/deliveries/{delivery}/assign', [DeliveryController::class, 'assign'])->name('deliveries.assign');
        Route::patch('/deliveries/{delivery}/status', [DeliveryController::class, 'updateStatus'])->name('deliveries.updateStatus');
    });

    // 9. PROFIL UTILISATEUR (BREEZE)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Importation automatique des routes Breeze (Login, Register, Password reset...)
require __DIR__.'/auth.php';