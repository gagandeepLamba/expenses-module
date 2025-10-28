<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Expenses\Http\Controllers\ExpensesController;

    Route::get('expenses', [ExpensesController::class, 'index']);
    Route::post('expenses', [ExpensesController::class, 'store']);
    Route::get('expenses/{id}', [ExpensesController::class, 'show']);
    Route::put('expenses/{id}', [ExpensesController::class, 'update']);
    Route::delete('expenses/{id}', [ExpensesController::class, 'destroy']);
