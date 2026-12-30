<?php

use App\Http\Controllers\Customers\CustomerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('customers');
});

Route::prefix('customers')->group(function () {
    Route::any('/', [CustomerController::class, 'index']);
    Route::any('import', [CustomerController::class, 'import']);
    Route::get('delete-all', [CustomerController::class, 'deleteAll']);
});
