<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;


// ambil semua data
Route::get('/customers', [CustomerController::class, 'index']);

// ambil 1 data
Route::get('/customers/{id}', [CustomerController::class, 'show']);

// tambah data
Route::post('/customers', [CustomerController::class, 'store']);

// update data
Route::put('/customers/{id}', [CustomerController::class, 'update']);

// hapus data
Route::delete('/customers/{id}', [CustomerController::class, 'destroy']);