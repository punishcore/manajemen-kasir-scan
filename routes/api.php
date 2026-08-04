<?php

use App\Modules\Catalog\Controllers\ProductController;
use App\Modules\Sales\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — prefix: /api/v1
|--------------------------------------------------------------------------
| All routes here require auth:sanctum (Inertia session-based auth via
| Sanctum stateful). Rate limits are configured in bootstrap/app.php.
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->middleware(['auth:sanctum'])->group(function () {

    /*
    |----------------------------------------------------------------------
    | Catalog: Barcode lookup (for POS scanner)
    | Rate limited: throttle:barcode-lookup (30/min per user)
    |----------------------------------------------------------------------
    */
    Route::get('/products/lookup', [ProductController::class, 'lookup'])
        ->middleware('throttle:barcode-lookup')
        ->name('api.products.lookup');

    /*
    |----------------------------------------------------------------------
    | Sales: Checkout (from POS page)
    | Rate limited: throttle:checkout (10/min per user)
    |----------------------------------------------------------------------
    */
    Route::post('/transactions', [TransactionController::class, 'store'])
        ->middleware('throttle:checkout')
        ->name('api.transactions.store');

});
