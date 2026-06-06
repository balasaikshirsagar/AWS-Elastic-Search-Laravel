<?php

use App\Http\Controllers\Api\SearchController;
use Illuminate\Support\Facades\Route;

Route::get('/search',           [SearchController::class, 'search']);
Route::get('/autocomplete',     [SearchController::class, 'autocomplete']);
Route::get('/products/{id}',    [SearchController::class, 'show']);
Route::post('/products',        [SearchController::class, 'store']);
Route::put('/products/{id}',    [SearchController::class, 'update']);
Route::delete('/products/{id}', [SearchController::class, 'destroy']);