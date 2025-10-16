<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CommandeController;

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

// Routes publiques
Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/verify-sms', [UserController::class, 'verifySMS']);
Route::get('/produit/{lien_commande}', [CommandeController::class, 'showProductDetails']);


// Routes protégées par auth:sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile/{id}', [UserController::class, 'getProfile']);
    Route::put('/profile/{id}', [UserController::class, 'updateProfile']);
    Route::delete('/profile/{id}', [UserController::class, 'deleteProfile']);

    // Routes pour les produits
    Route::post('/products', [ProductController::class, 'createProduct']);
    Route::get('/products/{userId}', [ProductController::class, 'getProducts']);
    Route::put('/products/{id}', [ProductController::class, 'updateProduct']);
    Route::delete('/products/{id}', [ProductController::class, 'deleteProduct']);


    // routes pour les commandes
    Route::post('/commande/{lien_commande}', [CommandeController::class, 'createCommande']);
    Route::get('/commandes', [CommandeController::class, 'getCommandes']);
    Route::put('/commande/{id}', [CommandeController::class, 'updateCommande']);
    Route::delete('/commande/{id}', [CommandeController::class, 'deleteCommande']);
    Route::get('/commande/{id}', [CommandeController::class, 'showCommande']);
});
