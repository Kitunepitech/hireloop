<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\AdController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ApplicationController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CompanyController;
use Illuminate\Support\Facades\Route;

//  [Verbe]   [URL]             [Contrôleur]     [Méthode]
// Route::get('/ads/{id}', [AdController::class, 'show']);

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user()->load('company');
});

/*
|--------------------------------------------------------------------------
| Routes Publiques (Permet besoin de login)
|--------------------------------------------------------------------------
*/

// --- Auth ---
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// --- Annonces (Lecture publique) ---
Route::get('/ads', [AdController::class, 'index']);
Route::get('/ads/{ad}', [AdController::class, 'show']);

// --- Catégories (Lecture publique pour le formulaire/filtre) ---
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category}', [CategoryController::class, 'show']);

// --- Entreprises (Lecture publique) ---
Route::get('/companies', [CompanyController::class, 'index']);
Route::get('/companies/{company}', [CompanyController::class, 'show']);


/*
|--------------------------------------------------------------------------
| Routes Protégées (Utilisateur connecté uniquement)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // --- Auth & Profil Utilisateur ---
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // --- Annonces (Recruteurs / Admins) ---
    Route::post('/ads', [AdController::class, 'store']);
    Route::put('/ads/{ad}', [AdController::class, 'update']);
    Route::delete('/ads/{ad}', [AdController::class, 'destroy']);

    // --- Catégories ---
    Route::post('/categories', [CategoryController::class, 'store']);        // Recruteurs & Admins
    Route::put('/categories/{category}', [CategoryController::class, 'update']); // Admins
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy']); // Admins

    // --- Entreprises ---
    Route::post('/companies', [CompanyController::class, 'store']);       // Recruteurs & Admins
    Route::put('/companies/{company}', [CompanyController::class, 'update']); // Recruteurs & Admins
    Route::delete('/companies/{company}', [CompanyController::class, 'destroy']); // Admins

    // --- Candidatures (Applications) ---
    Route::get('/applications', [ApplicationController::class, 'index']);             // Mes candidatures / Candidatures reçues
    Route::post('/ads/{ad}/apply', [ApplicationController::class, 'store']);           // Postuler à une annonce
    Route::get('/applications/{application}', [ApplicationController::class, 'show']); // Détails d'une candidature
    Route::delete('/applications/{application}', [ApplicationController::class, 'destroy']); // Supprimer / Annuler
});