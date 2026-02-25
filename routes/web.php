<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\MissionController;
use App\Http\Controllers\OffreController;
use App\Http\Controllers\ConclusionController;
use App\Http\Controllers\PayementController;
use App\Http\Controllers\ProfileController;

// PAGE D'ACCUEIL
Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');


// =====================
//   ADMIN (FULL ACCESS)
// =====================
Route::middleware(['auth', 'isAdmin'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::resource('utilisateurs', UtilisateurController::class);

    Route::resource('missions', MissionController::class);

    Route::resource('offres', OffreController::class);

    // ADMIN gère tout : création, validation, commission, statut
    Route::resource('payements', PayementController::class);

    Route::resource('conclusions', ConclusionController::class);
});


// =====================
//   CLIENT
// =====================
Route::middleware(['auth', 'isClient'])->group(function () {

    Route::get('/client/dashboard', function () {
        return view('client.dashboard');
    })->name('client.dashboard');

    Route::resource('missions', MissionController::class)
        ->only(['index', 'show', 'create', 'store']);

    Route::resource('offres', OffreController::class)
        ->only(['index', 'show']);

    // Le client voit ses paiements, mais NE PEUT PAS les créer ni modifier
    Route::resource('payements', PayementController::class)
        ->only(['index', 'show']);

    Route::resource('conclusions', ConclusionController::class)
        ->only(['index', 'show', 'store']);
});


// =====================
//   EXÉCUTANT
// =====================
Route::middleware(['auth', 'isExecutant'])->group(function () {

    Route::get('/executant/dashboard', function () {
        return view('executant.dashboard');
    })->name('executant.dashboard');

    Route::resource('offres', OffreController::class)
        ->only(['index', 'show', 'create', 'store']);

    // L'exécutant voit ses paiements, mais NE PEUT PAS les modifier
    Route::resource('payements', PayementController::class)
        ->only(['index', 'show']);

    Route::resource('conclusions', ConclusionController::class)
        ->only(['index', 'show', 'store']);
});


// PROFILE
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// AUTH
require __DIR__.'/auth.php';
