<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\StockAdjustmentController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;


Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/dashboard', function () {
    $user = Auth::user();

    return $user->is_admin
        ? redirect()->route('admin.dashboard')
        : redirect()->route('home');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/products/{category:slug}', [ProductController::class, 'category'])
    ->name('products.category');

Route::get('/products/{category:slug}/{product:slug}', [ProductController::class, 'show'])
    ->name('products.show');

Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Cart
    Route::post('/cart/{product}', [CartController::class, 'add'])
        ->name('cart.add');

    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::patch('/cart/items/{item}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/cart/items/{item}', [CartController::class, 'remove'])
        ->name('cart.remove');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    // Orders
    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->name('orders.show');

    Route::patch(
        '/orders/{order}/cancel',
        [OrderController::class, 'cancel']
    )->name('orders.cancel');
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Route::get('/test-stock-update', function () {
        //     \Illuminate\Support\Facades\DB::transaction(function () {
        //         $product = \App\Models\Product::query()
        //             ->lockForUpdate()
        //             ->findOrFail(1);

        //         $product->stock = $product->stock;
        //         $product->save();
        //     });

        //     return 'Transactional update successful';
        // });

        Route::get('/orders', [AdminOrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])
            ->name('orders.show');

        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
            ->name('orders.update-status');

        Route::patch(
            '/orders/{order}/payment-status',
            [AdminOrderController::class, 'markPaymentAsPaid']
        )->name('orders.update-payment-status');

        Route::patch(
            '/orders/{order}/refund',
            [AdminOrderController::class, 'markPaymentAsRefunded']
        )->name('orders.refund');

        Route::resource('products', AdminProductController::class)
            ->except(['show']);

        Route::resource('categories', AdminCategoryController::class)
            ->except(['show']);

        Route::get('/inventory/low-stock', [InventoryController::class, 'lowStock'])
            ->name('inventory.low-stock');

        Route::patch('/inventory/low-stock/threshold', [
            InventoryController::class,
            'updateThreshold',
        ])->name('inventory.threshold.update');

        Route::get('/products/{product}/stock-adjustments', [
            StockAdjustmentController::class,
            'index',
        ])->name('products.stock-adjustments.index');

        Route::post('/products/{product}/stock-adjustments', [
            StockAdjustmentController::class,
            'store',
        ])->name('products.stock-adjustments.store');

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::patch('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

        Route::delete('/profile', [ProfileController::class, 'destroy'])
            ->name('profile.destroy');
    });

require __DIR__ . '/auth.php';
