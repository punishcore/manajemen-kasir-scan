<?php

use App\Modules\Auth\Controllers\AuthController;
use App\Modules\Catalog\Controllers\CategoryController;
use App\Modules\Catalog\Controllers\ProductController;
use App\Modules\Inventory\Controllers\StockController;
use App\Modules\Reporting\Controllers\ReportController;
use App\Modules\Sales\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Auth Routes (unauthenticated)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Dashboard (admin only)
    Route::get('/dashboard', [ReportController::class, 'dashboard'])
        ->middleware('role:admin')
        ->name('dashboard');

    // Kasir / POS
    Route::get('/kasir', fn () => inertia('Cashier/Index'))
        ->name('kasir.index');

    /*
    |----------------------------------------------------------------------
    | Catalog: Products (admin only)
    |----------------------------------------------------------------------
    */
    Route::middleware('role:admin')->prefix('produk')->name('produk.')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/', [ProductController::class, 'store'])->name('store');
        Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
        Route::put('/{product}', [ProductController::class, 'update'])->name('update');
        Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy');
        Route::post('/generate-barcode', [ProductController::class, 'generateBarcode'])->name('generateBarcode');
    });

    /*
    |----------------------------------------------------------------------
    | Catalog: Categories (admin only)
    |----------------------------------------------------------------------
    */
    Route::middleware('role:admin')->prefix('kategori')->name('kategori.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
    });

    /*
    |----------------------------------------------------------------------
    | Sales: Transactions (kasir + admin)
    |----------------------------------------------------------------------
    */
    Route::prefix('transaksi')->name('transaksi.')->group(function () {
        Route::get('/', [TransactionController::class, 'index'])->name('index');
        Route::get('/{transaction}', [TransactionController::class, 'show'])->name('show');
    });

    /*
    |----------------------------------------------------------------------
    | Inventory: Stock (admin only)
    |----------------------------------------------------------------------
    */
    Route::middleware('role:admin')->prefix('stok')->name('stok.')->group(function () {
        Route::get('/', [StockController::class, 'index'])->name('index');
        Route::get('/{product}/movements', [StockController::class, 'movements'])->name('movements');
        Route::post('/adjust', [StockController::class, 'adjust'])->name('adjust');
    });

    /*
    |----------------------------------------------------------------------
    | Reporting (admin only)
    |----------------------------------------------------------------------
    */
    Route::middleware('role:admin')->prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
    });

});
