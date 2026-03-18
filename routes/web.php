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
use App\Http\Controllers\FrontController; // <--- NOUVEL IMPORT

/*
|--------------------------------------------------------------------------
| Web Routes - GREEN MARKET
|--------------------------------------------------------------------------
*/

// 1. ACCUEIL PUBLIC (Front-End)
// Cette route affiche maintenant ta magnifique page "welcome" via le FrontController
Route::get('/', [FrontController::class, 'index'])->name('home');

// --- TOUTES LES ROUTES NÉCESSITANT UNE CONNEXION ---
Route::middleware(['auth', 'verified'])->group(function () {
    
    // 2. DASHBOARD & ANALYSES
    Route::get('/dashboard', [ProductController::class, 'dashboard'])->name('dashboard');
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');

    // 3. PRODUITS (Catalogue, Stock Faible, Prévisions)
    Route::get('/products/low-stock', [ProductController::class, 'lowStock'])->name('products.low_stock');
    Route::get('/products/forecast', [ProductController::class, 'forecast'])->name('products.forecast');
    Route::resource('products', ProductController::class);
    Route::post('/products/{product}/reviews', [ProductController::class, 'addReview'])->name('products.reviews.store');

    // 4. VENTES & SAV
    Route::get('/sales/returns', [SaleController::class, 'returnsIndex'])->name('sales.returns.index');
    Route::resource('sales', SaleController::class);

    // 5. CLIENTS & FIDÉLITÉ
    Route::resource('customers', CustomerController::class);

    // 6. INFRASTRUCTURE & ACHATS
    Route::resource('stores', StoreController::class);
    Route::resource('employees', EmployeeController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('purchases', PurchaseController::class);

    // 7. MARKETING
    Route::resource('promotions', PromotionController::class);

    // 8. NOTIFICATIONS
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/send', [NotificationController::class, 'send'])->name('notifications.send');

    // 9. LOGISTIQUE
    Route::prefix('logistics')->group(function () {
        Route::get('/deliveries', [DeliveryController::class, 'index'])->name('deliveries.index');
        Route::get('/deliveries/{delivery}', [DeliveryController::class, 'show'])->name('deliveries.show');
        Route::put('/deliveries/{delivery}/assign', [DeliveryController::class, 'assign'])->name('deliveries.assign');
        Route::patch('/deliveries/{delivery}/status', [DeliveryController::class, 'updateStatus'])->name('deliveries.updateStatus');
    });

    // 10. PROFIL UTILISATEUR (BREEZE)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Importation automatique des routes Breeze (Login, Register, Password reset...)
require _DIR_.'/auth.php';