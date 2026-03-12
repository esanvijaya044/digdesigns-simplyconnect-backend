<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// API version prefix

// Test routes (for integration testing only - not for production use)
Route::prefix('v1/test')->group(function () {
	Route::get('/customers', [App\Http\Controllers\Api\TestController::class, 'testCustomers']);
	Route::post('/sync-customers', [CustomerController::class, 'syncCustomersFromNode']);
	Route::post('/force-logout', [CustomerController::class, 'forceAcumaticaLogout']);
});

Route::prefix('v1')->group(function () {
	// Authentication routes
	Route::prefix('auth')->group(function () {
		Route::post('login', [AuthController::class, 'login']);
		Route::post('logout', [AuthController::class, 'logout']);
		Route::post('refresh', [AuthController::class, 'refresh']);
		Route::get('me', [AuthController::class, 'me']);
	});
	
	// Protected routes
	Route::middleware('auth:api')->group(function () {
		// Routes for all authenticated users
		
		// Customer routes
		Route::prefix('customers')->group(function () {
			Route::get('/', [CustomerController::class, 'index']);
			Route::get('/{id}', [CustomerController::class, 'show']);
			Route::post('/', [CustomerController::class, 'store']);
			Route::put('/{id}', [CustomerController::class, 'update']);
			Route::get('/{id}/addresses', [CustomerController::class, 'getAddresses']);
			Route::get('/{id}/payment-methods', [CustomerController::class, 'getPaymentMethods']);
		});
		
		// Product routes (read-only)
		Route::prefix('products')->group(function () {
			Route::get('/', [ProductController::class, 'index']);
			Route::get('/{id}', [ProductController::class, 'show']);
			Route::get('/{id}/images', [ProductController::class, 'getImages']);
		});
		
		// Order routes
		Route::prefix('orders')->group(function () {
			Route::get('/', [OrderController::class, 'index']);
			Route::get('/{id}', [OrderController::class, 'show']);
			Route::post('/', [OrderController::class, 'store']);
			Route::put('/{id}', [OrderController::class, 'update']);
			Route::post('/{id}/submit', [OrderController::class, 'submit']);
		});
		
		// Admin-only routes
		Route::middleware('role:admin')->group(function () {
			// Admin routes will go here
		});
		
		// Sales rep routes
		Route::middleware('role:sales_rep,admin')->group(function () {
			// Sales rep routes will go here
		});
		
		// Manager routes
		Route::middleware('role:manager,admin')->group(function () {
			// Manager routes will go here
		});
	});
});