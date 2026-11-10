<?php

use App\Http\Controllers\RecruiterAdController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\AdController;
use App\Http\Controllers\ProfileController;
use App\Enums\UserRole;
use App\Http\Controllers\Admin\PDO;

// Page d'accueil
Route::get("/", function () {
    return view("welcome");
});

// Formulaire de création d'annonce
Route::get("/adds_form", function () {
    return view("adds_form");
});

// Formulaire de création d'un compte utilisateur
Route::get("/register", function () {
    return view('auth.register');
});

// --- ROUTE ADMIN ---
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // 1. Le dashboard principal de l'admin
    Route::get('/dashboard', [UserController::class, 'index'])->name('dashboard');
    Route::put('/dashboard', [ProfileController::class, 'update'])->name('dashboard.update');

    // 2. Routes Resource (Elles génèrent AUTOMATIQUEMENT toutes les routes : index, create, store, edit, update, destroy)
    
    // Gère tous les utilisateurs (via UserController)
    Route::resource('users', UserController::class);

    // Gère toutes les entreprises (via CompanyController)
    Route::resource('companies', CompanyController::class);

    // Gère toutes les annonces (via AdController)
    Route::resource('ads', AdController::class); // Assure-toi d'avoir créé AdController
});

    // --- Gestion du compte utilisateur ---
Route::middleware(['auth'])->group(function () {
    Route::get('/candidate/dashboard', [ProfileController::class, 'candidateDashboard'])->name('candidate.dashboard');
    Route::put('/candidate/dashboard', [ProfileController::class, 'update'])->name('candidate.dashboard.update');
    Route::delete('/candidate/dashboard', [ProfileController::class, 'destroy'])->name('candidate.dashboard.destroy');

    Route::get('/recruiter/dashboard', [ProfileController::class, 'recruiterDashboard'])->name('recruiter.dashboard');
    Route::put('/recruiter/dashboard', [ProfileController::class, 'update'])->name('recruiter.dashboard.update');
    Route::delete('/recruiter/dashboard', [ProfileController::class, 'destroy'])->name('recruiter.dashboard.destroy');
    });

    // --- Gestion des annonces---
Route::middleware(['auth'])->group(function () {
    //Création d'une annonce
    Route::get('/ads/create',[RecruiterAdController::class, 'create'])->name('ads.create');
    Route::post('/ads', [RecruiterAdController::class,'store'])->name('ads.store');

    // Consultation, édition et suppression d'un annonce
    Route::get('/recruiter/ads/{ad}', [RecruiterAdController::class, 'recruiterDashboard'])->name('recruiter.ads.show');
    Route::put('/ads/{ad}', [RecruiterAdController::class, 'update'])->name('ads.update');
    Route::delete('/ads/{ad}', [RecruiterAdController::class, 'destroy'])->name('ads.destroy');
    });
// Routes d'authentification
require __DIR__ . "/auth.php";