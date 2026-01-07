<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\AchateController;
use App\Http\Controllers\PaniersController;
use App\Http\Controllers\ArticlesController;
use App\Http\Controllers\AuthenticationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::get('client', [ClientController::class, 'show']);
Route::get('client/{cin}', [ClientController::class, 'find']);
Route::get('fournisseur', [FournisseurController::class, 'show']);
Route::get('fournisseur/{rs}', [FournisseurController::class, 'find']);
Route::get('achat/{client}', [AchateController::class, 'index']);
Route::get('paniers/{article}/{achat}', [PaniersController::class, 'index']);
Route::get('article/{fournisseur}', [ArticlesController::class, 'index']);
Route::get('panier/search', [PaniersController::class, 'showByAchat']);

Route::post('signUp', [AuthenticationController::class,'signUp']);
Route::post('logIn', [AuthenticationController::class,'login']);

Route::middleware('auth:sanctum')->group(function(){

    Route::post('addClient', [ClientController::class, 'store']);
    Route::post('addFournisseur', [FournisseurController::class, 'store']);
    Route::post('addAchat', [AchateController::class, 'store']);
    Route::post('addPanier', [PaniersController::class, 'store']);
    Route::post('article', [ArticlesController::class, 'store']);
    
    Route::put('updateClient', [ClientController::class, 'update']);
    Route::put('updateFournisseur', [FournisseurController::class, 'update']);
    Route::put('updateAchate/{Nligne}', [AchateController::class, 'update']);
    Route::put('updatePanier/{id}', [AchateController::class, 'update']);
    
    Route::delete('destroyClient/{cin}', [ClientController::class, 'destroy']);
    Route::delete('destroyFournisseur/{rs}', [FournisseurController::class, 'destroy']);
    Route::delete('destroyAchate/{Nligne}', [AchateController::class, 'destroy']);

});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});