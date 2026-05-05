<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;


// get all data
Route::get('/customers', [CustomerController::class, 'index']);

// get 1 data 
Route::get('/customers/{id}', [CustomerController::class, 'show']);

// add data
Route::post('/customers', [CustomerController::class, 'store']);

// update data
Route::put('/customers/{id}', [CustomerController::class, 'update']);

// delete data
Route::delete('/customers/{id}', [CustomerController::class, 'destroy']);