<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\AIController;


Route::get('/ai', [AIController::class, 'index']);
Route::post('/ai/save', [AIController::class, 'save']);

Route::get('/calculator', [CalculatorController::class, 'index']);

Route::post('/calculator/save', [CalculatorController::class, 'save']);


Route::get('/calculator/clear-history', [CalculatorController::class, 'clearHistory']);




Route::get('/customers', [CustomerController::class, 'index']);

Route::get('/customer/create', [CustomerController::class, 'create']);

Route::post('/customer/save', [CustomerController::class, 'save']);


// Route::get('/customers/delete', [CustomerController::class, 'index']);

Route::get('/customers/{id}/delete', [CustomerController::class, 'delete']);

Route::get('/customers/{id}/edit', [CustomerController::class, 'edit']);

Route::put('/customers/{id}', [CustomerController::class, 'update']);






Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});



 
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/create', [ProductController::class, 'prouduct_create']);


Route::get('/profile/edit', [ProfileController::class, 'edit']);











