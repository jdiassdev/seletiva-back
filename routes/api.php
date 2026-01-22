<?php

use App\Http\Controllers\CaseController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;


Route::prefix('categories')->group(function () {
    Route::get('/', [CategoryController::class, 'index']);
});

Route::prefix('cases')->group(function () {
    Route::get('/', [CaseController::class, 'index']);
    Route::get('{case_id}', [CaseController::class, 'show']);

    Route::post('/', [CaseController::class, 'store']);

    Route::put('{case_id}', [CaseController::class, 'update']);

    Route::patch('{case_id}/toggle', [CaseController::class, 'toggleActive']);
});
